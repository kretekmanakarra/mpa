<?php
session_start();
require_once __DIR__ . "/../koneksi.php";

// Proteksi admin bisa ditambahkan di sini

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Update status is_active menjadi 1
    $stmt = $koneksi->prepare("UPDATE users SET is_active = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Berhasil diaktifkan, kembali ke halaman admin
        echo "<script>alert('Akun berhasil diaktifkan!'); window.location='admin_konfirmasi.php';</script>";
    } else {
        echo "Gagal mengaktifkan akun.";
    }
}
?>