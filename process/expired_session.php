<?php
session_start();
require_once __DIR__ . "/../config.php";

// Mengambil pengaturan WA dari database agar tombol perpanjangan dinamis
$res_settings = mysqli_query($conn, "SELECT * FROM site_settings");
$d = []; 
while($row = mysqli_fetch_assoc($res_settings)) { 
    $d[$row['meta_key']] = $row['meta_value']; 
}

$wa_admin = $d['wa_number'] ?? '6285159486669';
$site_title = $d['site_title'] ?? 'MPA Academy';

// Membersihkan sesi jika diperlukan
$username = $_SESSION['username'] ?? 'User';
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Aktif Habis | <?= $site_title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="max-w-lg w-full text-center">
        <div class="relative mb-8">
            <div class="w-32 h-32 bg-red-100 rounded-full flex items-center justify-center mx-auto animate-pulse">
                <i class="fas fa-hourglass-end text-5xl text-red-500"></i>
            </div>
            <div class="absolute top-0 right-1/3 w-8 h-8 bg-amber-400 rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                <i class="fas fa-exclamation text-white text-xs"></i>
            </div>
        </div>

        <div class="glass-card border border-white shadow-2xl rounded-[3rem] p-10">
            <h1 class="text-3xl font-extrabold text-slate-900 mb-4 italic">Masa Aktif Habis!</h1>
            <p class="text-slate-500 mb-8 leading-relaxed">
                Halo <span class="font-bold text-slate-800"><?= htmlspecialchars($username) ?></span>, akun Anda telah dinonaktifkan secara otomatis karena masa investasi belajar Anda telah melewati batas waktu.
            </p>

            <div class="bg-red-50 border border-red-100 rounded-2xl p-5 mb-8 text-left">
                <div class="flex gap-4">
                    <i class="fas fa-info-circle text-red-500 mt-1"></i>
                    <div>
                        <p class="text-xs font-bold text-red-700 uppercase tracking-wider mb-1">Status Akun</p>
                        <p class="text-sm text-red-600">Expired / Non-Aktif</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <a href="https://wa.me/<?= $wa_admin ?>?text=Halo%20Admin%2C%20akun%20saya%20(<?= urlencode($username) ?>)%20sudah%20expired.%20Saya%20ingin%20perpanjang%20paket%20belajar." 
                   class="block w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all transform hover:-translate-y-1">
                    Perpanjang Sekarang
                </a>
                <a href="index.php" class="block w-full py-4 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition-all text-sm">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        <p class="mt-8 text-slate-400 text-xs">
            © 2026 <?= $site_title ?>. Semua progress belajar Anda tetap tersimpan.
        </p>
    </div>

</body>
</html>