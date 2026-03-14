<?php
session_start();
require_once '../../src/includes/config.php';

// PROTEKSI: Pastikan hanya admin yang bisa masuk
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// LOGIKA FILTER & PENCARIAN
$filter_modul = isset($_GET['modul']) ? $conn->real_escape_string($_GET['modul']) : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$where_clause = "WHERE 1=1";
if ($filter_modul) $where_clause .= " AND paket_soal LIKE '%$filter_modul%'";
if ($search) $where_clause .= " AND nama_peserta LIKE '%$search%'";

// 1. Statistik Ringkasan
$total_ujian = $conn->query("SELECT COUNT(*) as total FROM uji_kecermatan $where_clause")->fetch_assoc()['total'];
$res_avg = $conn->query("SELECT AVG(skor_akhir) as rata, AVG(ketelitian) as rata_teliti FROM uji_kecermatan $where_clause");
$data_avg = $res_avg->fetch_assoc();
$top_user = $conn->query("SELECT nama_peserta, skor_akhir FROM uji_kecermatan $where_clause ORDER BY skor_akhir DESC LIMIT 1")->fetch_assoc();

// 2. Ambil List Data
$query_log = "SELECT * FROM uji_kecermatan $where_clause ORDER BY tanggal_ujian DESC LIMIT 50";
$log_result = $conn->query($query_log);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kecermatan | MPA Elite Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --p-blue: #4361ee;
            --p-indigo: #3a0ca3;
            --sidebar-w: 280px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }

        /* Sidebar Style - Seragam dengan Dashboard Utama */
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

        .glass-card { 
            background: white; 
            border-radius: 2rem; 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02); 
        }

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
            <img src="../uploads/mpa2.png" alt="Logo">
            <h5 class="fw-800 mt-3 mb-0" style="letter-spacing: -0.5px; color: #0f172a;">MPA ELITE</h5>
            <small class="text-muted fw-bold" style="font-size: 0.6rem;">MANAGEMENT SYSTEM</small>
        </div>
        <div class="mt-4">
            <a href="dashboard_admin.php" class="sidebar-link">
                <i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard Utama</span>
            </a>
            <hr class="mx-4 my-3 opacity-5">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop me-2"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield me-2 text-info"></i> <span>Manajemen Member</span></a>
            <a href="master_control_tryout.php" class="sidebar-link"><i class="fa-solid fa-brain me-2 text-danger"></i> <span>Pengaturan Soal</span></a>
            <a href="admin_control.php" class="sidebar-link"><i class="fa-solid fa-layer-group me-2 text-warning"></i> <span>Akses Modul</span></a>
            <a href="admin_kecermatan.php" class="sidebar-link active"><i class="fa-solid fa-bolt me-2 text-primary"></i> <span>Monitoring Tes</span></a>
            <a href="skor_siswa.php" class="sidebar-link"><i class="fa-solid fa-chart-line me-2"></i> <span>Hasil Skor</span></a>
            <a href="manage_admin.php" class="sidebar-link"><i class="fa-solid fa-sliders me-2"></i> <span>Pengaturan</span></a>
        </div>
    </aside>

    <div class="main-content">
        <nav class="navbar-top sticky-top d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-white shadow-sm rounded-3 border-0" id="sidebarToggle"><i class="fas fa-align-left text-primary"></i></button>
                <a href="dashboard_admin.php" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-home text-indigo-600"></i>
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-800 small text-dark">Super Administrator</p>
                    <span class="text-success fw-bold" style="font-size: 0.65rem;">● SYSTEM ONLINE</span>
                </div>
                <a href="logout_admin.php" class="btn btn.php
        </div>
    </aside>

    <div class="main-content">
        <nav class="navbar-top sticky-top d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-white shadow-sm rounded-3 border-0" id="sidebarToggle"><i class="fas fa-align-left text-primary"></i></button>
                <a href="dashboard_admin.php" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-home text-indigo-600"></i>
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-800 small text-dark">Super Administrator</p>
                    <span class="text-success fw-bold" style="font-size: 0.65rem;">● SYSTEM ONLINE</span>
                </div>
                <a href="logout_admin.php" class="btn btn-danger rounded-pill px-4 fw-800 btn-sm shadow-sm">Logout</a>
            </div>
        </nav>

        <main class="p-6 lg:p-10">
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Monitoring Kecermatan</h2>
                    <p class="text-slate-500 text-sm">Data pengerjaan real-time dari seluruh Casis.</p>
                </div>
                
                <form class="flex items-center gap-2 w-full md:w-auto">
                    <input type="text" name="search" placeholder="Cari Casis..." value="<?= $search ?>" 
                           class="px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none w-full shadow-sm">
                    <select name="modul" onchange="this.form.submit()" class="px-4 py-2 rounded-xl border border-slate-200 text-sm outline-none shadow-sm">
                        <option value="">Semua Modul</option>
                        <option value="Huruf" <?= $filter_modul == 'Huruf' ? 'selected' : '' ?>>Huruf</option>
                        <option value="Angka" <?= $filter_modul == 'Angka' ? 'selected' : '' ?>>Angka</option>
                        <option value="Simbol" <?= $filter_modul == 'Simbol' ? 'selected' : '' ?>>Simbol</option>
                    </select>
                </form>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="glass-card p-6">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Ujian</p>
                    <p class="text-3xl font-black text-slate-900"><?= $total_ujian ?></p>
                </div>
                <div class="glass-card p-6 border-l-4 border-l-indigo-500">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Avg Skor</p>
                    <p class="text-3xl font-black text-indigo-600"><?= number_format($data_avg['rata'], 0) ?></p>
                </div>
                <div class="glass-card p-6 border-l-4 border-l-emerald-500">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Avg Ketelitian</p>
                    <p class="text-3xl font-black text-emerald-500"><?= number_format($data_avg['rata_teliti'], 1) ?>%</p>
                </div>
                <div class="glass-card p-6 bg-indigo-600">
                    <p class="text-[10px] font-bold text-white/60 uppercase tracking-widest mb-1">Top Performer</p>
                    <p class="text-lg font-black text-white truncate mb-0"><?= $top_user['nama_peserta'] ?? '-' ?></p>
                    <span class="text-[10px] font-bold text-white/80"><?= $top_user['skor_akhir'] ?? 0 ?> POIN</span>
                </div>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-list-ul text-indigo-500"></i> Aktivitas Terbaru
                    </h3>
                    <button onclick="location.reload()" class="text-[10px] font-black text-slate-400 hover:text-indigo-600 transition tracking-widest">
                        <i class="fas fa-sync-alt mr-1"></i> REFRESH DATA
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <tr>
                                <th class="p-4">Casis</th>
                                <th>Modul</th>
                                <th class="text-center">B</th>
                                <th>Ketelitian</th>
                                <th class="text-center">Skor Akhir</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php if($log_result->num_rows > 0): ?>
                                <?php while($row = $log_result->fetch_assoc()): ?>
                                <tr>
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center text-[10px] font-black text-indigo-600 uppercase">
                                                <?= substr($row['nama_peserta'], 0, 2) ?>
                                            </div>
                                            <span class="fw-bold text-slate-700"><?= htmlspecialchars($row['nama_peserta']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="px-2 py-1 rounded-lg text-[9px] font-black bg-slate-100 text-slate-500 uppercase italic">
                                            <?= $row['paket_soal'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center font-bold text-slate-600"><?= $row['total_benar'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-emerald-500" style="width: <?= $row['ketelitian'] ?>%"></div>
                                            </div>
                                            <span class="font-bold text-emerald-600" style="font-size: 10px;"><?= $row['ketelitian'] ?>%</span>
                                        </div>
                                    </td>
                                    <td class="text-center font-black text-indigo-600 text-base"><?= $row['skor_akhir'] ?></td>
                                    <td class="text-slate-400 text-[10px] font-bold uppercase">
                                        <?= date('d M Y', strtotime($row['tanggal_ujian'])) ?><br>
                                        <span class="text-slate-300 font-normal"><?= date('H:i', strtotime($row['tanggal_ujian'])) ?> WIB</span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-muted italic">Belum ada data pengerjaan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("sidebarToggle").addEventListener("click", () => {
            document.getElementById("sidebar").classList.toggle("active");
        });
    </script>
</body>
</html>