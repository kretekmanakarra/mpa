<?php  
session_start();  

// --- LOGIKA AUTO-LOGOUT 4 JAM ---
$timeout_duration = 14400; 
if (isset($_SESSION['login_time'])) {
    if ((time() - $_SESSION['login_time']) >= $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: login_user.php?pesan=sesi_berakhir");
        exit();
    }
} else {
    $_SESSION['login_time'] = time();
}

if (!isset($_SESSION['username'])) {  
    header("Location: login_user.php");  
    exit();  
}

require_once __DIR__ . "/../config.php";

// DAFTAR POLDA LENGKAP
$polda_list = [
    "Polda Aceh", "Polda Sumatera Utara", "Polda Sumatera Barat", "Polda Riau", "Polda Kepulauan Riau",
    "Polda Jambi", "Polda Bengkulu", "Polda Sumatera Selatan", "Polda Kepulauan Bangka Belitung", "Polda Lampung",
    "Polda Metro Jaya", "Polda Jawa Barat", "Polda Banten", "Polda Jawa Tengah", "Polda DI Yogyakarta",
    "Polda Jawa Timur", "Polda Bali", "Polda Nusa Tenggara Barat", "Polda Nusa Tenggara Timur", "Polda Kalimantan Barat",
    "Polda Kalimantan Tengah", "Polda Kalimantan Selatan", "Polda Kalimantan Timur", "Polda Kalimantan Utara",
    "Polda Sulawesi Utara", "Polda Gorontalo", "Polda Sulawesi Tengah", "Polda Sulawesi Barat", "Polda Sulawesi Selatan",
    "Polda Sulawesi Tenggara", "Polda Maluku", "Polda Maluku Utara", "Polda Papua", "Polda Papua Barat"
];

$username_sess = $_SESSION['username'];
$nama_user     = $_SESSION['nama_user'] ?? $_SESSION['username'];

// ============================================================
// AMBIL DATA USER — gunakan prepared statement (aman dari SQLi)
// ============================================================
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username_sess);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$userData) {
    // Akun tidak ditemukan di DB — paksa logout
    session_unset(); session_destroy();
    header("Location: login_user.php?pesan=akun_tidak_ditemukan");
    exit();
}

$id_user = (int)$userData['id'];

// ============================================================
// UPDATE AKTIVITAS — gunakan id (lebih efisien & aman)
// ============================================================
$conn->query("UPDATE users SET last_activity = NOW(), current_activity = 'Di Dashboard' WHERE id = $id_user");

// ============================================================
// SINKRONISASI ELO SESSION dari DB
// Penting: agar tampilan pangkat di navbar selalu up-to-date
// setelah selesai duel/mode massal tanpa harus logout-login.
// ============================================================
$_SESSION['elo_rating'] = (int)($userData['elo_rating'] ?? 1000);

// ============================================================
// PROSES FORM UPDATE PROFIL
// ============================================================
$pesan_update = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_update_profil'])) {
    $new_username = trim($_POST['username'] ?? '');
    $new_email    = trim($_POST['email']    ?? '');
    $new_password = trim($_POST['password'] ?? '');
    $new_polda    = trim($_POST['polda']    ?? '');

    // Validasi dasar
    $errors = [];
    if (empty($new_username)) $errors[] = "Username tidak boleh kosong.";
    if (empty($new_email) || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";
    if (!in_array($new_polda, $polda_list)) $errors[] = "Pilihan Polda tidak valid.";

    // Cek username duplikat (kecuali milik sendiri)
    if (empty($errors) && $new_username !== $username_sess) {
        $chk = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1");
        $chk->bind_param("si", $new_username, $id_user);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) $errors[] = "Username sudah digunakan orang lain.";
        $chk->close();
    }

    if (empty($errors)) {
        if (!empty($new_password)) {
            // Hash password baru
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE users SET username=?, email=?, password=?, alamat=? WHERE id=?");
            $upd->bind_param("ssssi", $new_username, $new_email, $hashed, $new_polda, $id_user);
        } else {
            $upd = $conn->prepare("UPDATE users SET username=?, email=?, alamat=? WHERE id=?");
            $upd->bind_param("sssi", $new_username, $new_email, $new_polda, $id_user);
        }

        if ($upd->execute()) {
            // Perbarui session agar username di header langsung berubah
            $_SESSION['username']  = $new_username;
            $_SESSION['nama_user'] = $new_username;
            $username_sess = $new_username;

            // Reload data terbaru
            $stmt2 = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
            $stmt2->bind_param("i", $id_user);
            $stmt2->execute();
            $userData = $stmt2->get_result()->fetch_assoc();
            $stmt2->close();

            $pesan_update = 'sukses';
        } else {
            $pesan_update = 'gagal';
        }
        $upd->close();
    } else {
        $pesan_update = implode(' ', $errors);
    }
}

// ============================================================
// LOGIKA LEVEL & PANGKAT — data diambil dari DB (bukan session)
// ============================================================
$elo_rating = (int)($userData['elo_rating'] ?? 1000);

// Tabel pangkat: [min_elo, nama, badge_color, rank_image, max_elo_tier]
$rank_tiers = [
    ['min' => 0,    'max' => 1199, 'nama' => 'Sentinel',      'color' => 'bg-slate-600',  'img' => 'uploads/ranks/sentinel.png'],
    ['min' => 1200, 'max' => 1499, 'nama' => 'Striker',       'color' => 'bg-emerald-600','img' => 'uploads/ranks/striker.png'],
    ['min' => 1500, 'max' => 1799, 'nama' => 'Vanguard',      'color' => 'bg-blue-600',   'img' => 'uploads/ranks/vanguard.png'],
    ['min' => 1800, 'max' => 2099, 'nama' => 'Phantom',       'color' => 'bg-purple-600', 'img' => 'uploads/ranks/phantom.png'],
    ['min' => 2100, 'max' => 9999, 'nama' => 'Apex Commander','color' => 'bg-rose-600',   'img' => 'uploads/ranks/apex.png'],
];

$level_casis = 'Sentinel';
$badge_color = 'bg-slate-600';
$rank_image  = 'uploads/ranks/sentinel.png';
$elo_tier_min = 0;
$elo_tier_max = 1200;

foreach ($rank_tiers as $tier) {
    if ($elo_rating >= $tier['min'] && $elo_rating <= $tier['max']) {
        $level_casis  = $tier['nama'];
        $badge_color  = $tier['color'];
        $rank_image   = $tier['img'];
        $elo_tier_min = $tier['min'];
        $elo_tier_max = $tier['max'] === 9999 ? $tier['min'] + 500 : $tier['max'] + 1;
        break;
    }
}

// Progress bar ELO dalam tier saat ini (0–100%)
$elo_progress = ($elo_tier_max > $elo_tier_min)
    ? min(100, round((($elo_rating - $elo_tier_min) / ($elo_tier_max - $elo_tier_min)) * 100))
    : 100;

// ============================================================
// LOGIKA REFERRAL & SALDO — prepared statement
// ============================================================
$my_code = $userData['referral_code'] ?? 'N/A';

$stmt_ref = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE referred_by = ?");
$stmt_ref->bind_param("s", $my_code);
$stmt_ref->execute();
$count_ref = (int)$stmt_ref->get_result()->fetch_assoc()['total'];
$stmt_ref->close();

$target       = 10;
$progress     = $count_ref % $target;
$total_reward = floor($count_ref / $target) * 50000;

$stmt_wd = $conn->prepare("SELECT COALESCE(SUM(amount),0) AS total FROM withdrawals WHERE id_user = ? AND status = 'approved'");
$stmt_wd->bind_param("i", $id_user);
$stmt_wd->execute();
$sudah_cair = (float)$stmt_wd->get_result()->fetch_assoc()['total'];
$stmt_wd->close();

