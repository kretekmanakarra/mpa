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
$response = [];

// 1. Fetch Psychology Stats
$stmt_stat = $conn->prepare(
    "SELECT COUNT(*) as total_tes, AVG(nilai_akhir) as rata_rata, SUM(CASE WHEN status = 'MEMENUHI SYARAT (MS)' THEN 1 ELSE 0 END) as total_ms FROM hasil_psikologi WHERE id_user = ?"
);
$stmt_stat->bind_param("i", $user_id);
$stmt_stat->execute();
$stats = $stmt_stat->get_result()->fetch_assoc();
$response['stats'] = [
    'total_tes' => (int)$stats['total_tes'],
    'rata_rata' => round((float)$stats['rata_rata'], 2),
    'total_ms' => (int)$stats['total_ms']
];
$stmt_stat->close();

// 2. Fetch Psychology History
$stmt_hist = $conn->prepare(
    "SELECT h.tgl_pengerjaan, h.nilai_akhir, h.status, p.nama_paket 
     FROM hasil_psikologi h 
     LEFT JOIN paket_soal p ON h.id_paket = p.id_paket 
     WHERE h.id_user = ? 
     ORDER BY h.tgl_pengerjaan DESC"
);
$stmt_hist->bind_param("i", $user_id);
$stmt_hist->execute();
$history = $stmt_hist->get_result()->fetch_all(MYSQLI_ASSOC);
$response['history'] = $history;
$stmt_hist->close();

$conn->close();
echo json_encode($response);
?>