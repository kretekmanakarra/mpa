<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'cat_simulation';

$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT question, option_a, option_b, option_c, option_d, option_e FROM huruf_hilang WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Tidak ada data"]);
}

$conn->close();
?>
