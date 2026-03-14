<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'cat_simulation');

// Periksa koneksi
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Koneksi gagal: ' . $conn->connect_error]));
}

// Ambil data dari request JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['answers']) || !is_array($data['answers'])) {
    echo json_encode(['success' => false, 'message' => 'Format data tidak valid']);
    exit;
}

// Persiapkan query menggunakan prepared statement
$stmt = $conn->prepare("INSERT INTO hasil_bahasa_inggris (id_user, id_soal, jawaban_user) 
                        VALUES (?, ?, ?) 
                        ON DUPLICATE KEY UPDATE jawaban_user = VALUES(jawaban_user)");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Kesalahan SQL: ' . $conn->error]);
    exit;
}

// Bind parameter
$id_user = 1; // Sesuaikan dengan ID user yang sedang login

foreach ($data['answers'] as $nomor_soal => $jawaban) {
    $nomor_soal = intval($nomor_soal);
    $stmt->bind_param("iis", $id_user, $nomor_soal, $jawaban);
    
    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan jawaban: ' . $stmt->error]);
        exit;
    }
}

// Tangkap data dari request
$id_user = $_POST['id_user'];
$id_soal = $_POST['id_soal'];
$skor = $_POST['skor'];
$jawaban_benar = $_POST['jawaban_benar'];
$jawaban_salah = $_POST['jawaban_salah'];

// Periksa apakah id_soal ada dalam tabel soal_bahasa_inggris
$checkSoal = $conn->prepare("SELECT id FROM soal_bahasa_inggris WHERE id = ?");
$checkSoal->bind_param("i", $id_soal);
$checkSoal->execute();
$checkSoal->store_result();

if ($checkSoal->num_rows > 0) {
    // Jika id_soal valid, lakukan penyimpanan
    $stmt = $conn->prepare("
        INSERT INTO hasil_bahasa_inggris (id_user, id_soal, skor, jawaban_benar, jawaban_salah)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            skor = VALUES(skor),
            jawaban_benar = VALUES(jawaban_benar),
            jawaban_salah = VALUES(jawaban_salah)
    ");
    $stmt->bind_param("iisii", $userId, $id_soal, $skor, $jawaban_benar, $jawaban_salah);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Jawaban berhasil disimpan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan jawaban: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan jawaban: id_soal tidak ditemukan dalam soal_bahasa_inggris']);
}


// Tutup statement dan koneksi
$stmt->close();
$conn->close();
?>
