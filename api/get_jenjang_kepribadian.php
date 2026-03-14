<?php
header('Content-Type: application/json');
require_once '../../src/includes/config.php';

$sql_card = "SELECT nama_card, status FROM kontrol_card WHERE nama_card IN ('akpol2', 'bintara2', 'tamtama2')";
$result_card = $conn->query($sql_card);
$cards = [
    'akpol2' => 'nonaktif',
    'bintara2' => 'nonaktif',
    'tamtama2' => 'nonaktif'
];

if ($result_card) {
    while ($row = $result_card->fetch_assoc()) {
        $cards[$row['nama_card']] = $row['status'];
    }
}

echo json_encode($cards);
?>