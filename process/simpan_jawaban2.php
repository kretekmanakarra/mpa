<?php
// simpan_jawaban.php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!empty($data['jawaban'])) {
    $conn = new mysqli('localhost', 'root', '', 'nama_database');

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'error' => 'Koneksi gagal']);
        exit;
    }

    $user_id = $_SESSION['user_id'] ?? 0;
    $jawaban_serial = json_encode($data['jawaban']);

    $stmt = $conn->prepare("INSERT INTO jawaban_passhand (user_id, jawaban, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("is", $user_id, $jawaban_serial);
    $success = $stmt->execute();

    echo json_encode(['success' => $success]);
} else {
    echo json_encode(['success' => false, 'error' => 'Data kosong']);
}
?>
