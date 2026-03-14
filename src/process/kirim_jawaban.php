<?php
// Koneksi ke database
$host = 'localhost'; // ganti dengan host database Anda
$db = 'nama_database'; // ganti dengan nama database Anda
$user = 'username'; // ganti dengan username database Anda
$pass = 'password'; // ganti dengan password database Anda

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data jawaban dari request
$data = json_decode(file_get_contents('php://input'), true);
$answers = $data['answers'];

// Simpan jawaban ke database
// Misalnya, kita simpan dengan ID pengguna yang sudah login
$userId = 1; // ganti dengan ID pengguna yang sebenarnya

foreach ($answers as $index => $answer) {
    // Simpan setiap jawaban
    $stmt = $conn->prepare("INSERT INTO jawaban (user_id, question_number, answer) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $userId, $index + 1, $answer); // +1 karena index array mulai dari 0
    $stmt->execute();
}

$stmt->close();
$conn->close();

// Kembalikan hasil skor atau respons lainnya
echo json_encode(['score' => 'Hasil skor Anda bisa dihitung di sini']);
?>
