<?php
require_once __DIR__ . "/../config.php"; // Koneksi ke database

$id = $_GET['id'];
$query = "DELETE FROM kategori_simulasi WHERE id = $id";
mysqli_query($conn, $query);

header("Location: dashboard_admin.php");
exit();
?>
