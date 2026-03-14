<?php
ini_set('display_errors', 0);
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = (int)$_SESSION['user_id'];

$tabel_kategori = [
    "pengetahuan_umum" => "Pengetahuan Umum",
    "wawasan_kebangsaan" => "Wawasan Kebangsaan",
    "matematika" => "Analitikal & Aritmetika",
    "bahasa_inggris" => "Bahasa Inggris",
    "analitik" => "Kemampuan Analitik"
];

$akademik_history = [];

foreach ($tabel_kategori as $table_suffix => $label) {
    $table_name = "hasil_" . $table_suffix;
    
    if ($conn->query("SHOW TABLES LIKE '$table_name'")->num_rows > 0) {
        $stmt = $conn->prepare(
            "SELECT *, SUM(jawaban_benar) as benar, SUM(jawaban_salah) as salah, COUNT(id_soal) as total_soal 
             FROM `$table_name` 
             WHERE id_user = ? 
             GROUP BY waktu_selesai 
             ORDER BY waktu_selesai DESC LIMIT 15"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $row['kategori_label'] = $label;
            $akademik_history[] = $row;
        }
        $stmt->close();
    }
}

// Sort all collected history items by date descending
usort($akademik_history, fn($a, $b) => strtotime($b['waktu_selesai']) - strtotime($a['waktu_selesai']));

$conn->close();
echo json_encode(['history' => $akademik_history]);
?>