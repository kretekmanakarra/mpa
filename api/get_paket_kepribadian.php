<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = $_SESSION['user_id'];
$view = isset($_GET['view']) ? $_GET['view'] : null;
$packages = [];

if ($view == 'bintara' && $user_id) {
    $uid = $conn->real_escape_string($user_id);
    $query_pkg = "SELECT a.paket_id, p.nama_paket, p.deskripsi, p.link 
                  FROM user_access a 
                  LEFT JOIN kepribadian_bintara p ON a.paket_id = p.id 
                  WHERE a.user_id = '$uid' 
                  AND a.halaman_kategori = 'kepribadian'";
    
    $result_pkg = $conn->query($query_pkg);
    if ($result_pkg) {
        while ($row = $result_pkg->fetch_assoc()) {
            $packages[] = $row;
        }
    }
}

echo json_encode($packages);
?>