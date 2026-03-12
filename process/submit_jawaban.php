<?php
session_start();
require_once __DIR__ . "/../koneksi.php"; // Pastikan file koneksi ke database ada

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id']; // Ambil ID user dari sesi
    $kategori = $_POST['kategori']; // Kategori soal (misal: Pengetahuan Umum, Matematika, dll.)
    $jawaban = $_POST['jawaban']; // Jawaban user dalam bentuk array

    // Simpan jawaban ke database
    foreach ($jawaban as $soal_id => $jawab) {
        $sql = "INSERT INTO hasil_tryout (user_id, soal_id, jawaban, kategori) 
                VALUES ('$user_id', '$soal_id', '$jawab', '$kategori')
                ON DUPLICATE KEY UPDATE jawaban='$jawab'";
        mysqli_query($conn, $sql);
    }

    // Redirect ke halaman tryout berikutnya
    if ($kategori == 'Pengetahuan Umum') {
        header("Location: tryout_kecerdasan.php");
    } elseif ($kategori == 'Kecerdasan') {
        header("Location: tryout_kepribadian.php");
    } elseif ($kategori == 'Kepribadian') {
        header("Location: hasil_tryout.php");
    }
    exit();
} else {
    echo "Akses tidak valid!";
}
?>