$saldo_tersedia = $total_reward - $sudah_cair;

$protocol     = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$base_url     = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
$referral_link= rtrim($base_url, '/') . '/register.php?ref=' . urlencode($my_code);

// ============================================================
// RIWAYAT PSIKOLOGI — prepared statement
// ============================================================
$stmt_psi_stat = $conn->prepare("SELECT COUNT(*) as total_tes, AVG(nilai_akhir) as rata_rata,
    SUM(CASE WHEN status = 'MEMENUHI SYARAT (MS)' THEN 1 ELSE 0 END) as total_ms
    FROM hasil_psikologi WHERE id_user = ?");
$stmt_psi_stat->bind_param("i", $id_user);
$stmt_psi_stat->execute();
$statsPsikologi = $stmt_psi_stat->get_result()->fetch_assoc();
$stmt_psi_stat->close();

$stmt_psi = $conn->prepare("SELECT h.*, p.nama_paket
    FROM hasil_psikologi h
    LEFT JOIN paket_soal p ON h.id_paket = p.id_paket
    WHERE h.id_user = ?
    ORDER BY h.tgl_pengerjaan DESC");
$stmt_psi->bind_param("i", $id_user);
$stmt_psi->execute();
$resultPsikologi = $stmt_psi->get_result();
$stmt_psi->close();

// ============================================================
// RIWAYAT KECERMATAN — prepared statement
// ============================================================
$stmt_kcr = $conn->prepare("SELECT * FROM uji_kecermatan WHERE nama_peserta = ? ORDER BY id DESC");
$stmt_kcr->bind_param("s", $nama_user);
$stmt_kcr->execute();
$resultKcr = $stmt_kcr->get_result();
$stmt_kcr->close();

// ============================================================
// RIWAYAT AKADEMIK — 7 tabel, prepared statement per tabel
// ============================================================
$tabel_kategori = [
    "hasil_pengetahuan_umum"          => "Pengetahuan Umum P1",
    "hasil_pengetahuan_umum_paket2"   => "Pengetahuan Umum P2",
    "hasil_pengetahuan_umum_paket3"   => "Pengetahuan Umum P3",
    "hasil_wawasan_kebangsaan_paket4" => "Wawasan Kebangsaan P4",
    "hasil_matematika"                => "Matematika Dasar",
    "hasil_kecerdasan"                => "Psikologi Kecerdasan",
    "hasil_bahasa_inggris"            => "Bahasa Inggris"
];

$data_to = [];
foreach ($tabel_kategori as $table => $label) {
    // Cek tabel ada dulu
    $tbl_check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (!$tbl_check || mysqli_num_rows($tbl_check) == 0) continue;

    $stmt_to = $conn->prepare("SELECT SUM(jawaban_benar) AS benar, SUM(jawaban_salah) AS salah,
                                      waktu_selesai AS waktu
                               FROM `$table`
                               WHERE id_user = ?
                               GROUP BY waktu_selesai
                               ORDER BY waktu_selesai DESC
                               LIMIT 10");
    $stmt_to->bind_param("i", $id_user);
    $stmt_to->execute();
    $res_to = $stmt_to->get_result();
    while ($row_to = $res_to->fetch_assoc()) {
        $benar = (int)$row_to['benar'];
        $salah = (int)$row_to['salah'];
        $skor  = $benar * 2;
        $data_to[] = [
            'kategori' => $label,
            'waktu'    => $row_to['waktu'],
            'benar'    => $benar,
            'salah'    => $salah,
            'skor'     => $skor,
            'lulus'    => $skor >= 60
        ];
    }
    $stmt_to->close();
}

usort($data_to, fn($a, $b) => strtotime($b['waktu']) - strtotime($a['waktu']));

$is_premium = (!empty($userData['package']) && in_array($userData['package'], ['Full', 'Full Access', 'Akademik', 'Psikologi']));
$total_batas_login = ($userData['max_daily_login'] > 0) ? $userData['max_daily_login'] : "Tidak Terbatas";
$login_terpakai    = $userData['login_count'] ?? 0;
$sisa_login        = is_numeric($total_batas_login) ? ($total_batas_login - $login_terpakai) : "∞";
$expiry_display    = $userData['expiry_date'] ? date('d M Y', strtotime($userData['expiry_date'])) : 'Selamanya';
$join_date_display = $userData['created_at']  ? date('d F Y', strtotime($userData['created_at']))  : '-';

// Notifikasi belum dibaca
$stmt_notif = $conn->prepare("SELECT COUNT(*) AS total FROM notifikasi WHERE (id_user = ? OR id_user IS NULL) AND is_read = 0");
$stmt_notif->bind_param("i", $id_user);
$stmt_notif->execute();
$jumlah_notifikasi_baru = (int)$stmt_notif->get_result()->fetch_assoc()['total'];
$stmt_notif->close();

// Pesan update profil untuk alert JS
$pesan_js = '';
if ($pesan_update === 'sukses') {
    $pesan_js = "Profil berhasil diperbarui.";
} elseif (!empty($pesan_update) && $pesan_update !== 'gagal') {
    $pesan_js = $pesan_update; // validasi error
} elseif ($pesan_update === 'gagal') {
    $pesan_js = "Gagal menyimpan perubahan. Silakan coba lagi.";
}
?>  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manakarra Police Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        tactical: { bg: '#050505', card: '#0f0f0f', accent: '#4f46e5' }
                    }
                }
            }
        }
    </script>

    <style>
        html { zoom: 0.67; transition: all 0.4s ease; }
        @media (max-width: 768px) { html { zoom: 1; } }

        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background-color 0.4s ease, color 0.4s ease; }
        
        /* THEME STYLES - DARK MODE (Original) */
        html.dark body { background-color: #050505; color: #e2e8f0; }
        
        /* THEME STYLES - LIGHT MODE (Premium & Professional) */
        html:not(.dark) body { 
            background-color: #f4f7fe; /* Premium Horizon UI soft slate background */
            color: #1e293b; 
        }

        /* TACTICAL ELEMENTS */
        .tactical-border { transition: all 0.3s ease; border-radius: 1.5rem; position: relative; }
        
        html.dark .tactical-border { 
            background: rgba(15, 15, 15, 0.6); 
            backdrop-filter: blur(15px); 
            border: 1px solid rgba(128, 128, 128, 0.15); 
        }
        
        /* Premium Light Theme Cards */
        html:not(.dark) .tactical-border { 
            background: #ffffff; 
            border: 1px solid #e2e8f0; 
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05); /* Soft premium shadow */
        }

        /* DECORATIVE CORNERS */
        .tactical-border::before { content: ''; position: absolute; top: -1px; left: -1px; width: 12px; height: 12px; border-radius: 4px 0 0 0; }
        .tactical-border::after { content: ''; position: absolute; bottom: -1px; right: -1px; width: 12px; height: 12px; border-radius: 0 0 4px 0; }

        html.dark .tactical-border::before { border-top: 3px solid #4f46e5; border-left: 3px solid #4f46e5; }
        html.dark .tactical-border::after { border-bottom: 3px solid #10b981; border-right: 3px solid #10b981; }

        /* Subtle professional corners for light mode */
        html:not(.dark) .tactical-border::before { border-top: 3px solid #cbd5e1; border-left: 3px solid #cbd5e1; }
        html:not(.dark) .tactical-border::after { border-bottom: 3px solid #cbd5e1; border-right: 3px solid #cbd5e1; }

        /* SIDEBAR & NAV */
        .nav-link { transition: all 0.3s ease; clip-path: polygon(5% 0%, 100% 0%, 95% 100%, 0% 100%); cursor: pointer; }
        
        html.dark .nav-link { color: #64748b; }
        html.dark .nav-link.active { background: linear-gradient(90deg, #4f46e5 0%, #064e3b 100%); color: white !important; }
        html.dark .nav-link:hover { background: rgba(255,255,255,0.05); color: white; }

        /* Premium Light Nav Links */
        html:not(.dark) .nav-link { color: #64748b; font-weight: 700; }
        html:not(.dark) .nav-link.active { background: #0f172a; color: #ffffff !important; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.1); }
        html:not(.dark) .nav-link:hover:not(.active) { background: #f8fafc; color: #0f172a; }

        html:not(.dark) #sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            box-shadow: 10px 0 30px -10px rgba(0,0,0,0.03);
        }

        /* SUPPORT FOR CUSTOM 'light:' CLASSES */
        /* Berfungsi untuk mengeksekusi class light: bawaan HTML mu */
        html:not(.dark) .light\:bg-white\/80 { background-color: rgba(255, 255, 255, 0.95) !important; }
        html:not(.dark) .light\:border-indigo-100 { border-color: #e0e7ff !important; }
        html:not(.dark) .light\:text-slate-900 { color: #0f172a !important; }
        html:not(.dark) .light\:text-slate-800 { color: #1e293b !important; }
        html:not(.dark) .light\:bg-indigo-50\/50 { background-color: rgba(238, 242, 255, 0.8) !important; }
        html:not(.dark) .light\:bg-indigo-50 { background-color: #eef2ff !important; }

        /* MODAL BACKGROUND FOR LIGHT THEME */
        html:not(.dark) .bg-slate-900\/90 { background: rgba(248, 250, 252, 0.85) !important; backdrop-filter: blur(8px); }
        
        /* OTHERS */
        .content-section { display: none; }
        .content-section.active { display: block; }
        .form-edit-area { display: none; }
        .form-edit-area.active { display: block; }
        
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }
        @keyframes scan { 0% { transform: translateY(-100%); } 100% { transform: translateY(100%); } }
        .scanner { position: absolute; top: 0; left: 0; width: 100%; height: 2px; background: linear-gradient(90deg, transparent, #4f46e5, transparent); animation: scan 3s linear infinite; opacity: 0.2; pointer-events: none; }
        
        /* CUSTOM SCROLLBAR FOR SIDEBAR */
        .custom-scroll::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #4f46e5; border-radius: 10px; }
        html:not(.dark) .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; }
    </style>
</head>
<body class="antialiased overflow-x-hidden">

<div class="flex">
    <aside id="sidebar" class="fixed top-0 left-0 bottom-0 h-full w-80 z-[100] -translate-x-full md:translate-x-0 p-8 flex flex-col border-r transition-all duration-500 shadow-2xl overflow-y-auto custom-scroll dark:border-white/5 dark:bg-[#0a0a0a] light:bg-white/80 light:border-indigo-100">
        <div class="mb-14 px-2">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-sm skew-x-[-15deg] shadow-lg shadow-indigo-500/30"></div>
                <h1 class="text-[10px] font-black tracking-[0.4em] text-indigo-500 uppercase">SISTEM_AKTIF</h1>
            </div>
            <h1 class="text-xl font-black tracking-tighter italic uppercase leading-none dark:text-white light:text-slate-900 mt-2">MANAKARRA <br><span class="text-indigo-600 text-lg">POLICE ACADEMY</span></h1>
            <div class="w-full h-[1px] bg-gradient-to-r from-indigo-600 to-transparent mt-4"></div>
        </div>

        <nav class="flex-1 space-y-4">
            <a onclick="switchSection('dashboard')" id="nav-dashboard" class="nav-link active flex items-center px-6 py-4">
                <i class="fas fa-th-large mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">BERANDA</span>
            </a>
            <a onclick="switchSection('profil')" id="nav-profil" class="nav-link flex items-center px-6 py-4">
                <i class="fas fa-fingerprint mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">PROFIL PENGGUNA</span>
            </a>
            <a href="menu_battle.php" class="nav-link flex items-center px-6 py-4">
                <i class="fas fa-crosshairs mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">ARENA PERTEMPURAN</span>
            </a>
            <a onclick="switchSection('riwayat')" id="nav-riwayat" class="nav-link flex items-center px-6 py-4">
                <i class="fas fa-dna mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">ARSIP DATA</span>
            </a>
            <a href="peringkat_user.php" class="nav-link flex items-center px-6 py-4">
                <i class="fas fa-ranking-star mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">PAPAN PERINGKAT</span>
            </a>
        </nav>

        <div class="mt-8">
            <button onclick="toggleTheme()" class="w-full flex items-center justify-between p-4 mb-6 tactical-border rounded-xl group overflow-hidden">
                <span class="text-[9px] font-black uppercase tracking-widest opacity-60">Tampilan</span>
                <i id="theme-icon" class="fas fa-sun text-amber-500 group-hover:rotate-45 transition-transform"></i>
            </button>
            <a href="logout_user.php" class="flex items-center px-6 py-4 text-rose-500 hover:text-rose-400 font-bold text-xs uppercase tracking-widest transition-all">
                <i class="fas fa-power-off mr-3"></i><span>KELUAR</span>
            </a>
        </div>
    </aside>

    <main class="md:ml-80 flex-1 p-6 md:p-12 min-h-screen transition-all duration-500">
        
        <header class="tactical-border p-6 rounded-xl mb-12 flex justify-between items-center shadow-xl">
            <div class="flex items-center gap-6">
                <button onclick="toggleMobileMenu()" class="md:hidden p-3 bg-indigo-600 rounded-xl text-white">
                    <i class="fas fa-bars-staggered"></i>
                </button>
                <div>
                    <h2 id="header-title" class="text-xl font-black italic uppercase tracking-tighter">Pusat Komando</h2>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-[8px] font-bold text-indigo-500 uppercase">Alamat: mpacat.my.id</span>
                        <span class="text-[8px] text-slate-400 opacity-50">|</span>
                        <span class="text-[8px] font-bold text-emerald-500 uppercase font-mono-data">STATUS: AMAN</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <a href="notifikasi_user.php" class="relative text-slate-400 hover:text-indigo-600 transition-all text-lg">
                    <i class="fas fa-bolt-lightning"></i>
                    <?php if ($jumlah_notifikasi_baru > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-indigo-600 text-white text-[9px] w-4 h-4 flex items-center justify-center rounded-sm font-black border border-white/10"><?= $jumlah_notifikasi_baru ?></span>
                    <?php endif; ?>
                </a>
                
                <div onclick="switchSection('profil')" class="flex items-center gap-4 border-l border-slate-300 dark:border-white/10 pl-6 cursor-pointer group">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-black uppercase leading-none group-hover:text-indigo-600 dark:text-white light:text-slate-800"><?= htmlspecialchars($userData['username']) ?></p>
                        <p class="text-[8px] text-slate-500 font-bold uppercase tracking-widest mt-1">PANGKAT: <?= $level_casis ?></p>
                    </div>
                    <div class="w-10 h-10 border border-indigo-600/30 p-1 rotate-45 hover:rotate-0 transition-all duration-500 shadow-lg">
                        <img src="<?= $rank_image ?>" alt="Rank" class="w-full h-full object-cover -rotate-45 hover:rotate-0 transition-all">
                    </div>
                </div>
            </div>
        </header>

        <div id="section-dashboard" class="content-section active animate__animated animate__fadeIn">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">
                
                <div class="lg:col-span-8 space-y-8">
                    <div class="tactical-border p-10 rounded-2xl relative overflow-hidden group">
                        <div class="scanner"></div>
                        <div class="flex flex-col md:flex-row justify-between items-center gap-10 relative z-10">
                            <div>
                                <p class="text-indigo-600 text-[10px] font-black uppercase tracking-[0.4em] mb-4">DOMPET DIGITAL</p>
                                <h2 class="text-6xl font-black tracking-tighter mb-6 font-mono-data dark:text-white light:text-slate-900">Rp <?= number_format($saldo_tersedia, 0, ',', '.') ?></h2>
                                <div class="flex gap-4">
                                    <button onclick="location.href='tarik_saldo.php'" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3.5 text-[10px] font-black uppercase tracking-widest clip-path-polygon(10% 0, 100% 0, 90% 100%, 0 100%) shadow-xl shadow-indigo-600/20 transition-all">Tarik Saldo</button>
                                    <button onclick="copyRefLink('<?= $referral_link ?>')" class="border border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white px-10 py-3.5 text-[10px] font-black uppercase tracking-widest transition-all">Undang Teman</button>
                                </div>
                            </div>
                            <div class="w-full md:w-64 bg-slate-950/5 border border-white/5 p-6 rounded-xl shadow-inner dark:bg-black/40 light:bg-indigo-50/50">
                                <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest mb-4 italic">KODE REFERRAL</p>
                                <div class="flex items-center justify-between gap-4 mb-4 font-mono-data">
                                    <span class="text-xl font-black tracking-[0.2em] dark:text-white light:text-slate-800" id="refCode"><?= $my_code ?></span>
                                    <button onclick="copyRef('refCode', 'Kode')" class="text-indigo-500 hover:scale-110 transition-transform"><i class="fas fa-copy"></i></button>
                                </div>
                                <div class="w-full h-1 bg-slate-200 dark:bg-white/5 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-600 shadow-[0_0_10px_#4f46e5]" style="width: <?= ($progress/10)*100 ?>%"></div>
                                </div>
                                <p class="text-[7px] font-bold text-slate-500 mt-2 uppercase">PROGRES: <?= $progress ?>/10</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div onclick="location.href='kategori_polri_integrated.php'" class="tactical-border p-8 rounded-2xl group cursor-pointer hover:border-emerald-500/50 transition-all flex items-center gap-8 overflow-hidden bg-white/50 dark:bg-transparent">
                            <div class="w-20 h-20 bg-slate-200 dark:bg-white/5 rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-emerald-500/10 group-hover:glow-emerald transition-all duration-500">
                                <img src="uploads/polri.png" class="w-12 h-12 grayscale group-hover:grayscale-0 transition-all">
                            </div>
                            <div>
                                <h4 class="text-xl font-black italic uppercase mb-1 dark:text-white light:text-slate-800">AKADEMI</h4>
                                <p class="text-[9px] font-bold text-emerald-600 dark:text-emerald-500 uppercase tracking-[0.2em]">Mulai Modul Latihan</p>
                            </div>
                            <i class="fas fa-arrow-right-long ml-auto text-slate-700 group-hover:text-emerald-500 group-hover:translate-x-2 transition-all"></i>
                        </div>

                        <div onclick="location.href='menu_battle.php'" class="tactical-border p-8 rounded-2xl group cursor-pointer hover:border-indigo-500/50 transition-all flex items-center gap-8 overflow-hidden bg-white/50 dark:bg-transparent">
                            <div class="w-20 h-20 bg-slate-200 dark:bg-white/5 rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-indigo-500/10 group-hover:glow-indigo transition-all duration-500">
                                <i class="fas fa-bolt-lightning text-3xl text-slate-400 group-hover:text-indigo-500"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-black italic uppercase mb-1 dark:text-white light:text-slate-800">BATTLE</h4>
                                <p class="text-[9px] font-bold text-indigo-600 dark:text-indigo-500 uppercase tracking-[0.2em]">Masuk Arena Pertempuran</p>
                            </div>
                            <i class="fas fa-arrow-right-long ml-auto text-slate-700 group-hover:text-indigo-500 group-hover:translate-x-2 transition-all"></i>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-8">
                    <div class="tactical-border p-8 rounded-2xl bg-gradient-to-br from-indigo-50 to-white dark:from-slate-900/5 dark:to-transparent">
                        <div class="flex justify-between items-center mb-8">
                            <h4 class="text-[10px] font-black uppercase tracking-widest text-slate-500">STATUS AKUN</h4>
                            <span class="px-2 py-0.5 border border-indigo-600 text-indigo-600 text-[8px] font-black uppercase"><?= $is_premium ? 'Premium' : 'Dasar' ?></span>
                        </div>
                        <h3 class="text-2xl font-black uppercase italic mb-8 tracking-tighter dark:text-white light:text-slate-900"><?= htmlspecialchars($userData['package']) ?></h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-[10px] font-bold uppercase">
                                <span class="text-slate-500 dark:text-slate-400 opacity-80">Batas Login</span>
                                <span class="font-mono-data text-slate-800 dark:text-white"><?= $total_batas_login ?></span>
                            </div>
                            <div class="flex justify-between items-center text-[10px] font-bold uppercase">
                                <span class="text-slate-500 dark:text-slate-400 opacity-80">Sisa Hari Ini</span>
                                <span class="text-indigo-600 dark:text-indigo-500 font-mono-data"><?= $sisa_login ?></span>
                            </div>
                            <div class="flex justify-between items-center text-[10px] font-bold uppercase">
                                <span class="text-slate-500 dark:text-slate-400 opacity-80">Masa Berlaku</span>
                                <span class="dark:text-white light:text-slate-800"><?= $expiry_display ?></span>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-slate-300 dark:border-slate-500/10 text-center">
                            <p class="text-[8px] font-black text-slate-500 tracking-[0.4em] font-mono-data italic">ID_CASIS: <?= str_pad($id_user, 6, '0', STR_PAD_LEFT) ?></p>
                        </div>
                    </div>

                    <div class="tactical-border p-8 rounded-2xl text-center relative overflow-hidden bg-slate-50 dark:bg-slate-900/5">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-600/10 dark:bg-indigo-600/5 rounded-full blur-2xl"></div>
                        <p class="text-[10px] font-black text-slate-500 uppercase mb-4 tracking-widest italic">JUMLAH REKRUTAN</p>
                        <h3 class="text-6xl font-black font-mono-data dark:text-white light:text-slate-900"><?= $count_ref ?></h3>
                        <p class="text-[8px] font-bold text-indigo-600 dark:text-indigo-500 uppercase mt-2">Teman yang Bergabung</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="section-profil" class="content-section animate__animated animate__fadeIn">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 tactical-border overflow-hidden rounded-2xl bg-white/80 dark:bg-transparent">
                    <div class="h-44 bg-gradient-to-r from-indigo-900 to-slate-900 relative flex items-end p-10">
                        <div class="scanner"></div>
                        <span class="bg-black/60 px-5 py-2 border border-white/10 text-[10px] font-black uppercase tracking-widest font-mono-data text-white shadow-lg">
                            TERVERIFIKASI: <?= $join_date_display ?>
                        </span>
                    </div>
                    
                    <div class="px-10 pb-12 relative z-10">
                        <div id="view-profile-data">
                            <div class="flex flex-col md:flex-row items-end gap-10 -mt-12 mb-12 border-b border-slate-300 dark:border-slate-500/10 pb-12">
                                <div class="w-36 h-36 bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 p-1 rounded-sm rotate-45 shadow-2xl shrink-0 overflow-hidden">
                                    <img src="<?= $rank_image ?>" class="w-full h-full object-cover -rotate-45 scale-125">
                                </div>
                                <div class="flex-1">
                                    <h2 class="text-5xl font-black tracking-tighter uppercase italic dark:text-white light:text-slate-900"><?= htmlspecialchars($userData['username']) ?></h2>
                                    <div class="flex items-center gap-4 mt-6">
                                        <span class="px-5 py-1.5 <?= $badge_color ?> text-white text-[10px] font-black uppercase skew-x-[-20deg] shadow-lg"><?= $level_casis ?></span>
                                        <span class="text-[10px] text-slate-500 font-bold uppercase font-mono-data">NILAI_ELO: <span id="elo-display"><?= $elo_rating ?></span></span>
                                    </div>
                                    <!-- ELO Progress Bar -->
                                    <div class="mt-5 max-w-xs">
                                        <div class="flex justify-between text-[8px] font-black text-slate-400 uppercase mb-1.5">
                                            <span><?= $level_casis ?></span>
                                            <span><?= $elo_rating ?> / <?= $elo_tier_max ?> ELO</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-200 dark:bg-white/10 rounded-full overflow-hidden">
                                            <div class="h-full <?= $badge_color ?> rounded-full transition-all duration-700" style="width:<?= $elo_progress ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="toggleEdit('profil')" class="bg-indigo-600 text-white px-8 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-indigo-800 transition-all shadow-xl shadow-indigo-600/20">Edit Profil</button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-slate-100 dark:bg-slate-500/5 p-8 border border-slate-200 dark:border-white/5 rounded-2xl group hover:border-indigo-400 dark:hover:border-indigo-500/30 transition-all">
                                    <p class="text-[8px] font-black text-slate-500 uppercase mb-2">Email</p>
                                    <p class="text-sm font-bold font-mono-data italic text-slate-800 dark:text-slate-200"><?= htmlspecialchars($userData['email']) ?></p>
                                </div>
                                <div class="bg-slate-100 dark:bg-slate-500/5 p-8 border border-slate-200 dark:border-white/5 rounded-2xl group hover:border-indigo-400 dark:hover:border-indigo-500/30 transition-all">
                                    <p class="text-[8px] font-black text-slate-500 uppercase mb-2">No. HP</p>
                                    <p class="text-sm font-bold font-mono-data italic text-slate-800 dark:text-slate-200"><?= htmlspecialchars($userData['phone']) ?></p>
                                </div>
                                <div class="bg-indigo-50 dark:bg-indigo-900/10 p-8 rounded-2xl border border-indigo-200 dark:border-indigo-500/20 md:col-span-2 flex items-center gap-6">
                                    <i class="fas fa-building-shield text-indigo-600 dark:text-indigo-500 text-3xl"></i>
                                    <div>
                                        <p class="text-[8px] font-black text-indigo-600 dark:text-indigo-500 uppercase mb-1 italic">Penugasan (Polda)</p>
                                        <p class="text-2xl font-black italic tracking-tighter uppercase dark:text-white light:text-slate-900"><?= htmlspecialchars($userData['alamat'] ?? 'BELUM DITETAPKAN') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="edit-profile-area" class="form-edit-area pt-12">
                            <?php if (!empty($pesan_js)): ?>
                            <div id="notif-update" class="mb-8 px-8 py-4 rounded-xl text-[10px] font-black uppercase tracking-widest <?= $pesan_update === 'sukses' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' ?>">
                                <?= htmlspecialchars($pesan_js) ?>
                            </div>
                            <?php endif; ?>
                            <form method="POST" class="space-y-8">
                                <input type="hidden" name="proses_update_profil" value="1">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-500 uppercase ml-4 tracking-widest">Username</label>
                                        <input type="text" name="username" value="<?= $userData['username'] ?>" class="w-full bg-slate-50 dark:bg-slate-500/5 border border-slate-300 dark:border-white/10 p-5 rounded-xl text-indigo-600 dark:text-indigo-400 font-bold outline-none focus:border-indigo-600 transition-all font-mono-data">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-500 uppercase ml-4 tracking-widest">Email</label>
                                        <input type="email" name="email" value="<?= $userData['email'] ?>" class="w-full bg-slate-50 dark:bg-slate-500/5 border border-slate-300 dark:border-white/10 p-5 rounded-xl text-indigo-600 dark:text-indigo-400 font-bold outline-none focus:border-indigo-600 transition-all font-mono-data">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-500 uppercase ml-4 tracking-widest">Password Baru</label>
                                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full bg-slate-50 dark:bg-slate-500/5 border border-slate-300 dark:border-white/10 p-5 rounded-xl text-indigo-600 dark:text-indigo-400 font-bold outline-none focus:border-indigo-600 transition-all font-mono-data">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-500 uppercase ml-4 tracking-widest">Penugasan Polda</label>
                                        <select name="polda" class="w-full bg-slate-50 dark:bg-[#0a0a0a] border border-slate-300 dark:border-white/10 p-5 rounded-xl text-indigo-600 dark:text-indigo-400 font-bold outline-none cursor-pointer">
                                            <?php foreach ($polda_list as $p): ?>
                                                <option value="<?= $p ?>" <?= ($userData['alamat'] == $p) ? 'selected' : '' ?>><?= $p ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-indigo-800 transition-all">Simpan Perubahan</button>
                                    <button type="button" onclick="toggleEdit('view')" class="text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 text-[10px] font-black uppercase tracking-widest px-12 py-4 transition-all">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="section-riwayat" class="content-section animate__animated animate__fadeIn">
            <div class="flex border-b border-slate-300 dark:border-white/5 mb-10 gap-10 overflow-x-auto pb-4 custom-scroll">
                <button onclick="switchPerfTab('psikologi')" id="btn-psikologi" class="pb-4 px-2 text-[10px] font-black uppercase tracking-[0.3em] transition-all tab-active-border whitespace-nowrap text-indigo-600 dark:text-white">RIWAYAT PSIKOLOGI</button>
                <button onclick="switchPerfTab('to')" id="btn-to" class="pb-4 px-2 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 hover:text-indigo-600 transition-all whitespace-nowrap">RIWAYAT AKADEMIK</button>
                <button onclick="switchPerfTab('kecermatan')" id="btn-kecermatan" class="pb-4 px-2 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 hover:text-indigo-600 transition-all whitespace-nowrap">RIWAYAT KECERMATAN</button>
            </div>

            <div id="tab-psikologi" class="space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="tactical-border p-8 rounded-2xl flex items-center gap-6 group hover:border-indigo-400 dark:hover:border-indigo-600/30 transition-all bg-white/50 dark:bg-transparent">
                        <i class="fas fa-microscope text-indigo-600 dark:text-indigo-500 text-2xl group-hover:scale-110 transition-transform"></i>
                        <div><p class="text-[9px] font-black text-slate-500 uppercase mb-1">TOTAL TES</p><h3 class="text-3xl font-black font-mono-data dark:text-white light:text-slate-800"><?= $statsPsikologi['total_tes'] ?? 0 ?></h3></div>
                    </div>
                    <div class="tactical-border p-8 rounded-2xl flex items-center gap-6 group hover:border-emerald-400 dark:hover:border-emerald-600/30 transition-all bg-white/50 dark:bg-transparent">
                        <i class="fas fa-chart-line text-emerald-600 dark:text-emerald-500 text-2xl group-hover:scale-110 transition-transform"></i>
                        <div><p class="text-[9px] font-black text-slate-500 uppercase mb-1">RATA-RATA NILAI</p><h3 class="text-3xl font-black font-mono-data dark:text-white light:text-slate-800"><?= number_format($statsPsikologi['rata_rata'] ?? 0, 1) ?></h3></div>
                    </div>
                    <div class="tactical-border p-8 rounded-2xl flex items-center gap-6 group hover:border-amber-400 dark:hover:border-amber-600/30 transition-all bg-white/50 dark:bg-transparent">
                        <i class="fas fa-shield-check text-amber-600 dark:text-amber-500 text-2xl group-hover:scale-110 transition-transform"></i>
                        <div><p class="text-[9px] font-black text-slate-500 uppercase mb-1">MEMENUHI SYARAT</p><h3 class="text-3xl font-black font-mono-data dark:text-white light:text-slate-800"><?= $statsPsikologi['total_ms'] ?? 0 ?></h3></div>
                    </div>
                </div>

                <div class="tactical-border overflow-hidden rounded-2xl bg-white/80 dark:bg-transparent">
                    <table class="w-full text-left font-mono-data">
                        <thead>
                            <tr class="dark:bg-white/5 light:bg-indigo-50">
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase tracking-widest">WAKTU</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase tracking-widest">MODUL</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">NILAI (K/P/C)</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">NILAI AKHIR</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">KETERANGAN</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-500/10">
                            <?php if ($resultPsikologi && $resultPsikologi->num_rows > 0): ?>
                                <?php while($rowP = $resultPsikologi->fetch_assoc()): $isMS = strpos($rowP['status'], 'MS') !== false; ?>
                                <tr class="hover:bg-indigo-50 dark:hover:bg-slate-500/5 transition-all group">
                                    <td class="p-8 text-xs italic text-slate-700 dark:text-slate-300"><?= date('d M Y, H:i', strtotime($rowP['tgl_pengerjaan'])) ?></td>
                                    <td class="p-8 font-black uppercase text-indigo-600 dark:text-indigo-400"><?= $rowP['nama_paket'] ?: 'TES_MANDIRI' ?></td>
                                    <td class="p-8 text-center">
                                        <div class="flex justify-center gap-2">
                                            <span class="px-2 py-1 bg-orange-100 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 text-[9px] border border-orange-200 dark:border-orange-500/20 rounded"><?= number_format($rowP['skor_kecerdasan'],0) ?></span>
                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 text-[9px] border border-blue-200 dark:border-blue-500/20 rounded"><?= number_format($rowP['skor_kepribadian'],0) ?></span>
                                            <span class="px-2 py-1 bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 text-[9px] border border-emerald-200 dark:border-emerald-500/20 rounded"><?= number_format($rowP['skor_kecermatan'],0) ?></span>
                                        </div>
                                    </td>
                                    <td class="p-8 text-center text-2xl font-black dark:text-white light:text-slate-800"><?= number_format($rowP['nilai_akhir'], 1) ?></td>
                                    <td class="p-8 text-center">
                                        <span class="px-4 py-1 text-[9px] font-black italic <?= $isMS ? 'text-emerald-600 border-emerald-300 dark:text-emerald-500 border dark:border-emerald-500/30' : 'text-rose-600 border-rose-300 dark:text-rose-500 border dark:border-rose-500/30' ?>">
                                            <?= $isMS ? 'MEMENUHI SYARAT' : 'TIDAK MEMENUHI SYARAT' ?>
                                        </span>
                                    </td>
                                    <td class="p-8 text-right">
                                        <button onclick='showDetailPsikologi(<?= json_encode($rowP); ?>)' class="bg-indigo-600 text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-600/20 group-hover:scale-105 transition-transform">Laporan</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-to" class="hidden">
                <div class="tactical-border overflow-hidden rounded-2xl bg-white/80 dark:bg-transparent">
                    <table class="w-full text-left font-mono-data">
                        <thead>
                            <tr class="dark:bg-white/5 light:bg-indigo-50">
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase tracking-widest">MODUL & SESI</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">RINCIAN DATA</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">TOTAL SKOR</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-500/10">
                            <?php if (empty($data_to)): ?>
                                <tr><td colspan="4" class="p-20 text-center text-slate-500 text-[10px] font-black tracking-widest uppercase italic">Tidak ada data akademik yang ditemukan</td></tr>
                            <?php else: ?>
                                <?php foreach ($data_to as $item): $isLulus = $item['lulus']; ?>
                                <tr class="hover:bg-indigo-50 dark:hover:bg-slate-500/5 transition-all">
                                    <td class="p-8">
                                        <p class="font-black uppercase mb-1 text-indigo-600 dark:text-indigo-400 italic"><?= $item['kategori']; ?></p>
                                        <p class="text-[10px] text-slate-500 uppercase"><?= date('d M Y, H:i', strtotime($item['waktu'])) ?> WITA</p>
                                    </td>
                                    <td class="p-8 text-center">
                                        <div class="flex justify-center gap-3">
                                            <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 text-[9px] border border-emerald-200 dark:border-emerald-500/20 rounded-xl"><?= $item['benar'] ?> BENAR</span>
                                            <span class="px-3 py-1 bg-rose-100 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 text-[9px] border border-rose-200 dark:border-rose-500/20 rounded-xl"><?= $item['salah'] ?> SALAH</span>
                                        </div>
                                    </td>
                                    <td class="p-8 text-center font-black text-3xl <?= $isLulus ? 'text-indigo-600 dark:text-indigo-400' : 'text-rose-600 dark:text-rose-500' ?>"><?= $item['skor'] ?></td>
                                    <td class="p-8 text-center">
                                        <span class="px-6 py-2 rounded-sm text-[10px] font-black uppercase tracking-widest <?= $isLulus ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-rose-600 text-white' ?>">
                                            <?= $isLulus ? 'MEMENUHI SYARAT' : 'TIDAK MEMENUHI SYARAT' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-kecermatan" class="hidden">
                <div class="tactical-border overflow-hidden rounded-2xl font-mono-data bg-white/80 dark:bg-transparent">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="dark:bg-white/5 light:bg-indigo-50">
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase">MODUL SOAL</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-center">NILAI KECERMATAN</th>
                                <th class="p-8 text-[11px] font-black text-slate-500 uppercase text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-500/10">
                            <?php if ($resultKcr && $resultKcr->num_rows > 0): ?>
                            <?php while($rowK = $resultKcr->fetch_assoc()): 
                                $waktuKcr = $rowK['tanggal'] ?? $rowK['created_at'] ?? $rowK['waktu'] ?? null;
                            ?>
                            <tr class="hover:bg-indigo-50 dark:hover:bg-slate-500/5 transition-all group">
                                <td class="p-8">
                                    <p class="font-black italic uppercase text-indigo-600 dark:text-indigo-400"><?= htmlspecialchars($rowK['paket_soal']); ?></p>
                                    <p class="text-[10px] text-slate-500 uppercase italic"><?= $waktuKcr ? date('d M Y, H:i', strtotime($waktuKcr)) : 'UNKNOWN' ?> WITA</p>
                                </td>
                                <td class="p-8 text-center font-black text-3xl text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform duration-500"><?= number_format($rowK['skor_akhir'], 2); ?></td>
                                <td class="p-8 text-right">
                                    <button onclick='showDetailModal(<?= json_encode($rowK); ?>)' class="bg-slate-800 dark:bg-slate-900 text-white px-8 py-3.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 shadow-xl shadow-indigo-600/10 transition-all">Analisis Detail</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr><td colspan="3" class="p-20 text-center text-slate-500 text-[10px] font-black tracking-widest uppercase italic">Tidak ada data kecermatan yang ditemukan</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<div id="modalPsikologi" class="fixed inset-0 bg-slate-900/90 dark:bg-black/95 z-[205] hidden flex items-center justify-center p-6 backdrop-blur-xl">
    <div class="tactical-border bg-white dark:bg-[#0a0a0a] w-full max-w-2xl p-12 animate__animated animate__zoomIn relative">
        <button onclick="closeModalPsikologi()" class="absolute top-8 right-8 text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all text-xl">✕</button>
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black italic uppercase tracking-tighter text-slate-800 dark:text-white">Laporan Diagnostik</h2>
            <p id="psi-tgl" class="text-[10px] font-bold text-indigo-600 dark:text-indigo-500 uppercase tracking-[0.4em] mt-4 font-mono-data"></p>
        </div>
        <div class="grid grid-cols-3 gap-6 mb-10">
            <div class="bg-slate-50 dark:bg-black/40 p-8 rounded-[2rem] border border-slate-200 dark:border-white/5 text-center font-mono-data">
                <p class="text-[9px] font-black text-slate-500 uppercase mb-2">Kecerdasan</p>
                <h4 id="psi-k" class="text-4xl font-black text-slate-800 dark:text-white">0</h4>
            </div>
            <div class="bg-slate-50 dark:bg-black/40 p-8 rounded-[2rem] border border-slate-200 dark:border-white/5 text-center font-mono-data">
                <p class="text-[9px] font-black text-slate-500 uppercase mb-2">Kepribadian</p>
                <h4 id="psi-p" class="text-4xl font-black text-slate-800 dark:text-white">0</h4>
            </div>
            <div class="bg-slate-50 dark:bg-black/40 p-8 rounded-[2rem] border border-slate-200 dark:border-white/5 text-center font-mono-data">
                <p class="text-[9px] font-black text-slate-500 uppercase mb-2">Kecermatan</p>
                <h4 id="psi-c" class="text-4xl font-black text-slate-800 dark:text-white">0</h4>
            </div>
        </div>
        <div class="bg-indigo-50 dark:bg-indigo-600/10 border border-indigo-200 dark:border-indigo-600 p-12 text-center text-indigo-900 dark:text-white relative overflow-hidden rounded-[2.5rem] shadow-2xl">
            <div class="scanner"></div>
            <p class="text-[10px] font-black uppercase tracking-[0.5em] mb-4 opacity-70">Nilai Akhir</p>
            <h2 id="psi-final" class="text-8xl font-black italic tracking-tighter mb-8 font-mono-data">0.0</h2>
            <div id="psi-status-badge" class="inline-block px-10 py-3 text-[10px] font-black uppercase tracking-widest shadow-xl rounded-xl"></div>
        </div>
    </div>
</div>

<div id="modalDetail" class="fixed inset-0 bg-slate-900/90 dark:bg-black/95 z-[200] hidden flex items-center justify-center p-6 backdrop-blur-xl">
    <div class="tactical-border bg-white dark:bg-slate-950 w-full max-w-6xl max-h-[95vh] overflow-y-auto rounded-[3.5rem] p-12 animate__animated animate__zoomIn border border-slate-200 dark:border-white/10 custom-scroll shadow-2xl">
        <button onclick="closeModal()" class="absolute top-10 right-10 h-12 w-12 bg-slate-100 dark:bg-white/5 rounded-2xl flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-white transition-all">✕</button>
        <div class="text-center mb-12">
            <h2 class="text-4xl font-black tracking-tighter italic uppercase text-slate-800 dark:text-white">Analisis Detail Kecermatan</h2>
            <p id="m-paket" class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-[0.4em] mt-3 font-mono-data">-</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 mb-10">
            <div class="md:col-span-5 bg-indigo-600 rounded-[3rem] p-12 text-white flex flex-col justify-center shadow-2xl shadow-indigo-600/30 relative overflow-hidden">
                <div class="scanner"></div>
                <p class="text-[10px] font-black uppercase tracking-widest mb-2 opacity-80 italic font-mono-data">Nilai Kecermatan</p>
                <p id="m-final-score" class="text-8xl font-black italic tracking-tighter font-mono-data">0.00</p>
                <p id="m-kategori-skor" class="mt-8 inline-block px-8 py-2 bg-white/20 rounded-xl text-[10px] font-black uppercase border border-white/20 text-center tracking-widest">-</p>
            </div>
            <div class="md:col-span-7 tactical-border rounded-[3rem] p-12 grid grid-cols-2 gap-6 bg-slate-50 dark:bg-black/30">
                <div class="flex flex-col justify-center bg-white dark:bg-black/40 p-8 rounded-3xl border border-slate-200 dark:border-white/5 group hover:border-indigo-400 dark:hover:border-indigo-600/40 transition-all">
                    <span class="text-[9px] font-black text-slate-500 uppercase mb-2">KECEPATAN (Panker)</span>
                    <span id="m-panker-label" class="text-2xl font-black italic uppercase text-indigo-600 dark:text-indigo-400 font-mono-data group-hover:scale-105 transition-transform">-</span>
                </div>
                <div class="flex flex-col justify-center bg-white dark:bg-black/40 p-8 rounded-3xl border border-slate-200 dark:border-white/5 group hover:border-emerald-400 dark:hover:border-emerald-600/40 transition-all">
                    <span class="text-[9px] font-black text-slate-500 uppercase mb-2">KETELITIAN (Tianker)</span>
                    <span id="m-tianker-label" class="text-2xl font-black italic uppercase text-emerald-600 dark:text-emerald-400 font-mono-data group-hover:scale-105 transition-transform">-</span>
                </div>
                <div class="flex flex-col justify-center bg-white dark:bg-black/40 p-8 rounded-3xl border border-slate-200 dark:border-white/5 group hover:border-blue-400 dark:hover:border-blue-600/40 transition-all">
                    <span class="text-[9px] font-black text-slate-500 uppercase mb-2">KEAJEGAN (Janker)</span>
                    <span id="m-janker-label" class="text-2xl font-black italic uppercase text-blue-600 dark:text-blue-400 font-mono-data group-hover:scale-105 transition-transform">-</span>
                </div>
                <div class="flex flex-col justify-center bg-white dark:bg-black/40 p-8 rounded-3xl border border-slate-200 dark:border-white/5 group hover:border-amber-400 dark:hover:border-amber-600/40 transition-all">
                    <span class="text-[9px] font-black text-slate-500 uppercase mb-2">KETAHANAN (Hanker)</span>
                    <span id="m-hanker-label" class="text-2xl font-black italic uppercase text-amber-600 dark:text-amber-400 font-mono-data group-hover:scale-105 transition-transform">-</span>
                </div>
            </div>
            <div class="md:col-span-12 tactical-border p-12 h-[600px] border-slate-200 dark:border-white/5 bg-slate-50 dark:bg-black/20">
                <p class="text-[10px] font-black text-slate-500 uppercase mb-8 tracking-widest font-mono-data italic">Grafik Kestabilan (Benar, Salah, Kosong)</p>
                <div class="h-[450px]"><canvas id="detailChart"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script>
    // --- THEME ENGINE (DEFAULT: LIGHT) ---
    function toggleTheme() {
        const html = document.documentElement;
        const icon = document.getElementById('theme-icon');
        if (html.classList.contains('dark')) {
            html.classList.remove('dark');
            icon.classList.replace('fa-moon', 'fa-sun');
            localStorage.setItem('theme', 'light');
        } else {
            html.classList.add('dark');
            icon.classList.replace('fa-sun', 'fa-moon');
            localStorage.setItem('theme', 'dark');
        }
    }

    // Load saved theme or default to Light
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.documentElement.classList.add('dark');
        document.getElementById('theme-icon')?.classList.replace('fa-sun', 'fa-moon');
    } else {
        document.documentElement.classList.remove('dark');
        document.getElementById('theme-icon')?.classList.replace('fa-moon', 'fa-sun');
    }

    function toggleMobileMenu() { document.getElementById('sidebar').classList.toggle('-translate-x-full'); }

    function switchSection(id) {
        document.querySelectorAll('.content-section').forEach(sec => sec.classList.remove('active'));
        document.getElementById('section-' + id).classList.add('active');
        document.querySelectorAll('.nav-link').forEach(nav => nav.classList.remove('active'));
        document.getElementById('nav-' + id)?.classList.add('active');
        
        let title = 'Pusat Komando';
        if(id === 'profil') title = 'Profil Pengguna';
        if(id === 'riwayat') title = 'Arsip Data';
        document.getElementById('header-title').innerText = title;
        if(window.innerWidth < 768) toggleMobileMenu();
    }

    function toggleEdit(mode) {
        const view = document.getElementById('view-profile-data');
        if(view) view.style.display = (mode === 'view') ? 'block' : 'none';
        const profArea = document.getElementById('edit-profile-area');
        if(profArea) profArea.classList.toggle('active', mode === 'profil');
    }

    function switchPerfTab(tab) {
        ['psikologi', 'to', 'kecermatan'].forEach(t => {
            document.getElementById('tab-' + t).classList.add('hidden');
            document.getElementById('btn-' + t).classList.remove('tab-active-border', 'text-indigo-600', 'dark:text-white');
            document.getElementById('btn-' + t).classList.add('text-slate-500');
        });
        document.getElementById('tab-' + tab).classList.remove('hidden');
        document.getElementById('btn-' + tab).classList.add('tab-active-border', 'text-indigo-600', 'dark:text-white');
        document.getElementById('btn-' + tab).classList.remove('text-slate-500');
    }

    function showDetailPsikologi(data) {
        document.getElementById('psi-tgl').innerText = data.tgl_pengerjaan + ' WITA';
        document.getElementById('psi-k').innerText = Math.round(data.skor_kecerdasan);
        document.getElementById('psi-p').innerText = Math.round(data.skor_kepribadian);
        document.getElementById('psi-c').innerText = Math.round(data.skor_kecermatan);
        document.getElementById('psi-final').innerText = parseFloat(data.nilai_akhir).toFixed(1);
        
        const badge = document.getElementById('psi-status-badge');
        const isMS = data.status.includes('MS');
        badge.innerText = isMS ? 'MEMENUHI SYARAT (MS)' : 'TIDAK MEMENUHI SYARAT (TMS)';
        badge.className = `inline-block px-10 py-3 text-[10px] font-black uppercase tracking-widest shadow-xl ${isMS ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'}`;
        document.getElementById('modalPsikologi').classList.remove('hidden');
    }
    function closeModalPsikologi() { document.getElementById('modalPsikologi').classList.add('hidden'); }

    let myChart = null;
    function closeModal() { document.getElementById('modalDetail').classList.add('hidden'); }
    
    function showDetailModal(data) {
        document.getElementById('modalDetail').classList.remove('hidden');
        const finalScore = parseFloat(data.skor_akhir) || 0;
        document.getElementById('m-paket').innerText = data.paket_soal;
        document.getElementById('m-final-score').innerText = finalScore.toFixed(2);

        let kat = "Rendah";
        if(finalScore >= 70) kat = "Sangat Baik";
        else if(finalScore >= 50) kat = "Stabil / Cukup";
        document.getElementById('m-kategori-skor').innerText = kat;

        document.getElementById('m-panker-label').innerText = data.kecepatan || "Stabil";
        document.getElementById('m-tianker-label').innerText = data.ketelitian || "Tinggi";
        document.getElementById('m-janker-label').innerText = data.keajegan || "Stabil";
        document.getElementById('m-hanker-label').innerText = data.ketahanan || "Cukup";

        let data_lajur = null;
        if (data.detail_lajur) { try { data_lajur = JSON.parse(data.detail_lajur); } catch(e) {} }
        renderChartSesi(data_lajur);
    }

    function renderChartSesi(data_lajur_asli) {
        const ctx = document.getElementById('detailChart').getContext('2d');
        if (myChart) myChart.destroy();

        let dataBenar = [], dataSalah = [], dataKosong = [];
        const maxSoal = 50;

        if (data_lajur_asli && Array.isArray(data_lajur_asli)) {
            data_lajur_asli.forEach(l => {
                dataBenar.push(l.benar);
                dataSalah.push(l.terjawab - l.benar);
                dataKosong.push(maxSoal - l.terjawab);
            });
        } else {
            for(let i=0; i<10; i++) {
                let b = Math.round(30 + Math.random()*10);
                let s = Math.round(2 + Math.random()*5);
                dataBenar.push(b);
                dataSalah.push(s);
                dataKosong.push(maxSoal - (b + s));
            }
        }

        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: Array.from({length: 10}, (_, i) => 'LAJUR ' + (i+1)),
                datasets: [
                    { label: 'Benar', data: dataBenar, borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: 0.4, borderWidth: 4, pointRadius: 5 },
                    { label: 'Salah', data: dataSalah, borderColor: '#f43f5e', backgroundColor: 'rgba(244,63,94,0.1)', fill: true, tension: 0.4, borderWidth: 4, pointRadius: 5 },
                    { label: 'Tidak Dijawab', data: dataKosong, borderColor: '#64748b', backgroundColor: 'rgba(100,116,139,0.1)', fill: true, tension: 0.4, borderWidth: 2, borderDash: [5,5], pointRadius: 3 }
                ]
            },
            options: { 
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { labels: { color: textColor, font: { family: 'JetBrains Mono', weight: 'bold' } } } },
                scales: {
                    y: { grid: { color: gridColor }, ticks: { color: textColor, font: { family: 'JetBrains Mono' } } },
                    x: { grid: { display: false }, ticks: { color: textColor, font: { family: 'JetBrains Mono' } } }
                }
            }
        });
    }

    function copyRef(id, label) { navigator.clipboard.writeText(document.getElementById(id).innerText).then(() => alert(label + " berhasil disalin.")); }
    function copyRefLink(link) { navigator.clipboard.writeText(link).then(() => alert("Link pendaftaran berhasil disalin.")); }

    // ============================================================
    // AUTO-REFRESH ELO dari api_lobby.php setiap 10 detik
    // Memastikan tampilan pangkat & ELO di navbar selalu sinkron
    // tanpa harus reload halaman setelah selesai duel.
    // ============================================================
    function refreshElo() {
        let fd = new FormData();
        fd.append('action', 'dummy_poll'); // Cukup kirim request — lobby API otomatis sync session
        fetch('api_lobby.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                if (d.my_elo !== undefined) {
                    // Update semua elemen ELO di halaman
                    document.querySelectorAll('#elo-display, #elo-header').forEach(el => {
                        el.innerText = d.my_elo;
                    });
                }
            })
            .catch(() => {}); // silent fail
    }
    // Jalankan pertama kali setelah 3 detik, lalu setiap 10 detik
    setTimeout(() => { refreshElo(); setInterval(refreshElo, 10000); }, 3000);

    // ============================================================
    // AUTO-LOGOUT TIMER
    // ============================================================
    let loginDuration = <?= (int)(time() - $_SESSION['login_time']) ?>;
    setInterval(function() {
        loginDuration++;
        if (loginDuration >= 14400) window.location.href = "logout_user.php";
    }, 1000);

    // ============================================================
    // HANDLE PESAN UPDATE PROFIL
    // ============================================================
    <?php if (!empty($pesan_update)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        // Selalu buka section profil agar notifikasi terlihat
        switchSection('profil');
        <?php if ($pesan_update !== 'sukses'): ?>
        // Jika ada error validasi, buka kembali form edit
        toggleEdit('profil');
        <?php endif; ?>
        // Hilangkan notifikasi setelah 5 detik
        setTimeout(() => {
            const notif = document.getElementById('notif-update');
            if (notif) notif.style.opacity = '0';
        }, 5000);
    });
    <?php endif; ?>
</script>
</body>
</html>