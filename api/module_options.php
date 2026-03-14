<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$cards = [
    'tryout_kecerdasan' => 0,
    'mental_ideologi' => 0,
    'pmk' => 0,
    'mb' => 0
];

$sql = "SELECT nama_card, status FROM kontrol_card";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (array_key_exists($row['nama_card'], $cards)) {
            $cards[$row['nama_card']] = (int)$row['status'];
        }
    }
}

$conn->close();
echo json_encode($cards);
?>