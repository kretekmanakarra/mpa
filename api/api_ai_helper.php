<?php
// api_ai_helper.php - VERSI LENGKAP & OPTIMAL (OPENROUTER)
header('Content-Type: application/json');
session_start();

// 1. KONEKSI DATABASE
$conn = mysqli_connect("localhost", "mpan1697_cat_simulation", "Mamuju01@", "mpan1697_cat_simulation");
if (!$conn) {
    echo json_encode(['clue' => 'Sistem: Gagal terhubung ke database.']);
    exit;
}

// 2. IDENTIFIKASI SISWA
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['clue' => 'Sesi habis. Silakan login kembali ke dashboard.']);
    exit;
}

$username = $_SESSION['username'] ?? 'Casis';
$namaPanggilan = explode(' ', trim($username))[0];
$greet = "Halo $namaPanggilan, Siswa Manakarra Police Academy! 👮‍♂️";

// 3. AMBIL DATA DARI FRONTEND
$input = json_decode(file_get_contents('php://input'), true);
$question = trim($input['question'] ?? '');
$subject = $input['subject'] ?? 'umum';
$imagePath = $input['image_path'] ?? '';

if (empty($question) && empty($imagePath)) {
    echo json_encode(['clue' => 'Soal tidak ditemukan atau kosong.']);
    exit;
}

// 4. SQL CACHING (Menggunakan Prepared Statement untuk keamanan)
$q_hash = hash('sha256', $question . $imagePath . $subject);
$stmt = $conn->prepare("SELECT ai_response FROM ai_cache WHERE question_hash = ? LIMIT 1");
if ($stmt) {
    $stmt->bind_param("s", $q_hash);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $cache = $result->fetch_assoc();
        echo json_encode(['clue' => nl2br($cache['ai_response'])]);
        $stmt->close();
        exit;
    }
    $stmt->close();
}

// 5. API KEY OPENROUTER
$apiKeys = [
    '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', // Key Utama
    '' // Isi dengan Key Cadangan jika ada
];
$apiKeys = array_filter($apiKeys);
shuffle($apiKeys);

// 6. PILIH MODEL BERDASARKAN SUBJECT
function getModelBySubject($subject) {
    $models = [
        // === MATEMATIKA & LOGIKA: Gunakan SONNET (ID Model Diperbarui) ===
        'matematika'           => 'anthropic/claude-3.5-sonnet',
        'psikologi_kecerdasan' => 'anthropic/claude-3.5-sonnet',
        
        // === SUBJECT LAIN: Gunakan model GRATIS ===
        'bahasa_inggris'       => 'google/gemini-2.0-flash-exp:free',
        'wawasan_kebangsaan'   => 'google/gemini-2.0-flash-exp:free',
        'pengetahuan_umum'     => 'google/gemini-2.0-flash-exp:free',
        'psikologi_kepribadian'=> 'google/gemini-2.0-flash-exp:free',
        
        // === DEFAULT ===
        'default'              => 'google/gemini-2.0-flash-exp:free'
    ];
    
    return $models[$subject] ?? $models['default'];
}

$selectedModel = getModelBySubject($subject);

// 7. INSTRUKSI GURU KELAS
$instruction = "Sapaan WAJIB: '$greet'. DILARANG menggunakan kata 'Taruna' atau 'Taruni'. \n\n";
$instruction .= "PERAN ANDA: Anda adalah Asisten AI di Manakarra Police Academy. Gaya bahasa Anda mendidik dan tegas tetapi elegan. \n";
$instruction .= "ATURAN MUTLAK 1: DILARANG memberikan hasil akhir perhitungan atau bocoran jawaban ganda (A/B/C/D). \n";
$instruction .= "ATURAN MUTLAK 2: Jika ada perhitungan, ganti hasil akhirnya dengan titik-titik (...) dan minta siswa menghitungnya sendiri. \n\n";

