<?php
// simpan_jawaban_huruf_hilang.php
session_start(); // Mulai sesi untuk mengambil user_id

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Pastikan metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

// Ambil user_id dari sesi
$userId = $_SESSION['user_id'];

// Decode data JSON yang dikirim oleh client
$data = json_decode(file_get_contents("php://input"), true);

// Validasi data yang diterima
if (!isset($data['score']) || !isset($data['jawaban']) || !is_array($data['jawaban'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data format']);
    exit;
}

$score = $data['score'];
$userAnswers = $data['jawaban'];
$date = date('Y-m-d H:i:s'); // Timestamp saat ini untuk kolom `tanggal`

// Koneksi ke database
$host = 'localhost';
$dbname = 'cat_simulation';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

try {
    // Query untuk mendapatkan jawaban benar
    $answerStmt = $pdo->prepare("SELECT jawaban_benar FROM soal_pengetahuan_umum WHERE id_soal = :id_soal");

    // Query untuk menyimpan jawaban pengguna ke database
    $stmt = $pdo->prepare("
        INSERT INTO hasil_pengetahuan_umum 
        (user_id, id_soal, jawaban_user, jawaban_benar, skor, tanggal) 
        VALUES (:user_id, :id_soal, :jawaban_user, :jawaban_benar, :skor, :tanggal)
    ");

    // Loop untuk menyimpan jawaban ke database
    foreach ($userAnswers as $index => $answer) {
        $idSoal = 1 + $index; // id_soal mulai dari 1

        // Ambil jawaban benar dari database
        $answerStmt->execute([':id_soal' => $idSoal]);
        $correctAnswer = $answerStmt->fetchColumn();

        if ($correctAnswer === false) {
            echo json_encode(['status' => 'error', 'message' => "No correct answer found for id_soal $idSoal"]);
            exit;
        }

        // Hitung skor
        $score = ($answer === $correctAnswer ? 1 : -2);

        // Simpan data ke database
        $stmt->execute([
            ':user_id' => $userId,
            ':id_soal' => $idSoal,
            ':jawaban_user' => $answer,
            ':jawaban_benar' => $correctAnswer,
            ':skor' => $score,
            ':tanggal' => $date
        ]);
    }

    // Kirim respons sukses
    echo json_encode(['status' => 'success', 'message' => 'Data saved successfully']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save data: ' . $e->getMessage()]);
}
?>
