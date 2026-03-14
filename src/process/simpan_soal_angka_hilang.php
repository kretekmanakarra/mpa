<?php
header('Content-Type: application/json');

// Koneksi ke database
$host = 'localhost';
$db   = 'cat_simulation';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal: ' . $e->getMessage()]);
    exit;
}

// Ambil data dari POST request
$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['soal'])) {
    echo json_encode(['success' => false, 'message' => 'Data soal tidak ditemukan']);
    exit;
}

// Loop melalui setiap soal dan simpan ke database
foreach ($data['soal'] as $soal) {
    $stmt = $pdo->prepare("
        INSERT INTO soal_angka_hilang (soal, jawaban_a, jawaban_b, jawaban_c, jawaban_d, jawaban_e, jawaban_benar, kelompok, halaman)
        VALUES (:soal, :jawaban_a, :jawaban_b, :jawaban_c, :jawaban_d, :jawaban_e, :jawaban_benar, :kelompok, :halaman)
    ");

   // Di file simpan_soal_huruf_hilang.php
$stmt->execute([
    ':soal' => $soal['soal'],
    ':jawaban_a' => $soal['jawaban_a'],
    ':jawaban_b' => $soal['jawaban_b'],
    ':jawaban_c' => $soal['jawaban_c'],
    ':jawaban_d' => $soal['jawaban_d'],
    ':jawaban_e' => $soal['jawaban_e'],
    ':jawaban_benar' => $soal['jawaban_benar'],
    ':kelompok' => $soal['kelompok_soal'],
    ':halaman' => $soal['halaman'] // Gunakan nilai dari dropdown
]);

}

echo json_encode(['success' => true, 'message' => 'Soal berhasil disimpan']);