<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'cat_simulation';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 1;
$sql = "SELECT * FROM huruf_hilang WHERE id = $id";
$result = $conn->query($sql);

$data = [];
if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
}

echo json_encode($data);

$conn->close();
?> 