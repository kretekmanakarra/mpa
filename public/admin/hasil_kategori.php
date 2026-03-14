<?php
session_start();
require_once '../../src/includes/config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$table = $_GET['table'] ?? '';
$page_title = "Hasil Kategori";
$results = [];

// Whitelist of allowed tables to prevent SQL injection
$allowed_tables = [
    'hasil_pengetahuan_umum', 'hasil_pengetahuan_umum_paket2', 'hasil_pengetahuan_umum_paket3', 'hasil_pengetahuan_umum_paket4', 'hasil_pengetahuan_umum_paket5',
    'hasil_matematika', 'hasil_matematika_paket2', 'hasil_matematika_paket3', 'hasil_matematika_paket4', 'hasil_matematika_paket5',
    'hasil_wawasan_kebangsaan', 'hasil_wawasan_kebangsaan_paket2', 'hasil_wawasan_kebangsaan_paket3', 'hasil_wawasan_kebangsaan_paket4', 'hasil_wawasan_kebangsaan_paket5',
    'hasil_bahasa_inggris', 'hasil_bahasa_inggris_paket2', 'hasil_bahasa_inggris_paket3', 'hasil_bahasa_inggris_paket4', 'hasil_bahasa_inggris_paket5',
    'hasil_kecerdasan', 'hasil_kecerdasan_paket2', 'hasil_kecerdasan_paket3',
    'hasil_kepribadian', 'hasil_kepribadian_paket2', 'hasil_kepribadian_paket3',
    'hasil_kecermatan', 'hasil_kecermatan_paket2', 'hasil_kecermatan_paket3'
];

if (in_array($table, $allowed_tables)) {
    $page_title = "Hasil " . ucwords(str_replace("_", " ", $table));
    $stmt = $conn->prepare("SELECT username, score, created_at FROM " . $table . " ORDER BY score DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();
} else {
    // Redirect or show error if table is not allowed
    header("Location: skor_siswa.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | MPA Elite Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <style>
        :root { --p-blue: #4361ee; --p-indigo: #3a0ca3; --sidebar-w: 280px; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; color: #1e293b; }
        .sidebar { width: var(--sidebar-w); background: #ffffff; min-height: 100vh; position: fixed; z-index: 1050; transition: all 0.4s; border-right: 1px solid rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 2.5rem 1.5rem; text-align: center; }
        .sidebar-brand img { width: 110px; border-radius: 12px; }
        .sidebar-link { color: #64748b; padding: 0.9rem 1.5rem; text-decoration: none; display: flex; align-items: center; margin: 0.3rem 1.2rem; border-radius: 16px; font-weight: 600; font-size: 0.85rem; transition: 0.3s ease; }
        .sidebar-link:hover, .sidebar-link.active { background: linear-gradient(135deg, var(--p-blue), var(--p-indigo)); color: #ffffff !important; box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2); }
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; transition: 0.4s; }
        .navbar-top { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); padding: 1rem 2.5rem; border-bottom: 1px solid rgba(0,0,0,0.03); }
        .glass-card { background: white; border-radius: 1.5rem; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02); }
        .table thead th { background: #f8fafc; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.1em; color: #64748b; padding: 1.25rem 1rem; border: none; }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } }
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
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard</span></a>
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
             <a href="skor_siswa.php" class="btn btn-light shadow-sm rounded-3 border-0"><i class="fas fa-arrow-left text-primary"></i></a>
            <div class="d-flex align-items-center gap-3">
                <a href="logout_admin.php" class="btn btn-danger rounded-pill px-4 fw-800 btn-sm shadow-sm">Logout</a>
            </div>
        </nav>

        <div class="container-fluid p-4 p-lg-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bolder text-dark tracking-tight"><?= htmlspecialchars($page_title) ?></h2>
                    <p class="text-muted small">Peringkat skor diurutkan dari yang tertinggi.</p>
                </div>
            </div>

            <div class="glass-card overflow-hidden">
                 <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Peringkat</th>
                                <th>Username</th>
                                <th>Skor</th>
                                <th>Waktu Pengerjaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted p-5">Belum ada data skor untuk kategori ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($results as $index => $row): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark">#<?= $index + 1 ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></td>
                                        <td><span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-bold"><?= htmlspecialchars($row['score']); ?></span></td>
                                        <td class="text-muted small"><?= htmlspecialchars(date("d M Y, H:i", strtotime($row['created_at']))); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
