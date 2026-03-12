<?php
header('Content-Type: application/json'); // Penting agar JavaScript tidak bingung

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode(['error' => 'Koneksi database gagal']);
    exit;
}

$nomor = isset($_GET['nomor']) ? (int)$_GET['nomor'] : 1;

// Tambahkan opsi_e jika ada di database
$sql = "SELECT `id`, `soal`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`, `opsi_e` FROM `soal_bahasa_indonesia` WHERE `id` = $nomor";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Pastikan kolom ini sesuai dengan isi database Anda
    $options = [
        $row['opsi_a'],
        $row['opsi_b'],
        $row['opsi_c'],
        $row['opsi_d'],
        $row['opsi_e'] // Hapus baris ini jika hanya ada 4 opsi
    ];
    
    echo json_encode([
        'question' => $row['soal'], 
        'options' => array_filter($options) // array_filter akan menghapus opsi jika null/kosong
    ]);
} else {
    echo json_encode([
        'error' => true,
        'question' => 'Soal nomor ' . $nomor . ' tidak ditemukan di database.',
        'options' => []
    ]);
}

$conn->close();
?>