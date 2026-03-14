<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = $_SESSION['user_id'];
$response = [];

// 1. Get User Data and Permissions
$query_user = "SELECT package FROM users WHERE id = ?";
$stmt_user = $conn->prepare($query_user);
$stmt_user->bind_param("s", $user_id);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$userData = $res_user->fetch_assoc();
$user_package = $userData['package'] ?? 'Gratis';

$is_full_access = ($user_package === 'Full Access');
$response['user'] = [
    'package' => $user_package,
    'has_akademik' => ($user_package === 'Akademik' || $is_full_access),
    'has_psikologi' => ($user_package === 'Psikologi' || $is_full_access),
    'has_lainnya' => $is_full_access
];

// 2. Get Control Card Status
$sql_kontrol = "SELECT nama_card, status FROM kontrol_card";
$res_kontrol = $conn->query($sql_kontrol);
$db_cards = [];
if ($res_kontrol) {
    while ($row = $res_kontrol->fetch_assoc()) {
        $db_cards[$row['nama_card']] = $row['status'];
    }
}
$response['cards'] = $db_cards;

// 3. Get Dynamic Menu Names
$sql_menu = "SELECT kode_menu, nama_menu FROM kategori_menu";
$res_menu = $conn->query($sql_menu);
$nama_tampil = [];
if ($res_menu) {
    while ($row = $res_menu->fetch_assoc()) {
        $nama_tampil[$row['kode_menu']] = $row['nama_menu'];
    }
}
$response['menu_names'] = $nama_tampil;

// Helper function to check access
function checkAccess($conn, $user_id, $kategori, $paket_id) {
    $stmt = $conn->prepare("SELECT id FROM user_access WHERE user_id = ? AND halaman_kategori = ? AND paket_id = ?");
    $stmt->bind_param("isi", $user_id, $kategori, $paket_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $is_active = ($result->num_rows > 0);
    $stmt->close();
    return $is_active;
}

// 4. Get Akademik Data
$akademik_raw = [
    'PENGETAHUAN UMUM' => ['db_key' => 'pengetahuan_umum'],
    'WAWASAN KEBANGSAAN' => ['db_key' => 'wawasan_kebangsaan'],
    'NUMERIK' => ['db_key' => 'matematika'],
    'BAHASA INGGRIS' => ['db_key' => 'bahasa_inggris']
];

$akademik_data = [];
foreach ($akademik_raw as $key => $kat) {
    $packages = [];
    for ($id = 1; $id <= 5; $id++) {
        $packages[] = [
            'id' => $id,
            'has_access' => checkAccess($conn, $user_id, $kat['db_key'], $id)
        ];
    }
    $akademik_data[$kat['db_key']] = $packages;
}
$response['akademik'] = $akademik_data;

// 5. Get Psikologi Data
$uid_esc = $conn->real_escape_string($user_id);
$pkgs_kecerdasan_q = $conn->query("SELECT p.id, p.nama_paket, p.deskripsi, p.link, (a.id IS NOT NULL) as has_access FROM kecerdasan_bintara p LEFT JOIN user_access a ON p.id = a.paket_id AND a.user_id = '$uid_esc' AND a.halaman_kategori = 'kecerdasan' ORDER BY p.id ASC");
$pkgs_kecerdasan = $pkgs_kecerdasan_q->fetch_all(MYSQLI_ASSOC);

$pkgs_kepribadian_q = $conn->query("SELECT p.id, p.nama_paket, p.deskripsi, p.link, (a.id IS NOT NULL) as has_access FROM kepribadian_bintara p LEFT JOIN user_access a ON p.id = a.paket_id AND a.user_id = '$uid_esc' AND a.halaman_kategori = 'kepribadian' ORDER BY p.id ASC");
$pkgs_kepribadian = $pkgs_kepribadian_q->fetch_all(MYSQLI_ASSOC);

$response['psikologi'] = [
    'kecerdasan' => $pkgs_kecerdasan,
    'kepribadian' => $pkgs_kepribadian
];

$conn->close();
echo json_encode($response);
?>