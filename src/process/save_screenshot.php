<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$data = json_decode(file_get_contents('php://input'), true);
file_put_contents('debug.txt', print_r($data, true)); // Hapus file ini setelah debugging

// Pastikan user sudah login dan memiliki username serta user_id
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User tidak terautentikasi']);
    exit;
}


if (isset($data['image'])) {
    $imageData = $data['image'];

    // Hilangkan bagian "data:image/png;base64," dari data URL
    $imageData = str_replace('data:image/png;base64,', '', $imageData);
    $imageData = str_replace(' ', '+', $imageData);
    $decodedImage = base64_decode($imageData);

    // Buat nama file berdasarkan username dan user_id (tambahkan timestamp agar unik)
    $userId = $_SESSION['user_id'];
    // Sanitasi username agar hanya mengandung karakter yang aman untuk nama file
    $username = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_SESSION['username']);
    $filename = "assets/{$username}_{$userId}_" . time() . ".png";

    // Simpan file ke folder assets
    if (file_put_contents($filename, $decodedImage)) {
        echo json_encode(['success' => true, 'filename' => $filename]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Data gambar tidak tersedia']);
}
?>
