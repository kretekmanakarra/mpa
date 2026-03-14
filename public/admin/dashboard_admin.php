<?php   
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require_once '../../src/includes/config.php';

// Data Siswa Online (1 jam terakhir)
$limit_time = date("Y-m-d H:i:s", strtotime("-1 hour"));
$query = "SELECT * FROM users WHERE last_activity >= '$limit_time'";
$result = mysqli_query($conn, $query);

// Ambil jumlah total casis dari tabel users
$query_total = "SELECT COUNT(*) AS total_casis FROM users";
$result_total = mysqli_query($conn, $query_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_casis = $row_total['total_casis'] ?? 0;

// Batas maksimum casis
$max_casis = 200;

// Hitung persentase
$progress_percentage = min(($total_casis / $max_casis) * 100, 100);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Dashboard | Manakarra Police Academy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --p-blue: #4361ee;
            --p-indigo: #3a0ca3;
            --p-soft: #f8faff;
            --sidebar-w: 280px;
            --glass: rgba(255, 255, 255, 0.9);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            zoom: 80%; /* Menerapkan skala tampilan 80% ke seluruh halaman */
        }

        /* Sidebar Style */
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
        .sidebar-brand img { width: 110px; border-radius: 12px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.05)); }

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
            transition: 0.3s ease;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(135deg, var(--p-blue), var(--p-indigo));
            color: #ffffff !important;
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .sidebar-link i { width: 30px; font-size: 1.1rem; }

        /* Main Area */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; transition: 0.4s; }
        
        .navbar-top {
            background: var(--glass);
            backdrop-filter: blur(15px);
            padding: 1rem 2.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }

        /* Header Progress Section (Compact & Modern) */
        .header-progress-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 1.5rem 2rem;
            border: 1px solid rgba(0,0,0,0.02);
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            margin-bottom: 2rem;
        }

        .progress-container {
            height: 12px;
            background: #f1f5f9;
            border-radius: 20px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-bar-premium {
            background: linear-gradient(90deg, #4cc9f0, var(--p-blue), var(--p-indigo));
            box-shadow: 0 0 10px rgba(67, 97, 238, 0.3);
            border-radius: 20px;
        }

        /* PREMIUM FEATURE CARDS */
        .feature-card {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.04);
            border-radius: 24px;
            padding: 1.75rem;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            z-index: 1;
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: #ffffff;
            border-color: var(--p-blue);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }

        .feature-card::after {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.02) 0%, rgba(58, 12, 163, 0.02) 100%);
            border-radius: 24px;
            opacity: 0;
            transition: 0.4s;
            z-index: -1;
        }

        .feature-card:hover::after { opacity: 1; }

        .icon-premium {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            transition: 0.4s;
        }

        .feature-card:hover .icon-premium {
            transform: scale(1.1) rotate(5deg);
        }

        /* Student Online Badges */
        .online-status-container {
            background: rgba(34, 197, 94, 0.05);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2.5rem;
            border: 1px dashed rgba(34, 197, 94, 0.2);
        }

        .student-pill {
            background: #ffffff;
            border-radius: 16px;
            padding: 0.8rem 1.2rem;
            border: 1px solid rgba(0,0,0,0.03);
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .student-pill:hover {
            border-color: #22c55e;
            transform: scale(1.02);
        }

        .pulse-green {
            width: 8px; height: 8px; background: #22c55e;
            border-radius: 50%; display: inline-block;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
            70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="../uploads/mpa2.png" alt="Logo">
            <h5 class="fw-800 mt-3 mb-0" style="letter-spacing: -0.5px; color: #0f172a;">MPA ELITE</h5>
            <small class="text-muted fw-bold" style="font-size: 0.6rem;">MANAGEMENT SYSTEM</small>
        </div>
        
        <div class="mt-4">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield text-info"></i> <span>Manajemen Member</span></a>
            <a href="pengaturan_soal_paket_psikologi.php" class="sidebar-link"><i class="fa-solid fa-building-columns"></i> <span>POLRI</span></a>
            <a href="admin_control.php" class="sidebar-link active"><i class="fa-solid fa-layer-group text-warning"></i> <span>Akses Modul</span></a>
            <a href="skor_siswa.php" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> <span>Hasil Skor</span></a>
            <a href="manage_categories.php" class="sidebar-link"><i class="fa-solid fa-tags"></i> <span>Kelola Kategori</span></a>
            <a href="admin_payouts.php" class="sidebar-link"><i class="fa-solid fa-spell-check"></i> <span>payouts</span></a>
            <a href="admin_notifikasi.php" class="sidebar-link"><i class="fa-solid fa-bell"></i> <span>Notifikasi</span></a>
            <a href="manage_admin.php" class="sidebar-link"><i class="fa-solid fa-sliders"></i> <span>Pengaturan</span></a>
        </div>
    </aside>

    <div class="main-content">
        <nav class="navbar-top sticky-top d-flex justify-content-between align-items-center">
            <button class="btn btn-white shadow-sm rounded-3 border-0" id="sidebarToggle"><i class="fas fa-align-left text-primary"></i></button>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-800 small text-dark">Super Administrator</p>
                    <span class="text-success fw-bold" style="font-size: 0.65rem;">● SYSTEM ONLINE</span>
                </div>
                <a href="logout_admin.php" class="btn btn-danger rounded-pill px-4 fw-800 btn-sm shadow-sm">Logout</a>
            </div>
        </nav>

        <div class="container-fluid p-4 p-lg-5">
            
            <div class="header-progress-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <h6 class="fw-800 mb-0">Progress Penerimaan Siswa</h6>
                            <span class="badge bg-primary rounded-pill px-3" style="font-size: 0.7rem;"><?php echo $total_casis; ?> Member</span>
                        </div>
                        <div class="progress-container">
                            <div class="progress-bar-premium h-100" style="width: <?php echo $progress_percentage; ?>%"></div>
                        </div>
                        <p class="text-muted mb-0 small fw-600">Kapasitas Maksimum: <?php echo $max_casis; ?> Siswa</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <h2 class="fw-800 text-primary mb-0"><?php echo round($progress_percentage, 1); ?>%</h2>
                        <small class="text-muted fw-800">OCCUPANCY RATE</small>
                    </div>
                </div>
            </div>

            <div class="mb-3 d-flex align-items-center gap-2">
                <div class="pulse-green"></div>
                <h6 class="fw-800 mb-0 text-dark">Siswa Sedang Aktif</h6>
            </div>
            
            <div class="online-status-container">
                <div class="row g-3">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $username = htmlspecialchars($row['username']);
                            $activity = htmlspecialchars($row['current_activity'] ?? 'Menu Utama');
                            echo "
                            <div class='col-12 col-md-4 col-xl-3'>
                                <div class='student-pill d-flex align-items-center gap-3'>
                                    <div class='avatar rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center' style='width: 38px; height: 38px;'>
                                        <i class='bi bi-person-circle text-primary'></i>
                                    </div>
                                    <div class='overflow-hidden'>
                                        <h6 class='mb-0 fw-800 text-truncate small text-dark'>$username</h6>
                                        <small class='text-muted text-truncate d-block fw-600' style='font-size: 0.65rem;'>$activity</small>
                                    </div>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<div class='col-12 text-center py-2 text-muted fw-600 small'>Tidak ada aktivitas terdeteksi.</div>";
                    }
                    ?>
                </div>
            </div>

            <div class="row g-4">
                <?php
                $menus = [
                    ['Edit Landing Page', 'admin_site_control.php', 'fa-pen-to-square', 'primary', 'Kelola Visual Website'],
                    ['Manajemen Member', 'admin_manage_users.php', 'fa-users-gear', 'info', 'Database Seluruh Siswa'],
                    ['Akses Maintenance', 'admin_maintenance.php', 'fa-toggle-on', 'warning', 'Maintenance'],
                    ['Akses Paket', 'admin_manage_access.php', 'fa-key', 'primary', 'Kontrol Lisensi Member'],
                    ['Pengaturan Soal', 'master_control_tryout.php', 'fa-brain', 'danger', 'Bank Soal & Tryout'],
                    ['Monitoring Kecermatan', 'admin_kecermatan.php', 'fa-user-shield', 'secondary', 'Tes Psikologi & Konsentrasi'],
                    ['Pendaftaran Siswa', 'register.php', 'fa-user-plus', 'success', 'Input Data Member Baru'],
                    ['Manajemen Psikologi Bintara', 'manage_bintara.php', 'fa-graduation-cap', 'info', 'Program Paket Khusus Psikologi Bintara'],
                    ['Kontrol Modul', 'kontrol_tryout.php', 'fa-gears', 'dark', 'Monitor Jalannya Ujian']
                ];

                foreach($menus as $menu) {
                    $color = $menu[3];
                    echo "
                    <div class='col-12 col-md-6 col-xl-4'>
                        <div class='feature-card' onclick=\"location.href='$menu[1]'\">
                            <div class='icon-premium bg-$color bg-opacity-10 text-$color'>
                                <i class='fa-solid $menu[2]'></i>
                            </div>
                            <h6 class='fw-800 text-dark mb-1'>$menu[0]</h6>
                            <p class='text-muted small mb-0 fw-500'>$menu[4]</p>
                            <a href='$menu[1]' class='stretched-link'></a>
                        </div>
                    </div>";
                }
                ?>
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