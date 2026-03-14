<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = $_SESSION['user_id'];
$selected_category = isset($_GET['view']) ? $_GET['view'] : null;
$packages = [];

if ($selected_category == 'bintara' && $user_id) {
    $uid = $conn->real_escape_string($user_id);
    $query_pkg = "SELECT p.* FROM kecerdasan_bintara p 
                  INNER JOIN user_access a ON p.id = a.paket_id 
                  WHERE a.user_id = '$uid' 
                  AND a.halaman_kategori = 'kecerdasan'";
    
    $result_pkg = $conn->query($query_pkg);
    if ($result_pkg) {
        while ($row = $result_pkg->fetch_assoc()) {
            $packages[] = $row;
        }
    }
}

echo json_encode($packages);
?>