switch ($subject) {
    case 'matematika':
    case 'psikologi_kecerdasan':
        $instruction .= "WAJIB gunakan format ini:\n";
        $instruction .= "📐 RUMUS: (Sebutkan rumus atau konsep dasar yang dipakai)\n";
        $instruction .= "📝 CARA KERJA: (Uraikan langkah memasukkan angka ke dalam rumus. Di langkah terakhir, biarkan perhitungannya menggantung agar siswa menghitung sendiri).\n";
        $instruction .= "💡 TIPS: (Berikan tips singkat untuk menghindari kesalahan umum).\n";
        $instruction .= "Jika soal berupa gambar pola, ganti bagian RUMUS dengan POLA GAMBAR.";
        break;
    case 'bahasa_inggris':
        $instruction .= "Berikan arti dari kosakata yang sulit dan jelaskan aturan Grammar (Tenses/Struktur) yang digunakan pada kalimat tersebut.";
        break;
    case 'wawasan_kebangsaan':
        $instruction .= "Berikan penjelasan tentang sejarah, UUD 1945, atau nilai Pancasila yang mendasari soal ini. Jangan membocorkan pilihan jawaban benarnya.";
        break;
    case 'pengetahuan_umum':
        $instruction .= "Berikan fakta ilmiah, geografis, atau definisi logis yang relevan dengan soal. Jawab SECARA LOGIS sesuai konteks sains/umum.";
        break;
    case 'psikologi_kepribadian':
        $instruction .= "Berikan kriteria sikap ideal yang dicari Polri pada kasus ini.";
        break;
    default:
        $instruction .= "Berikan petunjuk dan cara kerja untuk memecahkan soal ini.";
}

// 8. SIAPKAN PAYLOAD OPENROUTER
$messages = [
    [
        "role" => "system",
        "content" => $instruction
    ]
];

// Multimodal (dengan gambar)
if (!empty($imagePath) && file_exists($imagePath)) {
    $imageBase64 = base64_encode(file_get_contents($imagePath));
    $mimeType = mime_content_type($imagePath);
    
    $messages[] = [
        "role" => "user",
        "content" => [
            [
                "type" => "text",
                "text" => "Soal: " . $question
            ],
            [
                "type" => "image_url",
                "image_url" => [
                    "url" => "data:{$mimeType};base64,{$imageBase64}"
                ]
            ]
        ]
    ];
} else {
    // Tanpa gambar
    $messages[] = [
        "role" => "user",
        "content" => "Soal: " . $question
    ];
}

$payload = [
    "model" => $selectedModel,
    "messages" => $messages,
    "max_tokens" => 1024,
    "temperature" => 0.5 
];

$success = false;
$ai_text = "";
$errorMessage = "Gagal memuat bantuan dari server. Cek koneksi Anda.";

// 9. EKSEKUSI API OPENROUTER
foreach ($apiKeys as $key) {
    $apiUrl = 'https://openrouter.ai/api/v1/chat/completions';

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $key,
        'HTTP-Referer: https://manakarra-academy.com', // Opsional: Ganti dengan domain Anda nanti
        'X-Title: Manakarra Police Academy AI Tutor'
    ]);
    
    // PENTING: Fix untuk masalah SSL di server lokal / Windows 7
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0); 
    curl_setopt($ch, CURLOPT_TIMEOUT, 60); // Waktu diperpanjang untuk Sonnet

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    
    curl_close($ch);

    // Cek apakah response berhasil (HTTP 200 OK)
    if ($response !== false && $httpCode == 200) {
        $responseData = json_decode($response, true);
        if (isset($responseData['choices'][0]['message']['content'])) {
            $ai_text = $responseData['choices'][0]['message']['content'];
            $success = true;
            break; // Berhasil, keluar dari loop foreach
        }
    } else {
        // Tangkap detail error spesifik jika gagal (berguna saat debugging)
        $errorMessage = "Sistem gagal memproses. HTTP Code: $httpCode. Error cURL: $curlError";
    }
}

// 10. OUTPUT HASIL & SIMPAN KE CACHE
if ($success && !empty($ai_text)) {
    // Simpan ke database cache
    $stmt_insert = $conn->prepare("INSERT INTO ai_cache (question_hash, ai_response) VALUES (?, ?)");
    if ($stmt_insert) {
        $stmt_insert->bind_param("ss", $q_hash, $ai_text);
        $stmt_insert->execute();
        $stmt_insert->close();
    }
    
    echo json_encode(['clue' => nl2br($ai_text)]);
} else {
    // Jika semua key gagal atau API down
    echo json_encode(['clue' => $errorMessage]);
}
?>