<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config.php";

// 1. Parameter Navigasi
$type = isset($_GET['type']) ? $_GET['type'] : 'main'; 
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'index'; 

// 2. Konfigurasi Subjek & Pemetaan Tabel
$subject_map = [
    'wk' => ['name' => 'Wawasan Kebangsaan', 'table' => 'soal_wawasan_kebangsaan_baru', 'file' => 'manage_soal_wawasan_kebangsaan', 'icon' => 'fa-shield-halved'],
    'bi' => ['name' => 'Bahasa Inggris', 'table' => 'bahasa_inggris', 'file' => 'manage_soal_bahasa_inggris', 'icon' => 'fa-language'],
    'mtk' => ['name' => 'Matematika', 'table' => 'soal_matematika_baru', 'file' => 'manage_soal_matematika', 'icon' => 'fa-calculator'],
    'pu' => ['name' => 'Pengetahuan Umum', 'table' => 'soal_pengetahuan_umum', 'file' => 'manage_soal_pengetahuan_umum', 'icon' => 'fa-globe-asia'],
    'kecerdasan' => ['name' => 'Kecerdasan', 'table' => 'soal_kecerdasan', 'file' => 'manage_soal_kecerdasan', 'icon' => 'fa-brain']
];

function getSoalCount($conn, $table) {
    if (!$table) return 0;
    $res = $conn->query("SELECT COUNT(*) as total FROM $table");
    return $res ? $res->fetch_assoc()['total'] : 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Control Tryout | MPA Elite Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --p-blue: #4361ee;
            --p-indigo: #3a0ca3;
            --sidebar-w: 280px;
            --luxury-gold: #D4AF37;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9; /* Light Gray Background */
            color: #1e293b;
        }

        /* Sidebar Style - Matching Dashboard */
        .sidebar {
            width: var(--sidebar-w);
            background: #ffffff;
            min-height: 100vh;
            position: fixed;
            z-index: 1050;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid rgba(0,0,0,0.05);
        }

        .sidebar-brand { padding: 2.5rem 1.5rem; text-align: center; }
        .sidebar-brand img { width: 110px; border-radius: 12px; }

        .sidebar-link {
            color: #64748b;
            padding: 0.9rem 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            margin: 0.3rem 1.2rem;
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(135deg, var(--p-blue), var(--p-indigo));
            color: #ffffff !important;
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        /* Main Content Area */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; transition: 0.4s; }
        
        .navbar-top {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            padding: 1rem 2.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }

        /* Premium Glass Card (Light Version) */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            transition: all 0.4s;
        }
        .glass-card:hover {
            border-color: var(--luxury-gold);
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.1);
        }

        .text-gold { color: var(--luxury-gold); }
        .bg-gold-light { background-color: rgba(212, 175, 55, 0.1); }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body class="antialiased">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="uploads/mpa2.png" alt="Logo">
            <h5 class="fw-800 mt-3 mb-0" style="letter-spacing: -0.5px; color: #0f172a;">MPA ELITE</h5>
            <small class="text-muted fw-bold" style="font-size: 0.6rem;">MANAGEMENT SYSTEM</small>
        </div>
        <div class="mt-4">
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard Utama</span></a>
            <hr class="mx-4 my-3 opacity-5">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop me-2"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield me-2 text-info"></i> <span>Manajemen Member</span></a>
            <a href="master_control_tryout.php" class="sidebar-link active"><i class="fa-solid fa-brain me-2 text-danger"></i> <span>Pengaturan Soal</span></a>
            <a href="admin_control.php" class="sidebar-link"><i class="fa-solid fa-layer-group me-2 text-warning"></i> <span>Akses Modul</span></a>
            <a href="skor_siswa.php" class="sidebar-link"><i class="fa-solid fa-chart-line me-2"></i> <span>Hasil Skor</span></a>
            <a href="manage_admin.php" class="sidebar-link"><i class="fa-solid fa-sliders me-2"></i> <span>Pengaturan</span></a>
        </div>
    </aside>

    <div class="main-content">
        <nav class="navbar-top sticky-top d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-white shadow-sm rounded-3 border-0" id="sidebarToggle"><i class="fas fa-align-left text-primary"></i></button>
                <?php 
                    if ($subject != 'index') $back_url = "master_control_tryout.php?type=$type";
                    elseif ($type != 'main') $back_url = "master_control_tryout.php";
                    else $back_url = "dashboard_admin.php";
                ?>
                <a href="<?= $back_url ?>" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-home text-indigo-600"></i>
                </a>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-800 small text-dark">Master Administrator</p>
                    <span class="text-indigo-600 fw-bold" style="font-size: 0.65rem;">● SYSTEM CONSOLE</span>
                </div>
                <a href="logout_admin.php" class="btn btn-danger rounded-pill px-4 fw-800 btn-sm shadow-sm">Logout</a>
            </div>
        </nav>

        <div class="container-fluid p-4 p-lg-5">
            
            <?php if ($type == 'main'): ?>
                <div class="text-center mt-4 mb-12">
                    <div class="inline-flex items-center gap-2 bg-gold-light px-3 py-1 rounded-full mb-3">
                        <span class="w-2 h-2 bg-gold rounded-full"></span>
                        <span class="text-[10px] font-black text-gold uppercase tracking-widest">Master Database</span>
                    </div>
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight uppercase">Bank Soal <span class="text-indigo-600">Try Out</span></h2>
                    <p class="text-slate-500 text-sm mt-2">Pilih kategori utama untuk mengelola distribusi soal ujian.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <div onclick="location.href='?type=akademik'" class="glass-card rounded-[3rem] p-12 flex flex-col items-center text-center cursor-pointer group">
                        <div class="w-20 h-20 bg-indigo-50 rounded-3xl flex items-center justify-center mb-6 border border-indigo-100 group-hover:bg-indigo-600 transition-all duration-500">
                            <i class="fas fa-graduation-cap text-3xl text-indigo-600 group-hover:text-white"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 mb-2">AKADEMIK</h3>
                        <p class="text-slate-500 text-sm">Manajemen PU, WK, MTK, & B. Inggris</p>
                    </div>
                    <div onclick="location.href='?type=psikologi'" class="glass-card rounded-[3rem] p-12 flex flex-col items-center text-center cursor-pointer group">
                        <div class="w-20 h-20 bg-rose-50 rounded-3xl flex items-center justify-center mb-6 border border-rose-100 group-hover:bg-rose-600 transition-all duration-500">
                            <i class="fas fa-brain text-3xl text-rose-600 group-hover:text-white"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 mb-2">PSIKOLOGI</h3>
                        <p class="text-slate-500 text-sm">Manajemen Kecerdasan & Psikologi Utama</p>
                    </div>
                </div>

            <?php elseif ($subject == 'index'): ?>
                <div class="max-w-5xl mx-auto">
                    <div class="mb-10 flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-slate-900 uppercase">Sub Modul <span class="text-indigo-600"><?= $type ?></span></h3>
                            <p class="text-slate-500 text-sm">Pilih mata uji untuk mengakses bank soal paket.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php 
                        $subjects = ($type == 'akademik') ? ['pu', 'wk', 'bi', 'mtk'] : ['kecerdasan']; 
                        foreach ($subjects as $s_id):
                            $s_info = $subject_map[$s_id];
                        ?>
                        <div onclick="location.href='?type=<?= $type ?>&subject=<?= $s_id ?>'" class="glass-card rounded-[2rem] p-6 flex items-center gap-6 cursor-pointer group">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center border border-slate-100 group-hover:bg-white transition-all">
                                <i class="fas <?= $s_info['icon'] ?> text-2xl text-gold"></i>
                            </div>
                            <div class="flex-grow">
                                <h5 class="text-lg font-extrabold text-slate-800 mb-1 uppercase"><?= $s_info['name'] ?></h5>
                                <span class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Database Access</span>
                            </div>
                            <div class="h-10 w-10 rounded-full flex items-center justify-center bg-slate-50 group-hover:bg-indigo-600 group-hover:text-white transition-all text-slate-300">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php else: 
                $s_info = $subject_map[$subject];
            ?>
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-white rounded-[2rem] shadow-sm flex items-center justify-center mb-4 mx-auto border border-gold/20">
                        <i class="fas <?= $s_info['icon'] ?> text-3xl text-gold"></i>
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 mb-2 uppercase italic">Bank Soal <span class="text-indigo-600"><?= $s_info['name'] ?></span></h3>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Kelola Paket Ujian 1 - 5</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                    <?php 
                    for ($i = 1; $i <= 5; $i++):
                        $suffix = ($i == 1) ? "" : "_paket$i";
                        $target_table = $s_info['table'] . $suffix;
                        $manage_link = $s_info['file'] . $suffix . ".php";
                        $count = getSoalCount($conn, $target_table);
                    ?>
                    <div onclick="location.href='<?= $manage_link ?>'" class="glass-card rounded-[2.5rem] p-8 flex flex-col items-center text-center cursor-pointer group relative">
                        <div class="text-indigo-600/10 font-black text-7xl absolute top-4 right-6 group-hover:text-gold/20 transition-all font-mono"><?= $i ?></div>
                        
                        <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4 border border-indigo-100">
                            <i class="fas fa-folder-open text-indigo-600"></i>
                        </div>
                        
                        <h6 class="text-lg font-black text-slate-800 mb-4">PAKET SOAL <?= $i ?></h6>
                        
                        <div class="bg-indigo-600 px-5 py-2 rounded-2xl shadow-lg shadow-indigo-100 mb-6">
                            <span class="text-xs font-black text-white uppercase"><?= $count ?> Soal</span>
                        </div>
                        
                        <span class="text-[10px] font-black tracking-widest text-slate-400 group-hover:text-indigo-600 uppercase transition-all">Kelola Database <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <div class="mt-20 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] opacity-60">
                    MPA ELITE &bull; MANAGEMENT SYSTEM &bull; 2026
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("sidebarToggle").addEventListener("click", () => {
            document.getElementById("sidebar").classList.toggle("active");
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>