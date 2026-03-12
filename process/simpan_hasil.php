<?php
session_start();

/** * KONFIGURASI DATABASE
 * Sesuaikan host, user, password, dan nama database Anda
 */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cat_simulation";

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Pastikan data dikirim melalui POST dan user sudah login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['username'])) {
    
    // Ambil data dari session dan POST
    $nama_peserta = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : $_SESSION['username'];
    $paket_soal   = mysqli_real_escape_string($conn, $_POST['paket']);
    $total_benar  = (int)$_POST['total_benar'];
    $ketelitian   = (float)$_POST['ketelitian'];
    $kecepatan    = (float)$_POST['kecepatan'];
    $skor_akhir   = (int)$_POST['skor_akhir'];

    /**
     * QUERY INSERT
     * Menggunakan tabel 'uji_kecermatan' agar muncul di admin_kecermatan.php
     */
    $sql = "INSERT INTO uji_kecermatan (nama_peserta, paket_soal, total_benar, ketelitian, kecepatan, skor_akhir) 
            VALUES ('$nama_peserta', '$paket_soal', '$total_benar', '$ketelitian', '$kecepatan', '$skor_akhir')";

    if (mysqli_query($conn, $sql)) {
        echo "Success: Data berhasil disimpan ke sistem monitoring.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Forbidden: Akses ditolak atau sesi berakhir.";
}

mysqli_close($conn);
?>