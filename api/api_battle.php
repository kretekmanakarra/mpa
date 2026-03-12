<?php
error_reporting(0); ini_set('display_errors', 0);
session_start(); require_once __DIR__ . "/../config.php";

// ========================================================
// AUTO REPAIR DATABASE
// ========================================================
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS battle_rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_code VARCHAR(20) UNIQUE,
    host_name VARCHAR(50),
    guest_name VARCHAR(50) NULL,
    host_score INT DEFAULT 0,
    host_answered INT DEFAULT 0,
    guest_score INT DEFAULT 0,
    guest_answered INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'waiting',
    last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS battle_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender VARCHAR(50),
    target_username VARCHAR(50),
    room_code VARCHAR(20),
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS battle_chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_code VARCHAR(20),
    username VARCHAR(50),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// --------------------------------------------------------
// TABEL RIWAYAT DUEL - Untuk histori & audit trail ELO
// --------------------------------------------------------
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS battle_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_code VARCHAR(20),
    host_name VARCHAR(50),
    guest_name VARCHAR(50),
    host_score INT DEFAULT 0,
    guest_score INT DEFAULT 0,
    host_elo_before INT DEFAULT 1000,
    guest_elo_before INT DEFAULT 1000,
    host_elo_after INT DEFAULT 1000,
    guest_elo_after INT DEFAULT 1000,
    host_elo_change INT DEFAULT 0,
    guest_elo_change INT DEFAULT 0,
    winner VARCHAR(50) NULL,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Tambah kolom secara aman (abaikan jika sudah ada)
@mysqli_query($conn, "ALTER TABLE battle_rooms ADD COLUMN start_time BIGINT NULL DEFAULT NULL");
@mysqli_query($conn, "ALTER TABLE battle_rooms ADD COLUMN host_elo_change INT DEFAULT 0");
@mysqli_query($conn, "ALTER TABLE battle_rooms ADD COLUMN guest_elo_change INT DEFAULT 0");
@mysqli_query($conn, "ALTER TABLE battle_rooms ADD COLUMN is_finished INT DEFAULT 0");
@mysqli_query($conn, "ALTER TABLE battle_rooms ADD COLUMN role VARCHAR(10) DEFAULT NULL");

// CLEANUP ROOM MATI
mysqli_query($conn, "DELETE FROM battle_rooms WHERE status='waiting' AND last_update < (NOW() - INTERVAL 2 MINUTE)");
mysqli_query($conn, "DELETE FROM battle_challenges WHERE status='pending' AND created_at < (NOW() - INTERVAL 5 MINUTE)");

if(ob_get_length()) ob_clean();
header('Content-Type: application/json');

$action      = $_POST['action'] ?? '';
$room        = strtoupper(mysqli_real_escape_string($conn, $_POST['room'] ?? ''));
$role        = $_POST['role'] ?? '';
$my_username = $_SESSION['username'] ?? $_SESSION['nama_user'] ?? 'Casis';

// --------------------------------------------------------
// SEND CHAT
// --------------------------------------------------------
if ($action == 'send_chat') {
    $msg = mysqli_real_escape_string($conn, trim($_POST['message'] ?? ''));
    if (!empty($msg) && !empty($room)) {
        mysqli_query($conn, "INSERT INTO battle_chat (room_code, username, message) VALUES ('$room', '$my_username', '$msg')");
    }
    echo json_encode(['success' => true]);
    exit;
}

// --------------------------------------------------------
// SEND INVITE (dari dalam ruang tunggu ke user online)
// --------------------------------------------------------
if ($action == 'send_invite') {
    $target = mysqli_real_escape_string($conn, $_POST['target'] ?? '');
    mysqli_query($conn, "UPDATE battle_challenges SET status='canceled' WHERE target_username='$target' AND status='pending'");
    mysqli_query($conn, "INSERT INTO battle_challenges (sender, target_username, room_code, status) VALUES ('$my_username', '$target', '$room', 'pending')");
    echo json_encode(['success' => true]);
    exit;
}

