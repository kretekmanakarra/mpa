<?php
session_start();
require_once __DIR__ . "/../koneksi3.php";

// Pastikan parameter id ada di URL (bisa angka berapa saja termasuk yang dikirim browser)
if (isset($_GET['id'])) {
    
    $id = mysqli_real_escape_string($conn, $_GET['id']); 

    // Ambil data untuk hapus file lampiran
    $cek_file = mysqli_query($conn, "SELECT gambar FROM notifikasi WHERE id = '$id'");
    $data = mysqli_fetch_assoc($cek_file);

    if ($data) {
        $nama_file = $data['gambar'];

        // Eksekusi hapus hanya untuk ID tersebut
        if (mysqli_query($conn, "DELETE FROM notifikasi WHERE id = '$id'")) {
            if (!empty($nama_file) && file_exists("uploads/" . $nama_file)) {
                unlink("uploads/" . $nama_file);
            }
            header("Location: admin_notifikasi.php?status=deleted");
            exit();
        }
    } else {
        echo "Data dengan ID $id tidak ditemukan di database.";
    }
} else {
    echo "Parameter ID tidak ditemukan di URL.";
}
?>