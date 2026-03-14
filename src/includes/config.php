<?php
// Ensure the mysqli extension is available. Without it, the app cannot connect to MySQL.
if (!class_exists('mysqli')) {
    http_response_code(500);
    echo "<h1>PHP extension missing: mysqli</h1>\n";
    echo "<p>This PHP build does not include the <code>mysqli</code> extension, so the application cannot connect to MySQL.</p>\n";
    echo "<p>To fix this, run PHP with a build that includes <code>mysqli</code> (e.g., install <code>php-mysql</code> / <code>php-mysqli</code>) or enable the extension in your PHP configuration.</p>\n";
    echo "<p>If you are using a development container, switch to a PHP binary that has MySQL support enabled.</p>\n";
    exit;
}

$host = "localhost";
$user = "mpan1697_cat_simulation";       // Username database Anda
$pass = "Mamuju01@";           // Password database Anda
$db   = "mpan1697_cat_simulation";    // Ganti dengan nama database Anda

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}


// ========================================================
// FITUR BYPASS UNTUK DEVELOPER (PENGEMBANG)
// ========================================================

// 1. Jika Anda mengakses web dengan URL rahasia: mpacat.my.id/?dev=bukapintu
if (isset($_GET['dev']) && $_GET['dev'] === 'bukapintu') {
    // Simpan "Tiket Rahasia" di browser Anda selama 7 hari
    setcookie("tiket_developer", "aktif", time() + (86400 * 7), "/"); 
    // Arahkan kembali ke halaman login/dashboard setelah tiket dibuat
    header("Location: login_user.php");
    exit();
}

// 2. Jika Anda ingin mematikan tiket rahasia: mpacat.my.id/?dev=tutup
if (isset($_GET['dev']) && $_GET['dev'] === 'tutup') {
    setcookie("tiket_developer", "", time() - 3600, "/"); // Hapus tiket
    header("Location: maintenance.php");
    exit();
}

// ========================================================
// LOGIKA GLOBAL MAINTENANCE
// ========================================================
$res_maint = mysqli_query($conn, "SELECT meta_value FROM site_settings WHERE meta_key = 'maint_global'");
if ($res_maint && mysqli_num_rows($res_maint) > 0) {
    $row_maint = mysqli_fetch_assoc($res_maint);
    
    // Jika Maintenance sedang AKTIF di Database
    if ($row_maint['meta_value'] == '1') {
        
        // Cek apakah pengunjung ini adalah Developer yang punya tiket rahasia?
        $is_developer = (isset($_COOKIE['tiket_developer']) && $_COOKIE['tiket_developer'] === 'aktif');
        
        // Jika BUKAN developer, lemparkan ke halaman Maintenance
        if (!$is_developer) {
            $current_page = basename($_SERVER['PHP_SELF']);
            if ($current_page !== 'maintenance.php' && $current_page !== 'admin_maintenance.php') {
                header("Location: maintenance.php?module=Seluruh Sistem Website");
                exit();
            }
        }
        // Jika DIA DEVELOPER, abaikan logika ini dan biarkan masuk seperti biasa.
    }
}
