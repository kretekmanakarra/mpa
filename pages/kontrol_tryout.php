<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$host = 'localhost';
$user = 'mpan1697_cat_simulation';
$password = 'Mamuju01@';
$database = 'mpan1697_cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ==========================================
// 1. AUTO SETUP TABEL (KATEGORI & MODUL)
// ==========================================
$conn->query("CREATE TABLE IF NOT EXISTS kategori_menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_menu VARCHAR(100) UNIQUE,
    nama_menu VARCHAR(100)
)");

$cek_kat = $conn->query("SELECT COUNT(*) as count FROM kategori_menu")->fetch_assoc();
if($cek_kat['count'] == 0) {
    $default_menus = ['TryOut Tamtama', 'TryOut Psikologi Bintara', 'MODUL KECERDASAN', 'MODUL KEPRIBADIAN', 'MODUL KECERMATAN', 'Pengetahuan Umum', 'Wawasan Kebangsaan', 'Matematika', 'Bahasa Inggris', 'Mode Belajar', 'PassHand'];
    $stmt_insert = $conn->prepare("INSERT INTO kategori_menu (kode_menu, nama_menu) VALUES (?, ?)");
    foreach($default_menus as $menu) {
        $stmt_insert->bind_param("ss", $menu, $menu);
        $stmt_insert->execute();
    }
}

$conn->query("CREATE TABLE IF NOT EXISTS modul_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_modul VARCHAR(50) NOT NULL,
    file_name VARCHAR(50) NOT NULL,
    is_active TINYINT(1) DEFAULT 1
)");

