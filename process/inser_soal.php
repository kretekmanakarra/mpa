<?php
// Ambil data JSON yang dikirim oleh JavaScript
$data = json_decode(file_get_contents("php://input"), true);

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cat_simulation";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Menyusun query untuk memasukkan data soal
$stmt = $conn->prepare("INSERT INTO soal (soal, jawaban_a, jawaban_b, jawaban_c, jawaban_d, jawaban_e, jawaban_benar, kelompok_soal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $soal, $jawaban_a, $jawaban_b, $jawaban_c, $jawaban_d, $jawaban_e, $jawaban_benar, $kelompok_soal);

$success = true;

// Loop untuk memasukkan 50 soal
foreach ($data['soal'] as $soalData) {
    $soal = $soalData['soal'];
    $jawaban_a = $soalData['jawaban_a'];
    $jawaban_b = $soalData['jawaban_b'];
    $jawaban_c = $soalData['jawaban_c'];
    $jawaban_d = $soalData['jawaban_d'];
    $jawaban_e = $soalData['jawaban_e'];
    $jawaban_benar = $soalData['jawaban_benar'];
    $kelompok_soal = $soalData['kelompok_soal'];

    if (!$stmt->execute()) {
        $success = false;
        break;
    }
}

$stmt->close();
$conn->close();

// Mengirim respon JSON
echo json_encode(['success' => $success]);
?>
