<?php
// sambungkan ke database
require_once __DIR__ . "/../koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);
$nomor = intval($data['nomor']);
$jawaban = intval($data['jawaban']);

// contoh simpan ke session atau tabel
$_SESSION['jawaban'][$nomor] = $jawaban;

// atau simpan ke database langsung jika ada tabel user_jawaban
/*
$user_id = 1; // ganti dengan ID user aktif
$sql = "INSERT INTO user_jawaban (user_id, nomor_soal, jawaban) 
        VALUES ($user_id, $nomor, $jawaban)
        ON DUPLICATE KEY UPDATE jawaban = $jawaban";
mysqli_query($conn, $sql);
*/

echo json_encode(['status' => 'ok']);
?>
