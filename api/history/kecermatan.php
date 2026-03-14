<?php
ini_set('display_errors', 0);
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = (int)$_SESSION['user_id'];

// We need the username for this specific table
$stmt_user = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$username = $stmt_user->get_result()->fetch_assoc()['username'];
$stmt_user->close();

$response = [];

if ($username) {
    $stmt_hist = $conn->prepare(
        "SELECT id, paket_soal, tanggal, skor_akhir 
         FROM uji_kecermatan 
         WHERE nama_peserta = ? 
         ORDER BY id DESC"
    );
    $stmt_hist->bind_param("s", $username);
    $stmt_hist->execute();
    $history = $stmt_hist->get_result()->fetch_all(MYSQLI_ASSOC);
    $response['history'] = $history;
    $stmt_hist->close();
} else {
    $response['history'] = [];
}

$conn->close();
echo json_encode($response);
?>