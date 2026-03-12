<?php
header('Content-Type: application/json');
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

$conn = new mysqli('localhost', 'root', '', 'cat_simulation');
if ($conn->connect_error) {
    echo json_encode(['error' => "Koneksi gagal: " . $conn->connect_error]);
    exit;
}

$sql = "SELECT question, option_a, option_b, option_c, option_d, option_e FROM huruf_hilang WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);  // Mengembalikan data soal dalam format JSON
} else {
    echo json_encode(['error' => 'Tidak ada data untuk ID tersebut']);
}

$conn->close();
?>
