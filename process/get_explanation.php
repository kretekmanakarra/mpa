<?php
require_once __DIR__ . "/../vendor/autoload.php";

use Dotenv\Dotenv;
use OpenAI\Client;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

header('Content-Type: application/json');

try {
    // Validasi input
    $json = file_get_contents('php://input');
    if ($json === false) {
        throw new Exception('Gagal membaca input');
    }

    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Format JSON tidak valid');
    }

    if (empty($data['question'])) {
        throw new Exception('Pertanyaan tidak boleh kosong');
    }

    // Gunakan environment variable untuk API key
    $apiKey = getenv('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');
    if (empty($apiKey)) {
        throw new Exception('Konfigurasi server tidak valid');
    }

    // Inisialisasi client OpenAI
    $client = new Client($apiKey);

    // Request ke OpenAI
    $response = $client->chat()->completions()->create([
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            [
                'role' => 'system',
                'content' => "Anda adalah tutor psikometri profesional. Berikan penjelasan langkah demi langkah dalam Bahasa Indonesia yang mudah dipahami."
            ],
            [
                'role' => 'user',
                'content' => "Berikan penjelasan lengkap untuk menyelesaikan soal berikut: " . trim($data['question'])
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 1000,
        'top_p' => 0.9
    ]);

    // Validasi respons
    if (!isset($response->choices[0]->message->content)) {
        throw new Exception('Format respons OpenAI tidak valid');
    }

    echo json_encode([
        'explanation' => nl2br($response->choices[0]->message->content)
    ]);

} catch(ErrorException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error OpenAI: ' . $e->getMessage()
    ]);
} catch(Exception $e) {
    http_response_code(400);
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}