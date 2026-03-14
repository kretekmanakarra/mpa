<?php
require '../config.php';

// Ambil nomor soal dari parameter GET
$nomor = isset($_GET['nomor']) ? intval($_GET['nomor']) : 1;

// Siapkan pernyataan SQL untuk mengambil soal berdasarkan nomor
$sql = "SELECT * FROM soal_pengetahuan_umum WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $nomor);
$stmt->execute();
$result = $stmt->get_result();

// Cek jika soal ditemukan
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $response = [
        'soal' => $row['soal'],
        'opsi' => [
            $row['jawaban_a'],
            $row['jawaban_b'],
            $row['jawaban_c'],
            $row['jawaban_d']
        ]
    ];
    // Mengembalikan hasil dalam format JSON
    echo json_encode($response);
} else {
    // Jika tidak ada soal ditemukan
    echo json_encode(['error' => 'Soal tidak ditemukan.']);
}

// Tutup koneksi
$stmt->close();
$conn->close();
?>
