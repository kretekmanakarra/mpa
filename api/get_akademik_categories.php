<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$db_cards = [];
$sql = "SELECT nama_card, status FROM kontrol_card";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $db_cards[$row['nama_card']] = $row['status'];
    }
}

$categories = [
    'pu' => [
        'title' => 'Pengetahuan Umum',
        'desc' => 'Wawasan seputar isu terkini dan sejarah umum.',
        'icon' => '🧠',
        'color' => 'bg-blue-50 text-blue-600',
        'link' => 'latihan.php?kategori=pengetahuan_umum&paket=1'
    ],
    'wk' => [
        'title' => 'Wawasan Kebangsaan',
        'desc' => 'Pancasila, UUD 1945, dan NKRI.',
        'icon' => '🇮🇩',
        'color' => 'bg-emerald-50 text-emerald-600',
        'link' => 'latihan.php?kategori=wawasan_kebangsaan&paket=1'
    ],
    'mtk' => [
        'title' => 'Matematika',
        'desc' => 'Logika numerik dan berhitung cepat.',
        'icon' => '➗',
        'color' => 'bg-rose-50 text-rose-600',
        'link' => 'latihan.php?kategori=matematika&paket=1'
    ],
    'bi' => [
        'title' => 'Bahasa Inggris',
        'desc' => 'Grammar, vocabulary, dan reading.',
        'icon' => '🇬🇧',
        'color' => 'bg-amber-50 text-amber-600',
        'link' => 'latihan.php?kategori=bahasa_inggris&paket=1'
    ],
    'bhasa_indonesia' => [
        'title' => 'Bahasa Indonesia',
        'desc' => 'Ejaan, struktur kalimat, dan paragraf.',
        'icon' => '📘',
        'color' => 'bg-indigo-50 text-indigo-600',
        'link' => '#' // This category is not yet handled by latihan.php
    ],
    'bakomsus' => [
        'title' => 'Bakomsus TI',
        'desc' => 'Kompetensi teknis Teknologi Informasi.',
        'icon' => '💻',
        'color' => 'bg-slate-100 text-slate-600',
        'link' => '#'
    ],
];

$output_categories = [];
foreach ($categories as $key => $cat) {
    $status = isset($db_cards[$key]) ? $db_cards[$key] : 'aktif';
    if ($status !== 'nonaktif') {
        $output_categories[] = $cat;
    }
}

echo json_encode($output_categories);
?>