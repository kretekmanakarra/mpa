<?php
session_start();
require_once '../../src/includes/config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// 1. Database setup
$sql_table = "CREATE TABLE IF NOT EXISTS modul_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_modul VARCHAR(50) NOT NULL,
    file_name VARCHAR(50) NOT NULL,
    is_active TINYINT(1) DEFAULT 1
)";
mysqli_query($conn, $sql_table);

$check_empty = mysqli_query($conn, "SELECT id FROM modul_settings LIMIT 1");
if (mysqli_num_rows($check_empty) == 0) {
    mysqli_query($conn, "INSERT INTO modul_settings (nama_modul, file_name, is_active) VALUES 
        ('Kecermatan Huruf', 'kecermatan.php', 1),
        ('Kecermatan Simbol', 'kecermatan_simbol_pro.php', 1),
        ('Kecermatan Angka', 'kecermatan_angka_pro.php', 1)");
}

// 2. Logika Update Status
if (isset($_POST['toggle_id'])) {
    $id = (int)$_POST['toggle_id'];
    $status = (int)$_POST['status'];
    $new_status = ($status == 1) ? 0 : 1;
    
    $update_query = "UPDATE modul_settings SET is_active = $new_status WHERE id = $id";
    mysqli_query($conn, $update_query);
    header("Location: admin_control.php?msg=updated"); 
    exit();
}

/** * 3. Logika Pengurutan: 
 * Modul Aktif (is_active = 1) akan tampil di posisi atas.
 */
$settings = mysqli_query($conn, "SELECT * FROM modul_settings ORDER BY is_active DESC, nama_modul ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Modul | MPA Elite Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; transition: 0.4s; }
        
        .navbar-top {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            padding: 1rem 2.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }

        .glass-card { 
            background: white; 
            border-radius: 1.5rem; 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02); 
        }

        .table thead th { 
            background: #f8fafc; 
            text-transform: uppercase; 
            font-size: 0.7rem; 
            letter-spacing: 0.1em; 
            color: #64748b; 
            padding: 1.25rem 1rem; 
            border: none; 
        }

        .badge-status { 
            font-size: 0.65rem; 
            font-weight: 800; 
            padding: 0.4rem 0.8rem; 
            border-radius: 50rem; 
            letter-spacing: 0.05em; 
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
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard Utama</span></a>
            <hr class="mx-4 my-3 opacity-5">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop me-2"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield me-2 text-info"></i> <span>Manajemen Member</span></a>
            <a href="master_control_tryout.php" class="sidebar-link"><i class="fa-solid fa-brain me-2 text-danger"></i> <span>Pengaturan Soal</span></a>
            <a href="admin_control.php" class="sidebar-link active"><i class="fa-solid fa-layer-group me-2 text-warning"></i> <span>Akses Modul</span></a>
            <a href="kontrol_tryout.php" class="sidebar-link"><i class="fa-solid fa-gears me-2"></i> <span>Kontrol Tryout</span></a>
            <a href="admin_kecermatan.php" class="sidebar-link"><i class="fa-solid fa-bolt me-2 text-primary"></i> <span>Monitoring Tes</span></a>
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
                <a href="logout_admin.php" class="btn btn-danger rounded-pill px-4 fw-800 btn-sm shadow-sm">Logout</a>
            </div>
        </nav>

        <div class="container-fluid p-4 p-lg-5">
            <div class="mb-4">
                <h2 class="fw-800 text-slate-900 mb-1">Akses Modul Kecermatan</h2>
                <p class="text-muted small">Kelola visibilitas modul agar dapat diakses oleh siswa. Modul aktif akan berada di posisi atas.</p>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-3 fs-5 text-success"></i>
                    <div class="fw-bold small">Berhasil! Status akses modul telah diperbarui.</div>
                </div>
            <?php endif; ?>

            <div class="glass-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Nama Modul</th>
                                <th>File Source</th>
                                <th>Status Akses</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($settings)): 
                                $isActive = $row['is_active'];
                            ?>
                            <tr class="<?= $isActive ? 'bg-light/50' : '' ?>">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="h-10 w-10 rounded-3 flex items-center justify-center <?= $isActive ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-100 text-slate-400' ?>">
                                            <i class="fa-solid <?= $isActive ? 'fa-folder-open' : 'fa-folder-closed' ?>"></i>
                                        </div>
                                        <div class="fw-bold text-dark"><?= $row['nama_modul']; ?></div>
                                    </div>
                                </td>
                                <td>
                                    <code class="text-indigo-600 bg-indigo-50 px-2 py-1 rounded" style="font-size: 0.75rem;"><?= $row['file_name']; ?></code>
                                </td>
                                <td>
                                    <?php if ($isActive == 1): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle badge-status">AKTIF / LIVE</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle badge-status">NONAKTIF</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <form method="POST">
                                        <input type="hidden" name="toggle_id" value="<?= $row['id']; ?>">
                                        <input type="hidden" name="status" value="<?= $isActive; ?>">
                                        <button type="submit" class="btn btn-sm px-4 rounded-3 fw-bold transition-all <?= $isActive ? 'btn-outline-danger' : 'btn-primary shadow-sm' ?>" style="font-size: 0.75rem;">
                                            <i class="fa-solid <?= $isActive ? 'fa-power-off' : 'fa-check'; ?> me-2"></i>
                                            <?= $isActive ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="mt-20 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] opacity-60">
                    &copy; 2026 MANAKARRA POLICE ACADEMY &bull; ACCESS CONTROL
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