// --------------------------------------------------------
// INIT & POLLING (Ruang Tunggu)
// --------------------------------------------------------
if ($action == 'init') {
    if ($role == 'host') {
        mysqli_query($conn, "INSERT INTO battle_rooms (room_code, host_name, status)
                             VALUES ('$room', '$my_username', 'waiting')
                             ON DUPLICATE KEY UPDATE last_update=NOW()");
    } else if ($role == 'guest') {
        mysqli_query($conn, "UPDATE battle_rooms
                             SET guest_name='$my_username', last_update=NOW()
                             WHERE room_code='$room' AND (guest_name IS NULL OR guest_name='' OR guest_name='$my_username')");
    }

    // Perbarui aktivitas user
    mysqli_query($conn, "UPDATE users SET last_activity=NOW(), current_activity='Duel di $room' WHERE username='$my_username'");

    $res       = mysqli_query($conn, "SELECT * FROM battle_rooms WHERE room_code='$room'");
    $room_data = mysqli_fetch_assoc($res);

    $chats = [];
    $qc = mysqli_query($conn, "SELECT username, message, DATE_FORMAT(created_at,'%H:%i') as waktu
                               FROM battle_chat WHERE room_code='$room' ORDER BY id DESC LIMIT 20");
    if ($qc) while ($rc = mysqli_fetch_assoc($qc)) $chats[] = $rc;

    $online_users = [];
    $exclude_guest = mysqli_real_escape_string($conn, $room_data['guest_name'] ?? '');
    $q_users = mysqli_query($conn, "SELECT username, elo_rating FROM users
                                    WHERE last_activity >= (NOW() - INTERVAL 2 MINUTE)
                                      AND username != '$my_username'
                                      AND username != '$exclude_guest'
                                    ORDER BY elo_rating DESC LIMIT 10");
    if ($q_users) while ($ru = mysqli_fetch_assoc($q_users)) $online_users[] = $ru;

    echo json_encode([
        'status'      => $room_data['status']     ?? 'waiting',
        'hostName'    => $room_data['host_name']  ?? '',
        'guestName'   => $room_data['guest_name'] ?? '',
        'startTime'   => $room_data['start_time'] ?? null,
        'chats'       => array_reverse($chats),
        'online_users'=> $online_users
    ]);
    exit;
}

// --------------------------------------------------------
// START GAME (Hanya Host)
// --------------------------------------------------------
if ($action == 'start_game' && $role == 'host') {
    $start_time_ms = (time() * 1000) + 2500;
    mysqli_query($conn, "UPDATE battle_rooms SET status='playing', start_time='$start_time_ms' WHERE room_code='$room'");
    echo json_encode(['success' => true, 'startTime' => $start_time_ms]);
    exit;
}

// --------------------------------------------------------
// SYNC SKOR LIVE (kedua pemain polling ini)
// --------------------------------------------------------
if ($action == 'sync') {
    $score = (int)($_POST['score'] ?? 0);
    $ans   = (int)($_POST['answered'] ?? 0);

    if ($role == 'host') {
        mysqli_query($conn, "UPDATE battle_rooms SET host_score=$score, host_answered=$ans, last_update=NOW() WHERE room_code='$room'");
    } else {
        mysqli_query($conn, "UPDATE battle_rooms SET guest_score=$score, guest_answered=$ans, last_update=NOW() WHERE room_code='$room'");
    }

    $res = mysqli_query($conn, "SELECT * FROM battle_rooms WHERE room_code='$room'");
    $d   = mysqli_fetch_assoc($res);

    echo json_encode([
        'enemyScore'    => ($role == 'host') ? (int)$d['guest_score']    : (int)$d['host_score'],
        'enemyAnswered' => ($role == 'host') ? (int)$d['guest_answered'] : (int)$d['host_answered'],
        'status'        => $d['status'] ?? 'playing'
    ]);
    exit;
}

// --------------------------------------------------------
// FINISH MATCH & HITUNG ELO (Hanya Host yang kirim)
// ========================================================
// ALGORITMA ELO:
//   Expected = 1 / (1 + 10^((ELO_lawan - ELO_saya) / 400))
//   ELO_baru = ELO_lama + K * (Hasil - Expected)
//   K = 32 (standar)
//   Hasil: Menang=1, Seri=0.5, Kalah=0
//   ELO minimal = 0
// --------------------------------------------------------
if ($action == 'finish_match' && $role == 'host') {
    $res = mysqli_query($conn, "SELECT * FROM battle_rooms WHERE room_code='$room'");
    $d   = mysqli_fetch_assoc($res);

    // Hanya proses 1x & pastikan ada guest
    if ($d && (int)$d['is_finished'] == 0 && !empty($d['guest_name'])) {
        $host_name  = $d['host_name'];
        $guest_name = $d['guest_name'];
        $host_score = (int)$d['host_score'];
        $guest_score= (int)$d['guest_score'];

        // Ambil data ELO kedua pemain
        $qh = mysqli_query($conn, "SELECT id, elo_rating FROM users WHERE username='$host_name'");
        $qg = mysqli_query($conn, "SELECT id, elo_rating FROM users WHERE username='$guest_name'");

        if ($qh && $qg && mysqli_num_rows($qh) > 0 && mysqli_num_rows($qg) > 0) {
            $rh    = mysqli_fetch_assoc($qh);
            $rg    = mysqli_fetch_assoc($qg);
            $elo_h = !empty($rh['elo_rating']) ? (int)$rh['elo_rating'] : 1000;
            $elo_g = !empty($rg['elo_rating']) ? (int)$rg['elo_rating'] : 1000;

            // Hitung Expected Score
            $E_h = 1 / (1 + pow(10, ($elo_g - $elo_h) / 400));
            $E_g = 1 / (1 + pow(10, ($elo_h - $elo_g) / 400));

            // Tentukan Hasil
            if ($host_score > $guest_score) {
                $S_h = 1; $S_g = 0; $winner = $host_name;
            } elseif ($guest_score > $host_score) {
                $S_h = 0; $S_g = 1; $winner = $guest_name;
            } else {
                $S_h = 0.5; $S_g = 0.5; $winner = null;
            }

            $K = 32;
            $elo_h_baru = max(0, round($elo_h + $K * ($S_h - $E_h)));
            $elo_g_baru = max(0, round($elo_g + $K * ($S_g - $E_g)));

            $change_h = $elo_h_baru - $elo_h;
            $change_g = $elo_g_baru - $elo_g;

            // --- Update ELO di tabel users ---
            mysqli_query($conn, "UPDATE users SET elo_rating=$elo_h_baru WHERE id=".(int)$rh['id']);
            mysqli_query($conn, "UPDATE users SET elo_rating=$elo_g_baru WHERE id=".(int)$rg['id']);

            // --- Simpan perubahan ke battle_rooms ---
            $winner_esc = $winner ? mysqli_real_escape_string($conn, $winner) : 'NULL';
            mysqli_query($conn, "UPDATE battle_rooms
                                 SET is_finished=1,
                                     host_elo_change=$change_h,
                                     guest_elo_change=$change_g,
                                     status='finished'
                                 WHERE room_code='$room'");

            // --- Simpan ke riwayat (audit trail) ---
            $winner_val = $winner ? "'$winner_esc'" : 'NULL';
            mysqli_query($conn, "INSERT INTO battle_history
                                    (room_code, host_name, guest_name, host_score, guest_score,
                                     host_elo_before, guest_elo_before, host_elo_after, guest_elo_after,
                                     host_elo_change, guest_elo_change, winner)
                                 VALUES
                                    ('$room', '$host_name', '$guest_name', $host_score, $guest_score,
                                     $elo_h, $elo_g, $elo_h_baru, $elo_g_baru,
                                     $change_h, $change_g, $winner_val)");

            // --- Sinkronisasi session untuk HOST ---
            if ($host_name === ($_SESSION['username'] ?? '') || $host_name === ($_SESSION['nama_user'] ?? '')) {
                $_SESSION['elo_rating'] = $elo_h_baru;
            }

            echo json_encode(['success' => true, 'elo_processed' => true]);
            exit;
        }
    }

    // Sudah diproses sebelumnya — tetap kembalikan sukses
    echo json_encode(['success' => true, 'elo_processed' => false]);
    exit;
}

// --------------------------------------------------------
// GET ELO CHANGE (Polling oleh kedua pemain setelah selesai)
// --------------------------------------------------------
if ($action == 'get_elo_change') {
    $res = mysqli_query($conn, "SELECT * FROM battle_rooms WHERE room_code='$room'");
    $d   = mysqli_fetch_assoc($res);

    if ($d && (int)$d['is_finished'] == 1) {
        $my_change    = ($role == 'host') ? (int)$d['host_elo_change']  : (int)$d['guest_elo_change'];
        $enemy_change = ($role == 'host') ? (int)$d['guest_elo_change'] : (int)$d['host_elo_change'];
        $enemy_name   = ($role == 'host') ? $d['guest_name'] : $d['host_name'];

        // Tarik ELO terbaru langsung dari tabel users (bukan dari battle_rooms)
        $my_new_elo    = 1000;
        $enemy_new_elo = 1000;

        $q_me = mysqli_query($conn, "SELECT elo_rating FROM users WHERE username='$my_username'");
        if ($rm = mysqli_fetch_assoc($q_me)) {
            $my_new_elo = (int)$rm['elo_rating'];
            // Sinkronisasi session setiap pemain saat mengambil hasil
            $_SESSION['elo_rating'] = $my_new_elo;
        }

        $enemy_esc = mysqli_real_escape_string($conn, $enemy_name);
        $q_en = mysqli_query($conn, "SELECT elo_rating FROM users WHERE username='$enemy_esc'");
        if ($re = mysqli_fetch_assoc($q_en)) {
            $enemy_new_elo = (int)$re['elo_rating'];
        }

        echo json_encode([
            'success'       => true,
            'my_change'     => $my_change,
            'enemy_change'  => $enemy_change,
            'my_new_elo'    => $my_new_elo,
            'enemy_new_elo' => $enemy_new_elo
        ]);
    } else {
        // Belum selesai diproses host — client harus polling ulang
        echo json_encode(['success' => false, 'waiting' => true]);
    }
    exit;
}

// --------------------------------------------------------
// CANCEL ROOM (Host)
// --------------------------------------------------------
if ($action == 'cancel_room' && $role == 'host') {
    mysqli_query($conn, "DELETE FROM battle_rooms WHERE room_code='$room'");
    mysqli_query($conn, "UPDATE battle_challenges SET status='canceled' WHERE room_code='$room'");
    echo json_encode(['success' => true]);
    exit;
}

// --------------------------------------------------------
// LEAVE ROOM (Guest)
// --------------------------------------------------------
if ($action == 'leave_room') {
    if ($role == 'guest') {
        mysqli_query($conn, "UPDATE battle_rooms SET guest_name=NULL WHERE room_code='$room'");
    }
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action tidak dikenali.']);
?>