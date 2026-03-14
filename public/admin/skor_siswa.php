<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Skor | MPA Elite Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --p-blue: #4361ee;
            --p-indigo: #3a0ca3;
            --sidebar-w: 280px;
            --brand-gold: #c5a059;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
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

        /* Pro Card Customization */
        .pro-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 2rem;
            padding: 24px;
            transition: all 0.4s;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }
        .pro-card:hover {
            transform: translateY(-5px);
            border-color: var(--brand-gold);
            background: #ffffff;
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 40px 0 25px 0;
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 2px;
        }
        .section-label::after { content: ""; flex: 1; height: 1px; background: #e2e8f0; }

        .action-link {
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 10px;
            text-align: center;
            background: #f8fafc;
            color: #475569;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: 0.2s;
        }
        .action-link:hover {
            background: var(--p-blue);
            color: white;
            border-color: var(--p-blue);
        }
        .full-width { grid-column: span 2; background: #fffbeb; color: #92400e; border-color: #fde68a; }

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
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard Utama</span></a>
            <hr class="mx-4 my-3 opacity-5">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop me-2"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield me-2 text-info"></i> <span>Manajemen Member</span></a>
            <a href="skor_siswa.php" class="sidebar-link active"><i class="fa-solid fa-chart-line me-2 text-success"></i> <span>Hasil Skor</span></a>
            <a href="master_control_tryout.php" class="sidebar-link"><i class="fa-solid fa-brain me-2 text-danger"></i> <span>Pengaturan Soal</span></a>
            <a href="admin_control.php" class="sidebar-link"><i class="fa-solid fa-layer-group me-2 text-warning"></i> <span>Akses Modul</span></a>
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
                    <p class="mb-0 fw-800 small text-dark">Master Administrator</p>
                    <span class="text-indigo-600 fw-bold" style="font-size: 0.65rem;">● SYSTEM ONLINE</span>
                </div>
                <a href="logout_admin.php" class="btn btn-danger rounded-pill px-4 fw-800 btn-sm shadow-sm">Logout</a>
            </div>
        </nav>

        <div class="container-fluid p-4 p-lg-5">
            <div class="mb-10">
                <h2 class="text-3xl font-black text-slate-900 tracking-tight uppercase">Dashboard <span class="text-indigo-600">Evaluasi</span></h2>
                <p class="text-slate-500 text-sm mt-1">Akses data hasil ujian siswa secara sistematis berdasarkan kategori modul.</p>
            </div>

            <div class="section-label">Modul Akademik</div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <?php
                $akademik = [
                    "Pengetahuan Umum" => ["icon" => "fa-globe", "color" => "indigo", "data" => [
                        "hasil_pengetahuan_umum" => "Paket 1", "hasil_pengetahuan_umum_paket2" => "Paket 2",
                        "hasil_pengetahuan_umum_paket3" => "Paket 3", "hasil_pengetahuan_umum_paket4" => "Paket 4",
                        "hasil_pengetahuan_umum_paket5" => "Tryout"
                    ]],
                    "Matematika" => ["icon" => "fa-calculator", "color" => "blue", "data" => [
                        "hasil_matematika" => "Paket 1", "hasil_matematika_paket2" => "Paket 2",
                        "hasil_matematika_paket3" => "Paket 3", "hasil_matematika_paket4" => "Paket 4",
                        "hasil_matematika_paket5" => "Tryout"
                    ]],
                    "Wawasan Kebangsaan" => ["icon" => "fa-landmark", "color" => "red", "data" => [
                        "hasil_wawasan_kebangsaan" => "Paket 1", "hasil_wawasan_kebangsaan_paket2" => "Paket 2",
                        "hasil_wawasan_kebangsaan_paket3" => "Paket 3", "hasil_wawasan_kebangsaan_paket4" => "Paket 4",
                        "hasil_wawasan_kebangsaan_paket5" => "Tryout"
                    ]],
                    "Bahasa Inggris" => ["icon" => "fa-language", "color" => "teal", "data" => [
                        "hasil_bahasa_inggris" => "Paket 1", "hasil_bahasa_inggris_paket2" => "Paket 2",
                        "hasil_bahasa_inggris_paket3" => "Paket 3", "hasil_bahasa_inggris_paket4" => "Paket 4",
                        "hasil_bahasa_inggris_paket5" => "Tryout"
                    ]]
                ];

                foreach ($akademik as $kat => $info) {
                    echo "<div class='pro-card'>";
                    echo "<div class='w-12 h-12 rounded-xl bg-{$info['color']}-50 text-{$info['color']}-600 flex items-center justify-center mb-4 border border-{$info['color']}-100'><i class='fas {$info['icon']} text-xl'></i></div>";
                    echo "<h3 class='font-extrabold text-slate-800 mb-4 text-sm uppercase'>$kat</h3>";
                    echo "<div class='grid grid-cols-2 gap-2'>";
                    foreach ($info['data'] as $tbl => $name) {
                        $class = ($name == "Tryout") ? "full-width" : "";
                        echo "<a href='hasil_kategori.php?table=$tbl' class='action-link $class'>$name</a>";
                    }
                    echo "</div></div>";
                }
                ?>
            </div>

            <div class="section-label">Modul Psikologi</div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $psikologi = [
                    "Kecerdasan" => ["icon" => "fa-brain", "color" => "purple", "data" => [
                        "hasil_kecerdasan" => "Paket 1", "hasil_kecerdasan_paket2" => "Paket 2", "hasil_kecerdasan_paket3" => "Paket 3"
                    ]],
                    "Kepribadian" => ["icon" => "fa-user-check", "color" => "emerald", "data" => [
                        "hasil_kepribadian" => "Paket 1", "hasil_kepribadian_paket2" => "Paket 2", "hasil_kepribadian_paket3" => "Paket 3"
                    ]],
                    "Kecermatan" => ["icon" => "fa-bullseye", "color" => "rose", "data" => [
                        "hasil_kecermatan" => "Paket 1", "hasil_kecermatan_paket2" => "Paket 2", "hasil_kecermatan_paket3" => "Paket 3"
                    ]]
                ];

                foreach ($psikologi as $kat => $info) {
                    echo "<div class='pro-card'>";
                    echo "<div class='w-12 h-12 rounded-xl bg-{$info['color']}-50 text-{$info['color']}-600 flex items-center justify-center mb-4 border border-{$info['color']}-100'><i class='fas {$info['icon']} text-xl'></i></div>";
                    echo "<h3 class='font-extrabold text-slate-800 mb-4 text-sm uppercase'>$kat</h3>";
                    echo "<div class='grid grid-cols-2 gap-2'>";
                    foreach ($info['data'] as $tbl => $name) {
                        echo "<a href='hasil_kategori.php?table=$tbl' class='action-link'>$name</a>";
                    }
                    echo "</div></div>";
                }
                ?>
            </div>

            <footer class="mt-20 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] opacity-60">
                    MPA ELITE &bull; SYSTEM EVALUASI &bull; 2026
                </p>
            </footer>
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