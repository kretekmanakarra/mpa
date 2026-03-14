<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'cat_simulation');

// Periksa koneksi
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Ambil data jawaban pengguna
$userId = 1; // Ganti dengan ID pengguna yang sesuai
$sql = "SELECT nomor_soal, jawaban FROM hasil_jawaban WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$userAnswers = [];
while ($row = $result->fetch_assoc()) {
    $userAnswers[$row['nomor_soal']] = $row['jawaban'];
}

// Hitung skor
$correctAnswersCount = 0;
$totalQuestions = 50;

for ($i = 1; $i <= $totalQuestions; $i++) {
    // Ambil jawaban benar dari database
    $sqlCorrect = "SELECT jawaban_benar FROM bahasa_inggris WHERE id = ?";
    $stmtCorrect = $conn->prepare($sqlCorrect);
    $stmtCorrect->bind_param("i", $i);
    $stmtCorrect->execute();
    $resultCorrect = $stmtCorrect->get_result();

    if ($resultCorrect->num_rows > 0) {
        $correctAnswer = $resultCorrect->fetch_assoc()['jawaban_benar'];

        // Bandingkan dengan jawaban pengguna
        $userAnswerTrimmed = isset($userAnswers[$i]) ? trim($userAnswers[$i]) : null;
        if (strcasecmp($userAnswerTrimmed, $correctAnswer) === 0) {
            $correctAnswersCount++;
        }
    } else {
        // Jika soal tidak ditemukan
        error_log("Soal dengan ID $i tidak ditemukan.");
    }
}

// Hitung total jawaban dan skor
$totalAnswersCount = count($userAnswers);
$incorrectAnswersCount = $totalAnswersCount - $correctAnswersCount;
$score = ($correctAnswersCount / $totalQuestions) * 100; // Hitung skor dalam persentase

// Mempersiapkan respons
$response = [
    'score' => $score,
    'correctAnswers' => $correctAnswersCount,
    'incorrectAnswers' => $incorrectAnswersCount,
];

echo json_encode($response);

$conn->close();
?>
