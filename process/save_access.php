<?php
$koneksi = new mysqli('localhost', 'mpan1697_cat_simulation', 'Mamuju01@', 'mpan1697_cat_simulation');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $akses = isset($_POST['akses']) ? $_POST['akses'] : [];

    // 1. Hapus semua akses lama user ini
    $koneksi->query("DELETE FROM user_access WHERE user_id = '$user_id'");

    // 2. Insert akses baru
    if (!empty($akses)) {
        foreach ($akses as $kategori => $paket_list) {
            foreach ($paket_list as $paket_id) {
                $kategori = $koneksi->real_escape_string($kategori);
                $paket_id = $koneksi->real_escape_string($paket_id);
                
                $koneksi->query("INSERT INTO user_access (user_id, halaman_kategori, paket_id) 
                                 VALUES ('$user_id', '$kategori', '$paket_id')");
            }
        }
    }

    header("Location: admin_manage_access.php?user_id=$user_id&status=saved");
}
?>