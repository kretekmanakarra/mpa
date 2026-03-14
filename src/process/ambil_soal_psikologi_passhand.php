<?php
require '../config.php';
header('Content-Type: application/json');

$nomor = isset($_GET['nomor']) ? (int)$_GET['nomor'] : 1;

// Mengambil data soal berdasarkan nomor
$query = mysqli_query($conn, "SELECT * FROM soal_passhand WHERE nomor = $nomor");
$data = mysqli_fetch_assoc($query);

if ($data) {
    echo json_encode([
        "question" => $data['pertanyaan'],
        "key"      => (int)$data['jawaban_benar'] // Pastikan nama kolom sesuai (jawaban_benar)
    ]);
} else {
    echo json_encode([
        "question" => "Soal tidak ditemukan.",
        "key"      => null
    ]);
}
?>