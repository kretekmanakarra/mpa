<?php
header('Content-Type: application/json');

// Error handling
try {
    // Get the POST data
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        throw new Exception('Invalid JSON data received');
    }

    $question = $data['question'] ?? '';
    $options = $data['options'] ?? [];

    if (empty($question)) {
        throw new Exception('Question is required');
    }

    // Your OpenAI API key
    $api_key = 'sk-your-api-key-here';

    // Prepare the prompt with better formatting
    $prompt = "Jelaskan soal berikut dengan bahasa yang sederhana dan berikan langkah penyelesaian:\n\n";
    $prompt .= "Soal: " . $question . "\n\n";
    if (!empty($options)) {
        $prompt .= "Pilihan Jawaban:\n" . implode("\n", $options);
    }

    // Configure API request
    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Anda adalah guru yang membantu menjelaskan soal dengan cara yang mudah dipahami. Berikan penjelasan yang ringkas namun jelas.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.7,
            'max_tokens' => 500
        ])
    ]);

    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        throw new Exception('API request failed: ' . curl_error($ch));
    }
    
    curl_close($ch);

    $result = json_decode($response, true);
    if (!$result || !isset($result['choices'][0]['message']['content'])) {
        throw new Exception('Invalid API response');
    }

    echo json_encode([
        'status' => 'success',
        'explanation' => $result['choices'][0]['message']['content']
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'explanation' => 'Maaf, tidak dapat memberikan penjelasan saat ini.'
    ]);
}