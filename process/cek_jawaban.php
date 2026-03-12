<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'cat_simulation';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$question_id = $_POST['question_id'];
$selected_option = $_POST['selected_option'];

$sql = "SELECT jawaban_benar FROM huruf_hilang WHERE id = $question_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $is_correct = ($selected_option === $row['jawaban_benar']) ? true : false;
    echo json_encode(['is_correct' => $is_correct]);
} else {
    echo json_encode(['is_correct' => false]);
}

$conn->close();
?>
