<?php
session_start();
require_once __DIR__ . '/../config.php';

// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Tambah Admin
if (isset($_POST['add_admin'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO admin (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Admin berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan admin!";
    }
    header("Location: manage_admin.php");
    exit();
}

// Edit Admin
if (isset($_POST['edit_admin'])) {
    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE admin SET username = ?, password = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssi", $username, $hashed_password, $id);
    } else {
        $query = "UPDATE admin SET username = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $username, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Admin berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui admin!";
    }
    header("Location: manage_admin.php");
    exit();
}

// Hapus Admin
if (isset($_POST['delete_admin'])) {
    $id = $_POST['id'];
    if ($id == 1) {
        $_SESSION['error'] = "Admin utama tidak dapat dihapus!";
    } else {
        $query = "DELETE FROM admin WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Admin berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus admin!";
        }
    }
    header("Location: manage_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin | MPA Elite</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            background: rgba(255, 255, 255, 0.8);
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
            <img src="uploads/mpa2.png" alt="Logo">
            <h5 class="fw-800 mt-3 mb-0" style="letter-spacing: -0.5px; color: #0f172a;">MPA ELITE</h5>
            <small class="text-muted fw-bold" style="font-size: 0.6rem;">MANAGEMENT SYSTEM</small>
        </div>
        <div class="mt-4">
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard Utama</span></a>
            <hr class="mx-4 my-3 opacity-5">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop me-2"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield me-2 text-info"></i> <span>Manajemen Member</span></a>
            <a href="admin_notifikasi.php" class="sidebar-link"><i class="fa-solid fa-bell me-2 text-warning"></i> <span>Notifikasi</span></a>
            <a href="skor_siswa.php" class="sidebar-link"><i class="fa-solid fa-chart-line me-2 text-success"></i> <span>Hasil Skor</span></a>
            <a href="master_control_tryout.php" class="sidebar-link"><i class="fa-solid fa-brain me-2 text-danger"></i> <span>Pengaturan Soal</span></a>
            <a href="admin_control.php" class="sidebar-link"><i class="fa-solid fa-layer-group me-2 text-warning"></i> <span>Akses Modul</span></a>
            <a href="manage_admin.php" class="sidebar-link active"><i class="fa-solid fa-sliders me-2 text-primary"></i> <span>Pengaturan Admin</span></a>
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
            <div class="mb-5">
                <h2 class="text-3xl font-black text-slate-900 tracking-tight uppercase">Manajemen <span class="text-indigo-600">Administrator</span></h2>
                <p class="text-slate-500 text-sm mt-1">Kelola kredensial dan hak akses administrator sistem.</p>
            </div>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                    <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="glass-card p-4">
                        <h6 class="fw-800 text-dark mb-4"><i class="fas fa-user-plus text-primary me-2"></i>Tambah Admin</h6>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-800 text-muted">USERNAME</label>
                                <input type="text" name="username" class="form-control rounded-3 border-slate-200" placeholder="Username baru..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-800 text-muted">PASSWORD</label>
                                <input type="password" name="password" class="form-control rounded-3 border-slate-200" placeholder="Password kuat..." required>
                            </div>
                            <button type="submit" name="add_admin" class="btn btn-primary w-100 rounded-pill fw-800 shadow-sm" style="background: linear-gradient(135deg, var(--p-blue), var(--p-indigo)); border: none;">
                                TAMBAH ADMIN
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="glass-card overflow-hidden">
                        <div class="p-4 border-bottom border-slate-50 bg-slate-50/50">
                            <h6 class="fw-800 text-dark mb-0"><i class="fas fa-shield-halved text-muted me-2"></i>Daftar Pengelola</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Username</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM admin";
                                    $result = mysqli_query($conn, $query);
                                    while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-muted small">#<?= $row['id']; ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-light rounded-pill text-indigo-600 fw-bold me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>

                                                <?php if ($row['id'] != 1): ?>
                                                    <form action="" method="POST" class="d-inline">
                                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                        <button type="submit" name="delete_admin" class="btn btn-sm btn-light rounded-pill text-danger fw-bold" onclick="return confirm('Hapus admin ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="badge bg-slate-100 text-slate-400 rounded-pill py-2 px-3 fw-800" style="font-size: 10px;">ROOT ACCOUNT</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 rounded-4 shadow">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h6 class="modal-title fw-800">Edit Profil Admin</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <form action="" method="POST">
                                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                            <div class="mb-3">
                                                                <label class="small fw-800 text-muted">USERNAME</label>
                                                                <input type="text" name="username" class="form-control rounded-3 border-slate-200" value="<?= $row['username']; ?>" required>
                                                            </div>
                                                            <div class="mb-4">
                                                                <label class="small fw-800 text-muted">PASSWORD BARU</label>
                                                                <input type="password" name="password" class="form-control rounded-3 border-slate-200" placeholder="Kosongkan jika tetap">
                                                            </div>
                                                            <button type="submit" name="edit_admin" class="btn btn-dark w-100 rounded-pill fw-800">SIMPAN PERUBAHAN</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="mt-20 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] opacity-60">
                    &copy; 2026 MANAKARRA POLICE ACADEMY &bull; SECURITY ENGINE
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