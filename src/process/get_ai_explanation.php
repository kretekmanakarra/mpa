<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$question = $data['question'] ?? '';
$userAnswer = $data['user_answer'] ?? 'Belum dijawab';
$correctAnswer = $data['correct_answer'] ?? '';

if (!$question || !$correctAnswer) {
    echo json_encode(['explanation' => 'Data soal tidak lengkap.']);
    exit;
}

// Konfigurasi Gemini API
$apiKey = 'AIzaSyA9HfIWZN28HMQC0hXIcEfjaxbJbWn8szA'; 
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

// Prompt untuk AI
$prompt = "Anda adalah asisten tutor ujian. Berikan penjelasan singkat (maksimal 3 kalimat) dalam Bahasa Indonesia tentang soal berikut.\n\n"
        . "Pertanyaan: $question\n"
        . "Jawaban Benar: $correctAnswer\n"
        . "Jawaban User: $userAnswer\n\n"
        . "Jelaskan mengapa jawaban tersebut benar secara logis atau historis.";

$payload = [
    "contents" => [
        ["parts" => [["text" => $prompt]]]
    ]
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$result = json_decode($response, true);
curl_close($ch);

// Ambil teks dari struktur respons Gemini
$explanation = $result['candidates'][0]['content']['parts'][0]['text'] 
               ?? "Maaf, AI gagal memberikan penjelasan saat ini.";

echo json_encode(['explanation' => $explanation]);