$cek_modul = $conn->query("SELECT COUNT(*) as count FROM modul_settings")->fetch_assoc();
if ($cek_modul['count'] == 0) {
    $conn->query("INSERT INTO modul_settings (nama_modul, file_name, is_active) VALUES 
        ('Kecermatan Huruf', 'kecermatan.php', 1),
        ('Kecermatan Simbol', 'kecermatan_simbol_pro.php', 1),
        ('Kecermatan Angka', 'kecermatan_angka_pro.php', 1)");
}

// ==========================================
// 2. LOGIKA OTOMATISASI JADWAL MINGGUAN
// ==========================================
$hari_ini = date('l'); 
$jam_sekarang = date('H:i:s');

$conn->query("UPDATE kontrol_card SET status = 1 WHERE hari_aktif = '$hari_ini' AND '$jam_sekarang' >= jam_mulai AND '$jam_sekarang' <= jam_selesai");
$conn->query("UPDATE kontrol_card SET status = 0 WHERE (hari_aktif = '$hari_ini' AND '$jam_sekarang' > jam_selesai) OR (hari_aktif != '$hari_ini' AND hari_aktif IS NOT NULL)");


// ==========================================
// 3. PROSES BULK UPDATE (SATU KALI SAVE)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_all'])) {
    
    if (isset($_POST['jadwal'])) {
        $stmt_jadwal = $conn->prepare("UPDATE kontrol_card SET nama_card = ?, hari_aktif = ?, jam_mulai = ?, jam_selesai = ?, status = ? WHERE id = ?");
        foreach ($_POST['jadwal'] as $id => $data) {
            $nama_card = $data['nama_card'];
            $hari_aktif = !empty($data['hari_aktif']) ? $data['hari_aktif'] : NULL;
            $jam_mulai = !empty($data['jam_mulai']) ? $data['jam_mulai'] : NULL;
            $jam_selesai = !empty($data['jam_selesai']) ? $data['jam_selesai'] : NULL;
            $status = isset($_POST['jadwal_status'][$id]) ? 1 : 0;
            
            $stmt_jadwal->bind_param('ssssii', $nama_card, $hari_aktif, $jam_mulai, $jam_selesai, $status, $id);
            $stmt_jadwal->execute();
        }
    }

    if (isset($_POST['kategori'])) {
        $stmt_kat = $conn->prepare("UPDATE kategori_menu SET nama_menu = ? WHERE id = ?");
        foreach ($_POST['kategori'] as $id => $data) {
            $stmt_kat->bind_param('si', $data['nama_menu'], $id);
            $stmt_kat->execute();
        }
    }

    $conn->query("UPDATE modul_settings SET is_active = 0"); 
    if (isset($_POST['modul_active'])) {
        $stmt_modul = $conn->prepare("UPDATE modul_settings SET is_active = 1 WHERE id = ?");
        foreach ($_POST['modul_active'] as $id => $val) {
            $stmt_modul->bind_param('i', $id);
            $stmt_modul->execute();
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?msg=success");
    exit();
}

// ==========================================
// 4. AMBIL DATA UNTUK DITAMPILKAN
// ==========================================
$result_card = $conn->query("SELECT * FROM kontrol_card ORDER BY status DESC, id ASC");
$result_kat = $conn->query("SELECT * FROM kategori_menu ORDER BY id ASC");
$result_modul = $conn->query("SELECT * FROM modul_settings ORDER BY is_active DESC, nama_modul ASC");

$daftar_hari = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Control Engine | MPA Elite Admin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root { --sidebar-w: 280px; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; overflow-x: hidden; }

        /* Sidebar Styling */
        .sidebar { width: var(--sidebar-w); background: #ffffff; min-height: 100vh; position: fixed; z-index: 50; transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1); border-right: 1px solid rgba(226, 232, 240, 0.8); }
        .sidebar-link { color: #64748b; padding: 0.85rem 1.5rem; display: flex; align-items: center; margin: 0.4rem 1.2rem; border-radius: 14px; font-weight: 600; font-size: 0.875rem; transition: all 0.3s ease; }
        .sidebar-link:hover { background: #f1f5f9; color: #0f172a; }
        .sidebar-link.active { background: #eff6ff; color: #2563eb; font-weight: 700; box-shadow: inset 3px 0 0 #2563eb; }
        
        /* Main Content & Navbar */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; padding-bottom: 120px; transition: margin 0.4s; }
        .navbar-glass { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(226, 232, 240, 0.8); position: sticky; top: 0; z-index: 40; }
        
        /* Tabs Styling */
        .tab-menu { display: flex; gap: 0.5rem; background: #e2e8f0; padding: 0.35rem; border-radius: 16px; width: max-content; margin-bottom: 2rem; }
        .tab-btn { padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 700; font-size: 0.875rem; color: #64748b; transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
        .tab-btn:hover:not(.active) { color: #334155; }
        .tab-btn.active { background: #ffffff; color: #2563eb; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        /* Premium Card UI */
        .card-pro { background: #ffffff; border-radius: 24px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.03); overflow: hidden; transition: box-shadow 0.3s ease; }
        .card-pro:hover { box-shadow: 0 10px 30px -4px rgba(15, 23, 42, 0.06); }
        .card-header-pro { background: rgba(248, 250, 252, 0.5); border-bottom: 1px solid rgba(226, 232, 240, 0.8); padding: 1.5rem; }

        /* Table & Inputs */
        .table-row-hover { transition: background-color 0.2s ease; border-bottom: 1px solid #f1f5f9; }
        .table-row-hover:hover { background-color: #f8fafc; }
        
        .input-elegant { background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 0.6rem 1rem; font-size: 0.875rem; font-weight: 600; color: #1e293b; width: 100%; transition: all 0.25s ease; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02); }
        .input-elegant:focus { background: #ffffff; border-color: #3b82f6; outline: none; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        
        .input-group-schedule { display: flex; gap: 0.5rem; background: #f8fafc; padding: 0.4rem; border-radius: 14px; border: 1px solid #e2e8f0; }
        .input-schedule-item { background: transparent; border: none; font-size: 0.8rem; font-weight: 600; color: #475569; padding: 0.4rem 0.5rem; width: 100%; outline: none; border-radius: 8px; transition: background 0.2s; }
        .input-schedule-item:focus { background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }

        /* Custom Modern Toggle (iOS Style) */
        .toggle-checkbox:checked { right: 0; border-color: #10b981; }
        .toggle-checkbox:checked + .toggle-label { background-color: #10b981; }
        .toggle-checkbox:checked + .toggle-label:after { transform: translateX(100%); border-color: white; }
        .toggle-label { width: 48px; height: 26px; background-color: #e2e8f0; border-radius: 9999px; position: relative; cursor: pointer; transition: background-color .3s; box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
        .toggle-label:after { content: ''; position: absolute; top: 2px; left: 2px; width: 22px; height: 22px; background-color: white; border-radius: 50%; transition: transform .3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 2px 4px rgba(0,0,0,0.15); }

        /* Floating Save Dock */
        .save-dock { position: fixed; bottom: 30px; left: calc(var(--sidebar-w) + 40px); right: 40px; background: rgba(15, 23, 42, 0.9); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); padding: 1.25rem 2rem; border-radius: 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); z-index: 100; transition: all 0.4s ease; }
        .btn-glow { position: relative; }
        .btn-glow::after { content: ''; position: absolute; inset: -4px; background: inherit; border-radius: inherit; filter: blur(12px); opacity: 0.4; z-index: -1; transition: opacity 0.3s; }
        .btn-glow:hover::after { opacity: 0.7; }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .save-dock { left: 20px; right: 20px; bottom: 20px; flex-direction: column; gap: 15px; text-align: center; border-radius: 20px; padding: 1.5rem; }
            .tab-menu { width: 100%; overflow-x: auto; flex-wrap: nowrap; }
            .tab-btn { white-space: nowrap; }
        }
    </style>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <div class="py-10 text-center">
            <img src="uploads/mpa2.png" alt="Logo" class="w-24 mx-auto rounded-2xl shadow-sm mb-4">
            <h5 class="font-extrabold text-slate-900 tracking-tight text-lg mb-0">MPA ELITE</h5>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Admin Portal</span>
        </div>
        <div class="flex flex-col space-y-1 mt-2">
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-grid-2 me-3 text-lg opacity-70"></i> Dashboard Utama</a>
            <div class="mx-6 my-4 border-t border-slate-100"></div>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-users me-3 text-lg opacity-70"></i> Manajemen Casis</a>
            <a href="master_control_tryout.php" class="sidebar-link"><i class="fa-solid fa-brain me-3 text-lg opacity-70"></i> Bank Soal</a>
            <a href="kontrol_tryout.php" class="sidebar-link active"><i class="fa-solid fa-sliders me-3 text-lg"></i> Master Control</a>
            <a href="admin_kecermatan.php" class="sidebar-link"><i class="fa-solid fa-desktop me-3 text-lg opacity-70"></i> Live Monitoring</a>
            <a href="manage_admin.php" class="sidebar-link"><i class="fa-solid fa-gear me-3 text-lg opacity-70"></i> Pengaturan</a>
        </div>
    </aside>

    <div class="main-content">
        <nav class="navbar-glass px-6 py-4 flex justify-between items-center">
            <button id="sidebarToggle" class="lg:hidden text-slate-500 hover:text-slate-800 focus:outline-none">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
            <div class="hidden lg:block"></div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-800 mb-0 leading-none">Super Admin</p>
                    <span class="text-[10px] font-bold text-emerald-500 flex items-center justify-end gap-1 mt-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> System Online
                    </span>
                </div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold shadow-md">
                    SA
                </div>
            </div>
        </nav>

        <div class="p-6 lg:p-10 max-w-7xl mx-auto">
            
            <div class="mb-8">
                <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-2">Master Control Engine</h1>
                <p class="text-slate-500 font-medium">Pilih menu di bawah ini untuk mengonfigurasi operasional sistem CAT.</p>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="bg-emerald-50/80 backdrop-blur-sm border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-4 mb-8 shadow-sm">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm mb-0.5">Konfigurasi Tersimpan!</h4>
                        <p class="text-xs text-emerald-600/80 mb-0">Semua perubahan pada jadwal, kategori, dan modul telah berhasil diperbarui ke database.</p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="tab-menu shadow-sm">
                <button onclick="openTab('tab-jadwal')" class="tab-btn active" id="btn-tab-jadwal">
                    <i class="fa-solid fa-calendar-day"></i> Jadwal & Status Card
                </button>
                <button onclick="openTab('tab-modul')" class="tab-btn" id="btn-tab-modul">
                    <i class="fa-solid fa-unlock-keyhole"></i> Akses Modul Siswa
                </button>
                <button onclick="openTab('tab-ui')" class="tab-btn" id="btn-tab-ui">
                    <i class="fa-solid fa-language"></i> Penamaan Label UI
                </button>
            </div>

            <form method="POST" action="" id="masterForm">
                <input type="hidden" name="save_all" value="1">

                <div id="tab-jadwal" class="tab-content active">
                    <div class="card-pro mb-8">
                        <div class="card-header-pro flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl shadow-inner">
                                <i class="fa-solid fa-calendar-day"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-lg">Penjadwalan & Status Tryout</h3>
                                <p class="text-xs text-slate-500 font-medium mt-0.5">Automatisasi akses berdasarkan hari dan jam, atau override secara manual.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200">
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest w-[35%]">Identitas Card</th>
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest w-[45%]">Konfigurasi Jadwal (Hari & Jam)</th>
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest text-center w-[20%]">Status Akses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result_card->fetch_assoc()): 
                                        $id = $row['id'];
                                        $isActive = $row['status'];
                                    ?>
                                    <tr class="table-row-hover">
                                        <td class="py-5 px-6">
                                            <div class="flex items-center gap-3">
                                                <span class="text-xs font-mono text-slate-400 bg-slate-100 px-2 py-1 rounded-md">#<?= str_pad($id, 2, '0', STR_PAD_LEFT) ?></span>
                                                <input type="text" name="jadwal[<?= $id ?>][nama_card]" value="<?= htmlspecialchars($row['nama_card']); ?>" class="input-elegant">
                                            </div>
                                        </td>
                                        <td class="py-5 px-6">
                                            <div class="input-group-schedule">
                                                <select name="jadwal[<?= $id ?>][hari_aktif]" class="input-schedule-item border-r border-slate-200">
                                                    <option value="">-- Manual Override --</option>
                                                    <?php foreach($daftar_hari as $eng => $indo): ?>
                                                        <option value="<?= $eng ?>" <?= $row['hari_aktif'] == $eng ? 'selected' : '' ?>><?= $indo ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="flex items-center px-2 text-slate-300"><i class="fa-regular fa-clock text-xs"></i></div>
                                                <input type="time" name="jadwal[<?= $id ?>][jam_mulai]" value="<?= $row['jam_mulai']; ?>" class="input-schedule-item text-center">
                                                <span class="flex items-center text-slate-300 text-xs">-</span>
                                                <input type="time" name="jadwal[<?= $id ?>][jam_selesai]" value="<?= $row['jam_selesai']; ?>" class="input-schedule-item text-center">
                                            </div>
                                        </td>
                                        <td class="py-5 px-6">
                                            <div class="flex justify-center items-center gap-3">
                                                <span class="text-[10px] font-black <?= $isActive ? 'text-emerald-500' : 'text-slate-400' ?> uppercase tracking-wider w-8 text-right">
                                                    <?= $isActive ? 'Live' : 'Off' ?>
                                                </span>
                                                <div class="relative inline-block w-12 mr-2 align-middle select-none">
                                                    <input type="checkbox" name="jadwal_status[<?= $id ?>]" id="jadwal_<?= $id ?>" class="hidden toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" <?= $isActive ? 'checked' : '' ?>>
                                                    <label for="jadwal_<?= $id ?>" class="toggle-label block overflow-hidden h-6 rounded-full bg-slate-300 cursor-pointer"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-modul" class="tab-content">
                    <div class="card-pro mb-8">
                        <div class="card-header-pro flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500 text-xl shadow-inner">
                                <i class="fa-solid fa-unlock-keyhole"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-lg">Visibilitas Modul Pembelajaran</h3>
                                <p class="text-xs text-slate-500 font-medium mt-0.5">Kontrol kemunculan modul secara global di beranda siswa.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200">
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Informasi Modul & File</th>
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest text-right">Aksi Global</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row_m = $result_modul->fetch_assoc()): 
                                        $id_m = $row_m['id'];
                                        $isActive_m = $row_m['is_active'];
                                    ?>
                                    <tr class="table-row-hover">
                                        <td class="py-5 px-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-xl flex items-center justify-center <?= $isActive_m ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-100 text-slate-400' ?> shadow-sm">
                                                    <i class="fa-solid fa-cube"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-base text-slate-800"><?= htmlspecialchars($row_m['nama_modul']); ?></div>
                                                    <div class="text-[11px] text-slate-500 font-mono mt-1 flex items-center gap-1.5"><i class="fa-regular fa-file-code"></i> <?= $row_m['file_name']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-5 px-6 text-right">
                                            <div class="inline-block relative w-12 align-middle select-none">
                                                <input type="checkbox" name="modul_active[<?= $id_m ?>]" id="modul_<?= $id_m ?>" class="hidden toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" <?= $isActive_m ? 'checked' : '' ?>>
                                                <label for="modul_<?= $id_m ?>" class="toggle-label block overflow-hidden h-6 rounded-full bg-slate-300 cursor-pointer m-0"></label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-ui" class="tab-content">
                    <div class="card-pro mb-8">
                        <div class="card-header-pro flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500 text-xl shadow-inner">
                                <i class="fa-solid fa-language"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-lg">Label Antarmuka (UI) Kategori</h3>
                                <p class="text-xs text-slate-500 font-medium mt-0.5">Ubah teks pada tombol menu utama yang terlihat di akun Casis.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200">
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest w-[40%]">Kode Sistem Identifikasi</th>
                                        <th class="py-4 px-6 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest w-[60%]">Nama Tampilan Publik Baru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row_k = $result_kat->fetch_assoc()): 
                                        $id_k = $row_k['id'];
                                    ?>
                                    <tr class="table-row-hover">
                                        <td class="py-5 px-6 border-r border-slate-100">
                                            <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200 flex items-center w-max gap-2">
                                                <i class="fa-solid fa-tag text-slate-400 text-[10px]"></i> <?= $row_k['kode_menu']; ?>
                                            </span>
                                        </td>
                                        <td class="py-5 px-6">
                                            <input type="text" name="kategori[<?= $id_k ?>][nama_menu]" value="<?= htmlspecialchars($row_k['nama_menu']); ?>" class="input-elegant text-indigo-700 font-bold">
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="save-dock">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white/80">
                            <i class="fa-solid fa-server"></i>
                        </div>
                        <div class="text-left hidden sm:block">
                            <h4 class="text-sm font-bold text-white mb-0 tracking-wide">Ready to Deploy</h4>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5 mb-0">Perubahan dari semua tab akan disimpan secara serentak.</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-glow bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-400 hover:to-indigo-400 text-white font-bold py-3 px-8 rounded-xl flex items-center gap-3 transition-all transform hover:-translate-y-0.5 border border-white/20">
                        <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
                        <span class="tracking-wide">SIMPAN KONFIGURASI</span>
                    </button>
                </div>
                
            </form>
        </div>
    </div>

    <script>
        // Tab Navigation Logic
        function openTab(tabId) {
            // Hide all contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            // Remove active state from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected content and activate button
            document.getElementById(tabId).classList.add('active');
            document.getElementById('btn-' + tabId).classList.add('active');
        }

        // Sidebar Toggle for Mobile
        document.getElementById("sidebarToggle").addEventListener("click", () => {
            document.getElementById("sidebar").classList.toggle("-translate-x-full");
        });
        
        // Auto-hide alert after 4 seconds
        setTimeout(() => {
            const alert = document.querySelector('.bg-emerald-50\\/80');
            if(alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 4000);
    </script>
</body>
</html>