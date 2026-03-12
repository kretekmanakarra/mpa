<?php
error_reporting(0); ini_set('display_errors', 0);
session_start(); require_once __DIR__ . "/../config.php";

// ========================================================
// AUTO-REPAIR DATABASE
// ========================================================
@$conn->query("ALTER TABLE mass_rooms ADD COLUMN IF NOT EXISTS start_time BIGINT NULL");
@$conn->query("ALTER TABLE mass_rooms ADD COLUMN IF NOT EXISTS room_name VARCHAR(100) DEFAULT 'Tournament'");
@$conn->query("ALTER TABLE mass_rooms ADD COLUMN IF NOT EXISTS max_players INT DEFAULT 0");
@$conn->query("ALTER TABLE mass_rooms ADD COLUMN IF NOT EXISTS is_finished INT DEFAULT 0");
@$conn->query("ALTER TABLE mass_players ADD COLUMN IF NOT EXISTS elo_change INT DEFAULT 0");
@$conn->query("ALTER TABLE mass_players ADD COLUMN IF NOT EXISTS final_elo INT DEFAULT 0");

// --------------------------------------------------------
// TABEL RIWAYAT MASSAL - Audit trail ELO mode massal
// --------------------------------------------------------
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS mass_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_code VARCHAR(20),
    username VARCHAR(50),
    peringkat INT DEFAULT 0,
    final_score INT DEFAULT 0,
    elo_before INT DEFAULT 1000,
    elo_after INT DEFAULT 1000,
    elo_change INT DEFAULT 0,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// CLEANUP: Hapus pemain tidak aktif > 20 detik
mysqli_query($conn, "DELETE FROM mass_players WHERE last_update < (NOW() - INTERVAL 20 SECOND)");

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

$action      = $_POST['action'] ?? '';
$room        = strtoupper(mysqli_real_escape_string($conn, $_POST['room'] ?? ''));
$role        = $_POST['role'] ?? '';
$my_username = $_SESSION['username'] ?? $_SESSION['nama_user'] ?? 'Casis_'.rand(10, 99);

