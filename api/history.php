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
$username = $_SESSION['username'];

$response = [
    'user_info' => [],
    'history_data' => []
];

// 1. Fetch User Info and Notifications
$stmt_user = $conn->prepare("SELECT package, expiry_date FROM users WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$userData = $stmt_user->get_result()->fetch_assoc();

$stmt_notif = $conn->prepare("SELECT COUNT(*) as total FROM notifikasi WHERE (id_user = ? OR id_user IS NULL) AND is_read = 0");
$stmt_notif->bind_param("i", $user_id);
$stmt_notif->execute();
$notifCount = (int)$stmt_notif->get_result()->fetch_assoc()['total'];

$response['user_info'] = [
    'package' => $userData['package'] ?? 'Premium',
    'expiry_date' => $userData['expiry_date'] ? date('d M Y', strtotime($userData['expiry_date'])) : 'Selamanya',
    'notification_count' => $notifCount,
    'initial' => strtoupper(substr($username, 0, 1))
];

// 2. Fetch History Data based on type
$type = $_GET['type'] ?? 'tryout';

if ($type === 'tryout') {
    $tabel_kategori = [
        "hasil_pengetahuan_umum",
        "hasil_pengetahuan_umum_paket2",
        "hasil_pengetahuan_umum_paket3",
        "hasil_wawasan_kebangsaan_paket4",
        "hasil_matematika",
        "hasil_kecerdasan",
        "hasil_bahasa_inggris"
    ];

    $data_to = [];
    // Get data from the last 30 days for a more useful history
    $limitWaktu = date('Y-m-d H:i:s', strtotime('-30 days'));

    foreach ($tabel_kategori as $table) {
        if ($conn->query("SHOW TABLES LIKE '$table'")->num_rows > 0) {
            $stmt = $conn->prepare("SELECT SUM(jawaban_benar) AS benar, MAX(waktu_selesai) AS waktu 
                                     FROM `$table` WHERE id_user = ? AND waktu_selesai >= ?
                                     GROUP BY waktu_selesai ORDER BY waktu_selesai DESC");
            $stmt->bind_param("is", $user_id, $limitWaktu);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $benar = (int)$row['benar'];
                $skor = $benar * 2;
                $data_to[] = [
                    'kategori' => ucwords(str_replace('_', ' ', str_replace('hasil_', '', $table))),
                    'waktu' => $row['waktu'],
                    'skor' => $skor,
                    'lulus' => $skor >= 60
                ];
            }
            $stmt->close();
        }
    }
    // Sort by date descending
    usort($data_to, fn($a, $b) => strtotime($b['waktu']) - strtotime($a['waktu']));
    $response['history_data'] = $data_to;

} elseif ($type === 'kecermatan') {
    $stmt_kcr = $conn->prepare("SELECT * FROM uji_kecermatan WHERE nama_peserta = ? ORDER BY id DESC");
    $stmt_kcr->bind_param("s", $_SESSION['nama_user']); // Assuming nama_user is in session
    $stmt_kcr->execute();
    $result = $stmt_kcr->get_result();
    $response['history_data'] = $result->fetch_all(MYSQLI_ASSOC);
    $stmt_kcr->close();
}

$conn->close();
echo json_encode($response);
?>