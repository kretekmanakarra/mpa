<?php
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = (int)$_SESSION['user_id'];
$action = $_GET['action'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$paket = $_GET['paket'] ?? 1;

// --- Table Mapping ---
$table_map = [
    'bahasa_inggris' => ['main' => 'bahasa_inggris', 'hasil' => 'hasil_bahasa_inggris'],
    'kecerdasan' => ['main' => 'kecerdasan', 'hasil' => 'hasil_kecerdasan'],
    'matematika' => ['main' => 'matematika_paket' . $paket, 'hasil' => 'hasil_matematika_paket' . $paket],
    'pengetahuan_umum' => ['main' => 'pengetahuan_umum_paket' . $paket, 'hasil' => 'hasil_pengetahuan_umum_paket' . $paket],
    'wawasan_kebangsaan' => ['main' => 'wawasan_kebangsaan_paket' . $paket, 'hasil' => 'hasil_wawasan_kebangsaan_paket' . $paket],
    'kepribadian' => ['main' => 'kepribadian_paket' . $paket, 'hasil' => 'hasil_kepribadian_paket' . $paket],
];

if (!isset($table_map[$kategori])) {
    http_response_code(400);
    echo json_encode(['error' => 'Kategori tidak valid']);
    exit;
}

$main_table = $table_map[$kategori]['main'];
$hasil_table = $table_map[$kategori]['hasil'];

// --- Action Handling ---

switch ($action) {
    case 'start':
        $stmt = $conn->prepare("SELECT id, soal, jawaban_a, jawaban_b, jawaban_c, jawaban_d, jawaban_e FROM `$main_table` ORDER BY id ASC");
        $stmt->execute();
        $result = $stmt->get_result();
        $questions = [];
        while ($row = $result->fetch_assoc()) {
            $options = array_filter([$row['jawaban_a'], $row['jawaban_b'], $row['jawaban_c'], $row['jawaban_d'], $row['jawaban_e']], fn($val) => $val !== null);
            $questions[] = [
                'id' => $row['id'],
                'question' => $row['soal'],
                'options' => $options
            ];
        }
        $total_soal = count($questions);
        $time_limit = $total_soal * 60; // 60 seconds per question, adjust as needed
        echo json_encode(['questions' => $questions, 'total_questions' => $total_soal, 'time_limit' => $time_limit]);
        break;

    case 'submit':
        $data = json_decode(file_get_contents('php://input'), true);
        $answers = $data['answers'];
        $now = date("Y-m-d H:i:s");

        // Get correct answers from DB
        $resK = $conn->query("SELECT id, jawaban FROM `$main_table`");
        $kunciMap = [];
        while ($rk = $resK->fetch_assoc()) {
            $kunciMap[$rk['id']] = strtoupper(trim($rk['jawaban']));
        }

        $stmt = $conn->prepare("INSERT INTO `$hasil_table` (id_user, id_soal, jawaban_benar, jawaban_salah, jawaban_user, waktu_selesai) VALUES (?, ?, ?, ?, ?, ?)");

        foreach ($answers as $ans) {
            $id_soal = (int)$ans['id'];
            $jawaban_user = $ans['answer'];
            $kunci = $kunciMap[$id_soal] ?? '';
            $isBenar = (strtoupper(trim($jawaban_user)) === $kunci) ? 1 : 0;
            $isSalah = $isBenar ? 0 : 1;
            $stmt->bind_param("iiiiss", $user_id, $id_soal, $isBenar, $isSalah, $jawaban_user, $now);
            $stmt->execute();
        }
        echo json_encode(['status' => 'success', 'message' => 'Hasil berhasil disimpan']);
        break;

    case 'result':
    case 'review':
        $waktu_query = $conn->prepare("SELECT MAX(waktu_selesai) as terbaru FROM `$hasil_table` WHERE id_user = ?");
        $waktu_query->bind_param("i", $user_id);
        $waktu_query->execute();
        $terbaru = $waktu_query->get_result()->fetch_assoc()['terbaru'];

        if (!$terbaru) {
            echo json_encode(['error' => 'Hasil tidak ditemukan']); exit;
        }

        $sql = "SELECT s.id, s.soal, s.jawaban_a, s.jawaban_b, s.jawaban_c, s.jawaban_d, s.jawaban_e, s.jawaban as kunci_jawaban, h.jawaban_user
                FROM `$main_table` s
                JOIN `$hasil_table` h ON s.id = h.id_soal
                WHERE h.id_user = ? AND h.waktu_selesai = ?
                ORDER BY s.id ASC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $user_id, $terbaru);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $total_soal = count($result);
        $total_benar = 0;
        foreach ($result as $row) {
            if (strtoupper(trim($row['jawaban_user'])) === strtoupper(trim($row['kunci_jawaban']))) {
                $total_benar++;
            }
        }
        
        $response_data = [
            'completed_on' => date('d M Y, H:i', strtotime($terbaru)),
            'total_questions' => $total_soal,
            'correct' => $total_benar,
            'incorrect' => $total_soal - $total_benar,
            'score' => $total_benar * 2,
            'accuracy' => $total_soal > 0 ? ($total_benar / $total_soal) * 100 : 0,
        ];

        if ($action === 'review') {
            $response_data['review_data'] = $result;
        }

        echo json_encode($response_data);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Aksi tidak valid']);
        break;
}

$conn->close();
?>