// --------------------------------------------------------
// INIT & POLLING LOBBY MASSAL
// --------------------------------------------------------
if ($action == 'init') {
    if ($role == 'host') {
        $limit     = isset($_POST['limit'])     ? (int)$_POST['limit'] : 0;
        $room_name = isset($_POST['room_name']) ? mysqli_real_escape_string($conn, $_POST['room_name']) : 'Arena Latihan';

        mysqli_query($conn, "INSERT INTO mass_rooms (room_code, room_name, host_name, max_players, status)
                             VALUES ('$room', '$room_name', '$my_username', $limit, 'waiting')
                             ON DUPLICATE KEY UPDATE max_players=$limit, room_name='$room_name', last_update=NOW()");
    }

    mysqli_query($conn, "INSERT INTO mass_players (room_code, username, score, answered)
                         VALUES ('$room', '$my_username', 0, 0)
                         ON DUPLICATE KEY UPDATE last_update=NOW()");

    $res    = mysqli_query($conn, "SELECT status, max_players, room_name, start_time FROM mass_rooms WHERE room_code='$room'");
    $r_room = mysqli_fetch_assoc($res);

    $players = [];
    $q_p = mysqli_query($conn, "SELECT mp.username, u.elo_rating
                                FROM mass_players mp
                                LEFT JOIN users u ON mp.username = u.username
                                WHERE mp.room_code='$room' ORDER BY mp.id ASC");
    while ($rp = mysqli_fetch_assoc($q_p)) $players[] = $rp;

    $chats = [];
    $qc = mysqli_query($conn, "SELECT username, message, DATE_FORMAT(created_at,'%H:%i') as waktu
                               FROM mass_chat WHERE room_code='$room' ORDER BY id DESC LIMIT 20");
    while ($rc = mysqli_fetch_assoc($qc)) $chats[] = $rc;

    echo json_encode([
        'status'      => $r_room['status']      ?? 'waiting',
        'roomName'    => $r_room['room_name']    ?? 'Tournament',
        'limit'       => $r_room['max_players']  ?? 0,
        'startTime'   => $r_room['start_time'],
        'playerCount' => count($players),
        'players'     => $players,
        'chats'       => array_reverse($chats)
    ]);
    exit;
}

// --------------------------------------------------------
// MULAI GAME (Host saja)
// --------------------------------------------------------
if ($action == 'start_game' && $role == 'host') {
    $start_time_ms = (time() * 1000) + 3500;
    mysqli_query($conn, "UPDATE mass_rooms SET status='playing', start_time='$start_time_ms' WHERE room_code='$room'");
    echo json_encode(['success' => true, 'startTime' => $start_time_ms]);
    exit;
}

// --------------------------------------------------------
// SYNC SKOR LIVE (semua pemain polling ini)
// --------------------------------------------------------
if ($action == 'sync') {
    $score = (int)($_POST['score'] ?? 0);
    $ans   = (int)($_POST['answered'] ?? 0);
    mysqli_query($conn, "UPDATE mass_players SET score=$score, answered=$ans, last_update=NOW()
                         WHERE room_code='$room' AND username='$my_username'");

    $q = mysqli_query($conn, "SELECT mp.username, mp.score, mp.answered, u.elo_rating
                               FROM mass_players mp
                               LEFT JOIN users u ON mp.username = u.username
                               WHERE mp.room_code='$room' ORDER BY mp.score DESC LIMIT 10");
    $leaderboard = [];
    while ($r = mysqli_fetch_assoc($q)) $leaderboard[] = $r;

    $res = mysqli_query($conn, "SELECT status FROM mass_rooms WHERE room_code='$room'");
    echo json_encode([
        'status'      => mysqli_fetch_assoc($res)['status'] ?? 'finished',
        'leaderboard' => $leaderboard
    ]);
    exit;
}

// --------------------------------------------------------
// SEND CHAT
// --------------------------------------------------------
if ($action == 'send_chat') {
    $msg = mysqli_real_escape_string($conn, trim($_POST['message'] ?? ''));
    if (!empty($msg)) {
        mysqli_query($conn, "INSERT INTO mass_chat (room_code, username, message) VALUES ('$room', '$my_username', '$msg')");
    }
    echo json_encode(['success' => true]);
    exit;
}

// ========================================================
// FINISH MATCH & HITUNG ELO MASSAL (Hanya Host)
// ========================================================
// ALGORITMA ELO MASSAL:
//   Setiap pemain disimulasikan duel 1v1 melawan semua pemain lain.
//   Peringkat menentukan menang/kalah per pasangan.
//   K dinamis = 32 / (N/2) agar total perubahan ELO tidak meledak.
//   ELO minimal = 0.
// ========================================================
if ($action == 'finish_match' && $role == 'host') {
    $res      = mysqli_query($conn, "SELECT is_finished FROM mass_rooms WHERE room_code='$room'");
    $roomData = mysqli_fetch_assoc($res);

    if ($roomData && (int)$roomData['is_finished'] == 0) {
        // Ambil SEMUA pemain yang punya akun terdaftar, urutkan skor tertinggi = peringkat 1
        $q = mysqli_query($conn, "SELECT mp.id as mp_id, mp.username, mp.score,
                                         u.id as user_id, u.elo_rating
                                  FROM mass_players mp
                                  JOIN users u ON mp.username = u.username
                                  WHERE mp.room_code='$room'
                                  ORDER BY mp.score DESC");

        $players = [];
        $rank    = 1;
        while ($r = mysqli_fetch_assoc($q)) {
            $r['peringkat'] = $rank++;
            $r['elo_lama']  = !empty($r['elo_rating']) ? (int)$r['elo_rating'] : 1000;
            $players[]      = $r;
        }

        $N = count($players);

        if ($N >= 2) {
            // K dinamis: makin banyak pemain, makin kecil perubahan per duel
            $K = 32 / max(1, ($N / 2));

            foreach ($players as &$p1) {
                $E_total = 0; // Total expected score
                $S_total = 0; // Total actual score

                foreach ($players as $p2) {
                    if ($p1['user_id'] == $p2['user_id']) continue;

                    // Peluang p1 mengalahkan p2
                    $E_total += 1 / (1 + pow(10, ($p2['elo_lama'] - $p1['elo_lama']) / 400));

                    // Hasil aktual berdasarkan peringkat
                    if ($p1['peringkat'] < $p2['peringkat']) {
                        $S_total += 1;   // p1 lebih tinggi = menang
                    } elseif ($p1['peringkat'] == $p2['peringkat']) {
                        $S_total += 0.5; // seri
                    }
                    // kalah = tambah 0
                }

                $perubahan   = round($K * ($S_total - $E_total));
                $elo_baru    = max(0, $p1['elo_lama'] + $perubahan);
                $p1['elo_baru']    = $elo_baru;
                $p1['perubahan']   = $perubahan;

                // Update tabel users
                mysqli_query($conn, "UPDATE users SET elo_rating=$elo_baru WHERE id=".(int)$p1['user_id']);

                // Update tabel mass_players (elo_change & final_elo)
                mysqli_query($conn, "UPDATE mass_players
                                     SET elo_change=$perubahan, final_elo=$elo_baru
                                     WHERE id=".(int)$p1['mp_id']);

                // Sinkronisasi session untuk pemain yang sedang login
                if ($p1['username'] === ($_SESSION['username'] ?? '') ||
                    $p1['username'] === ($_SESSION['nama_user'] ?? '')) {
                    $_SESSION['elo_rating'] = $elo_baru;
                }
            }
            unset($p1);

            // Simpan ke riwayat massal
            foreach ($players as $p) {
                $uname = mysqli_real_escape_string($conn, $p['username']);
                mysqli_query($conn, "INSERT INTO mass_history
                                        (room_code, username, peringkat, final_score, elo_before, elo_after, elo_change)
                                     VALUES
                                        ('$room', '$uname', {$p['peringkat']}, {$p['score']},
                                         {$p['elo_lama']}, {$p['elo_baru']}, {$p['perubahan']})");
            }

            // Tandai ruangan selesai dihitung
            mysqli_query($conn, "UPDATE mass_rooms SET is_finished=1, status='finished' WHERE room_code='$room'");
        } else if ($N == 1) {
            // Hanya 1 pemain — tidak ada perubahan ELO, langsung tandai selesai
            mysqli_query($conn, "UPDATE mass_rooms SET is_finished=1, status='finished' WHERE room_code='$room'");
        }
    }

    echo json_encode(['success' => true]);
    exit;
}

// --------------------------------------------------------
// GET FINAL RESULTS (Polling semua pemain setelah selesai)
// --------------------------------------------------------
if ($action == 'get_final_results') {
    $res      = mysqli_query($conn, "SELECT is_finished FROM mass_rooms WHERE room_code='$room'");
    $roomData = mysqli_fetch_assoc($res);

    if ($roomData && (int)$roomData['is_finished'] == 1) {
        $q = mysqli_query($conn, "SELECT mp.username, mp.score, mp.elo_change, u.elo_rating
                                  FROM mass_players mp
                                  JOIN users u ON mp.username = u.username
                                  WHERE mp.room_code='$room'
                                  ORDER BY mp.score DESC");
        $leaderboard = [];
        while ($r = mysqli_fetch_assoc($q)) {
            $leaderboard[] = $r;

            // Sinkronisasi session masing-masing pemain saat menarik hasil akhir
            if ($r['username'] === $my_username) {
                $_SESSION['elo_rating'] = (int)$r['elo_rating'];
            }
        }

        echo json_encode(['success' => true, 'leaderboard' => $leaderboard]);
    } else {
        // Host belum selesai memproses — client polling ulang
        echo json_encode(['success' => false, 'waiting' => true]);
    }
    exit;
}

// --------------------------------------------------------
// LEAVE / CANCEL ROOM
// --------------------------------------------------------
if ($action == 'leave_room' || $action == 'cancel_room') {
    if ($role == 'host' && $action == 'cancel_room') {
        mysqli_query($conn, "DELETE FROM mass_rooms WHERE room_code='$room'");
    }
    mysqli_query($conn, "DELETE FROM mass_players WHERE room_code='$room' AND username='$my_username'");
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action tidak dikenali.']);
?>