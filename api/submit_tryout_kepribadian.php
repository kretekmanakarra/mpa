<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['answers']) || !is_array($data['answers'])) {
        echo json_encode(['status' => 'error', 'message' => 'Data jawaban tidak valid']);
        exit;
    }

    $answers = array_filter($data['answers'], fn($value) => is_numeric($value));

    if (empty($answers)) {
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada jawaban yang dikirim']);
        exit;
    }

    // Koneksi ke database
    $conn = new mysqli('localhost', 'root', '', 'cat_simulation');
    if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal']);
        exit;
    }

    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'User tidak login']);
        exit;
    }
    $userId = intval($_SESSION['user_id']);

    // Persiapkan query untuk menyimpan jawaban ke dalam tabel hasil_kepribadian
    $stmt = $conn->prepare("INSERT INTO tryout_kepribadian (id_user, id_soal, bobot_nilai) VALUES (?, ?, ?) 
        ON DUPLICATE KEY UPDATE bobot_nilai = VALUES(bobot_nilai)");

    foreach ($answers as $nomor => $jawaban) {
        // Karena array JavaScript mulai dari 0, tambahkan 1 untuk id_soal yang benar
        $nomor = intval($nomor) + 1;
        $jawaban = intval($jawaban);

        // Validasi jawaban (pastikan nilainya antara 1 sampai 5)
        if ($jawaban < 1 || $jawaban > 5) {
            echo json_encode(['status' => 'error', 'message' => 'Jawaban tidak valid']);
            exit;
        }

        // Ambil bobot nilai berdasarkan jawaban
        $bobotNilai = getBobotNilai($jawaban);

        // Simpan ke database
        $stmt->bind_param("iii", $userId, $nomor, $bobotNilai);
        $stmt->execute();
    }
    $stmt->close();

    // Hitung total skor berdasarkan bobot nilai
    $totalBobot = 0;
    foreach ($answers as $jawaban) {
        $totalBobot += getBobotNilai(intval($jawaban));
    }
    $totalSkor = count($answers) > 0 ? $totalBobot / count($answers) : 0;

    echo json_encode([
        'status' => 'success',
        'message' => 'Jawaban berhasil disimpan',
        'redirect' => 'tryout_angka_hilang/hilang.php' // Redirect ke halaman hasil keseluruhan
    ]);
    exit;
}

/**
 * Fungsi untuk mendapatkan bobot nilai berdasarkan jawaban.
 */
function getBobotNilai($jawaban) {
    $bobot = [
        1 => 5, // Jawaban 1 bobotnya 5
        2 => 4, // Jawaban 2 bobotnya 4
        3 => 3, // Jawaban 3 bobotnya 3
        4 => 2, // Jawaban 4 bobotnya 2
        5 => 1  // Jawaban 5 bobotnya 1
    ];
    return $bobot[$jawaban] ?? 0;
}
?>