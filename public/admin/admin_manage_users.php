<?php    
session_start();

// 1. Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../../src/includes/config.php'; 

// 2. Logika Hapus Pengguna
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']); 
    $delete_query = "DELETE FROM users WHERE id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: admin_manage_users.php?msg=deleted");
        exit();
    }
}

// 3. Logika Toggle Status (Aktif/Nonaktif)
if (isset($_GET['toggle_id']) && isset($_GET['current_status'])) {
    $id = intval($_GET['toggle_id']);
    $new_status = ($_GET['current_status'] == 1) ? 0 : 1;
    $stmt = mysqli_prepare($conn, "UPDATE users SET is_active = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $new_status, $id);
    mysqli_stmt_execute($stmt);
    header("Location: admin_manage_users.php?msg=status_updated");
    exit();
}

// 4. Logika Perpanjang Masa Aktif (Tambah 30 Hari)
if (isset($_GET['extend_id'])) {
    $id = intval($_GET['extend_id']);
    $new_expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
    $stmt = mysqli_prepare($conn, "UPDATE users SET expiry_date = ?, is_active = 1 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_expiry, $id);
    mysqli_stmt_execute($stmt);
    header("Location: admin_manage_users.php?msg=extended");
    exit();
}

// 5. Logika Ubah Paket & Batas Login Otomatis
if (isset($_POST['update_package'])) {
    $user_id = intval($_POST['user_id']);
    $new_package = mysqli_real_escape_string($conn, $_POST['new_package']);
    
    // PENETAPAN BATAS LOGIN SESUAI PERMINTAAN:
    // Full Access = 0 (Tanpa Batas), Akademik/Psikologi = 4
    $new_limit = ($new_package === 'Full Access') ? 0 : 4; 
    
    $update_pkg_query = "UPDATE users SET package = '$new_package', max_daily_login = '$new_limit' WHERE id = $user_id";
    if (mysqli_query($conn, $update_pkg_query)) {
        header("Location: admin_manage_users.php?msg=package_updated");
        exit();
    }
}

// 6. Update Batas Login Manual
if (isset($_POST['update_limit'])) {
    $user_id = intval($_POST['user_id']);
    $new_limit = intval($_POST['max_daily_login']);
    $stmt = mysqli_prepare($conn, "UPDATE users SET max_daily_login = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $new_limit, $user_id);
    mysqli_stmt_execute($stmt);
    header("Location: admin_manage_users.php?msg=limit_updated");
    exit();
}

// 7. Ambil Data Pengguna
$query = "SELECT id, username, phone, package, is_active, expiry_date, max_daily_login, login_count FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Member | MPA Elite</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root { --p-blue: #4361ee; --sidebar-w: 260px; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #334155; }

        /* Sidebar Putih Sesuai Gambar */
        .sidebar { width: var(--sidebar-w); background: #ffffff; min-height: 100vh; position: fixed; border-right: 1px solid #e2e8f0; z-index: 1000; }
        .sidebar-brand { padding: 2rem 1.5rem; text-align: center; }
        .sidebar-brand img { width: 60px; margin-bottom: 1rem; }
        .sidebar-brand h5 { font-weight: 800; font-size: 0.9rem; color: #1e293b; letter-spacing: 0.5px; }

        .nav-menu { padding: 0 1rem; }
        .nav-item { display: flex; align-items: center; padding: 0.8rem 1.2rem; color: #64748b; text-decoration: none; font-size: 0.8rem; font-weight: 600; border-radius: 12px; margin-bottom: 0.5rem; transition: 0.3s; }
        .nav-item:hover { background: #f1f5f9; color: var(--p-blue); }
        .nav-item.active { background: #eff6ff; color: var(--p-blue); }
        .nav-item i { width: 20px; margin-right: 10px; font-size: 1rem; }

        /* Main Content & Topbar */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar { background: #ffffff; padding: 1rem 2rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }

        .glass-card { background: white; border-radius: 1rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.02); margin: 2rem; }
        .table thead th { background: #ffffff; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; padding: 1.25rem 1rem; border-bottom: 1px solid #f1f5f9; }
        .table tbody td { padding: 1.2rem 1rem; font-size: 0.8rem; border-bottom: 1px solid #f8fafc; }
        
        .badge-active { background: #dcfce7; color: #15803d; padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.65rem; font-weight: 700; }
        .badge-inactive { background: #fee2e2; color: #b91c1c; padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.65rem; font-weight: 700; }
        
        .btn-blue-save { background: #007bff; color: white; border: none; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; }
        .btn-black-sync { background: #212529; color: white; border: none; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; }
        .btn-action { width: 30px; height: 30px; border-radius: 6px; border: 1px solid #e2e8f0; display: inline-flex; align-items: center; justify-content: center; background: white; color: #64748b; margin: 0 2px; }
        .btn-action:hover { border-color: var(--p-blue); color: var(--p-blue); }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="../uploads/mpa2.png" alt="Logo">
            <h5>MPA ELITE</h5>
            <p class="text-muted" style="font-size: 0.55rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">Management System</p>
        </div>
        <div class="nav-menu">
            <a href="dashboard_admin.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard Utama</a>
            <hr class="my-3 opacity-10">
            <a href="admin_site_control.php" class="nav-item"><i class="fa-solid fa-pen-to-square"></i> Edit Landing Page</a>
            <a href="admin_manage_users.php" class="nav-item active"><i class="fa-solid fa-users"></i> Manajemen Member</a>
            <a href="admin_control.php" class="nav-item"><i class="fa-solid fa-key"></i> Akses Modul</a>
            <a href="../pages/skor_siswa.php" class="nav-item"><i class="fa-solid fa-chart-simple"></i> Hasil Skor</a>
            <a href="manage_admin.php" class="nav-item"><i class="fa-solid fa-gear"></i> Pengaturan</a>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-light border shadow-sm"><i class="fas fa-bars"></i></button>
                <button class="btn btn-sm btn-light border shadow-sm rounded-circle" onclick="location.href='dashboard_admin.php'"><i class="fa-solid fa-home"></i></button>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <p class="mb-0 fw-bold small text-dark">Super Administrator</p>
                    <span class="text-success fw-bold" style="font-size: 0.55rem;">● SYSTEM ONLINE</span>
                </div>
                <button onclick="location.href='logout_admin.php'" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold" style="font-size: 0.75rem;">Logout</button>
            </div>
        </header>

        <div class="container-fluid p-4">
            <div class="mb-4 ps-4">
                <h2 class="fw-bold text-dark mb-1">Daftar Member Aktif</h2>
                <p class="text-muted small">Total member terdaftar dalam sistem MPA Elite Academy.</p>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Member & WhatsApp</th>
                                <th>Status</th>
                                <th>Batas Login</th>
                                <th>Masa Berlaku</th>
                                <th>Paket</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($result)): 
                                $is_expired = ($user['expiry_date'] && strtotime($user['expiry_date']) < time());
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($user['username']); ?></div>
                                    <div class="text-muted" style="font-size: 0.65rem;">
                                        <i class="fab fa-whatsapp text-success me-1"></i><?= htmlspecialchars($user['phone'] ?? '-'); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($user['is_active'] == 1 && !$is_expired): ?>
                                        <span class="badge-active">AKTIF</span>
                                    <?php else: ?>
                                        <span class="badge-inactive">NONAKTIF</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <form action="" method="POST" class="d-flex gap-1 align-items-center">
                                        <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                                        <input type="number" name="max_daily_login" class="form-control form-control-sm text-center" style="width: 45px; font-size: 0.75rem;" value="<?= $user['max_daily_login']; ?>">
                                        <button type="submit" name="update_limit" class="btn-blue-save"><i class="fas fa-save" style="font-size: 0.7rem;"></i></button>
                                    </form>
                                    <div class="mt-1 text-muted" style="font-size: 0.6rem;">Terpakai: <b><?= $user['login_count']; ?></b></div>
                                </td>

                                <td class="fw-semibold text-muted">
                                    <?= $user['expiry_date'] ? date('d M Y', strtotime($user['expiry_date'])) : '-'; ?>
                                </td>

                                <td>
                                    <form action="" method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                                        <select name="new_package" class="form-select form-select-sm" style="font-size: 0.7rem; width: 110px;">
                                            <option value="Akademik" <?= $user['package'] == 'Akademik' ? 'selected' : '' ?>>Akademik</option>
                                            <option value="Psikologi" <?= $user['package'] == 'Psikologi' ? 'selected' : '' ?>>Psikologi</option>
                                            <option value="Full Access" <?= $user['package'] == 'Full Access' ? 'selected' : '' ?>>Full Access</option>
                                        </select>
                                        <button type="submit" name="update_package" class="btn-black-sync"><i class="fas fa-sync" style="font-size: 0.7rem;"></i></button>
                                    </form>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="?extend_id=<?= $user['id']; ?>" class="btn-action text-primary" title="Extend"><i class="fas fa-calendar-plus"></i></a>
                                        <a href="?toggle_id=<?= $user['id']; ?>&current_status=<?= $user['is_active']; ?>" class="btn-action text-warning" title="Toggle"><i class="fas fa-power-off"></i></a>
                                        <a href="?delete_id=<?= $user['id']; ?>" class="btn-action text-danger" onclick="return confirm('Hapus user?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>