<?php
error_reporting(0); ini_set('display_errors', 0);
session_start(); require_once __DIR__ . "/../config.php";

// --------------------------------------------------------
// AUTO-CLEANUP
// --------------------------------------------------------
mysqli_query($conn, "DELETE FROM mass_players WHERE last_update < (NOW() - INTERVAL 1 MINUTE)");
mysqli_query($conn, "DELETE FROM mass_rooms WHERE status='waiting' AND room_code NOT IN (SELECT room_code FROM mass_players)");
mysqli_query($conn, "DELETE FROM battle_rooms WHERE status='waiting' AND last_update < (NOW() - INTERVAL 1 MINUTE)");
mysqli_query($conn, "DELETE FROM battle_challenges WHERE status='pending' AND created_at < (NOW() - INTERVAL 5 MINUTE)");

$my_username = $_SESSION['username'] ?? $_SESSION['nama_user'] ?? '';
if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

// Perbarui aktivitas user
if (!empty($my_username)) {
    mysqli_query($conn, "UPDATE users SET last_activity=NOW(), current_activity='Di Lobby' WHERE username='$my_username'");

    // -------------------------------------------------------
    // SINKRONISASI ELO SESSION: Selalu ambil dari DB agar
    // tampilan navbar konsisten setelah duel/massal selesai
    // -------------------------------------------------------
    $q_sync = mysqli_query($conn, "SELECT elo_rating FROM users WHERE username='$my_username'");
    if ($r_sync = mysqli_fetch_assoc($q_sync)) {
        $_SESSION['elo_rating'] = (int)$r_sync['elo_rating'];
    }
}

// --------------------------------------------------------
// SEND CHALLENGE (Tantang dari Lobby, anti-spam)
// --------------------------------------------------------
if ($action == 'send_challenge') {
    $target = mysqli_real_escape_string($conn, $_POST['target'] ?? '');
    $room   = "MPA-" . strtoupper(substr(md5(uniqid()), 0, 4));

    // Batalkan tantangan pending sebelumnya ke target yang sama
    mysqli_query($conn, "UPDATE battle_challenges SET status='canceled'
                         WHERE target_username='$target' AND status='pending'");
    mysqli_query($conn, "INSERT INTO battle_challenges (sender, target_username, room_code, status)
                         VALUES ('$my_username', '$target', '$room', 'pending')");

    echo json_encode(['success' => true, 'room' => $room]);
    exit;
}

// --------------------------------------------------------
// RESPOND CHALLENGE
// --------------------------------------------------------
if ($action == 'respond_challenge') {
    $chal_id = (int)($_POST['challenge_id'] ?? 0);
    $resp    = mysqli_real_escape_string($conn, $_POST['response'] ?? '');

    // Hanya izinkan nilai 'accepted' atau 'declined'
    if (in_array($resp, ['accepted', 'declined'])) {
        mysqli_query($conn, "UPDATE battle_challenges SET status='$resp' WHERE id=$chal_id");
    }

    echo json_encode(['success' => true]);
    exit;
}

// --------------------------------------------------------
// SEND CHAT LOBBY
// --------------------------------------------------------
if ($action == 'send_chat') {
    $message = mysqli_real_escape_string($conn, trim($_POST['message'] ?? ''));
    if (!empty($message) && !empty($my_username)) {
        mysqli_query($conn, "INSERT INTO global_chat (username, message, created_at)
                             VALUES ('$my_username', '$message', NOW())");
    }
    echo json_encode(['success' => true]);
    exit;
}

// --------------------------------------------------------
// GET LEADERBOARD ELO (Top 50)
// --------------------------------------------------------
if ($action == 'get_leaderboard') {
    $leaderboard = [];
    $q_lb = mysqli_query($conn, "SELECT username, elo_rating FROM users ORDER BY elo_rating DESC, id ASC LIMIT 50");
    if ($q_lb) {
        while ($row = mysqli_fetch_assoc($q_lb)) $leaderboard[] = $row;
    }
    echo json_encode(['leaderboard' => $leaderboard]);
    exit;
}

// --------------------------------------------------------
// POLLING DATA LOBBY (default)
// --------------------------------------------------------

// Duel 1v1 yang sedang menunggu guest
$open_duels = [];
$q_duels = mysqli_query($conn, "SELECT room_code, host_name
                                 FROM battle_rooms
                                 WHERE status='waiting' AND guest_name IS NULL
                                 ORDER BY last_update DESC LIMIT 5");
if ($q_duels) while ($r = mysqli_fetch_assoc($q_duels)) $open_duels[] = $r;

// Room massal yang sedang menunggu
$waiting_mass = [];
$q_mass = mysqli_query($conn, "SELECT r.room_code, r.room_name, r.host_name, r.max_players,
                                       (SELECT COUNT(*) FROM mass_players WHERE room_code = r.room_code) as player_count
                                FROM mass_rooms r
                                WHERE r.status='waiting'
                                  AND (SELECT COUNT(*) FROM mass_players WHERE room_code=r.room_code) > 0
                                ORDER BY r.created_at DESC LIMIT 4");
if ($q_mass) while ($r = mysqli_fetch_assoc($q_mass)) $waiting_mass[] = $r;

// User online (tidak termasuk diri sendiri)
$online_users = [];
$my_safe = mysqli_real_escape_string($conn, $my_username);
$q_users = mysqli_query($conn, "SELECT username, elo_rating, current_activity
                                 FROM users
                                 WHERE last_activity >= (NOW() - INTERVAL 2 MINUTE)
                                   AND username != '$my_safe'
                                 ORDER BY elo_rating DESC");
if ($q_users) while ($r = mysqli_fetch_assoc($q_users)) $online_users[] = $r;

// Chat global (30 pesan terakhir)
$chats = [];
$q_chats = mysqli_query($conn, "SELECT username, message, DATE_FORMAT(created_at,'%H:%i') as waktu
                                  FROM global_chat ORDER BY id DESC LIMIT 30");
if ($q_chats) while ($r = mysqli_fetch_assoc($q_chats)) $chats[] = $r;

// Tantangan masuk untuk user ini
$my_challenges = [];
if (!empty($my_username)) {
    $q_chal = mysqli_query($conn, "SELECT id, sender, room_code
                                    FROM battle_challenges
                                    WHERE target_username='$my_safe' AND status='pending'
                                    ORDER BY id DESC LIMIT 1");
    if ($q_chal) while ($r = mysqli_fetch_assoc($q_chal)) $my_challenges[] = $r;
}

echo json_encode([
    'open_duels'    => $open_duels,
    'waiting_mass'  => $waiting_mass,
    'online_users'  => $online_users,
    'chats'         => array_reverse($chats),
    'my_challenges' => $my_challenges,
    // Kirim ELO terbaru user ke frontend agar navbar bisa diupdate tanpa reload
    'my_elo'        => $_SESSION['elo_rating'] ?? 1000
]);
?>