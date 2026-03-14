<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../../src/includes/config.php';

// --- LOGIKA PROSES SIMPAN ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_notif'])) {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    $id_user = !empty($_POST['id_user']) ? intval($_POST['id_user']) : null;
    $file_upload = null;

    // Perubahan: Mendukung Gambar dan PDF
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
        $namaFile = $_FILES['gambar']['name'];
        $tmpFile = $_FILES['gambar']['tmp_name'];
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        
        // Izinkan jpg, jpeg, png, dan pdf
        $allowed = array('jpg', 'jpeg', 'png', 'pdf');

        if (in_array($ext, $allowed)) {
            $newName = uniqid('notif_', true) . '.' . $ext;

            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0777, true);
            }

            if (move_uploaded_file($tmpFile, '../uploads/' . $newName)) {
                $file_upload = $newName;
            }
        }
    }

    $query_ins = "INSERT INTO notifikasi (pesan, id_user, gambar, tanggal) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($query_ins);
    
    if ($stmt) {
        $stmt->bind_param("sis", $pesan, $id_user, $file_upload);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=success");
            exit;
        } else {
            $error_msg = "Gagal menyimpan data.";
        }
        $stmt->close();
    }
}

// --- LOGIKA TAMPILAN ---
$query = "SELECT notifikasi.*, users.username FROM notifikasi 
          LEFT JOIN users ON notifikasi.id_user = users.id 
          ORDER BY notifikasi.id DESC";
$result = $conn->query($query);
$totalNotif = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Manager | MPA Elite Admin</title>
    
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

        .user-badge { background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; }
        .img-preview { width: 45px; height: 45px; object-fit: cover; border-radius: 10px; }
        /* Style Tambahan untuk Ikon PDF */
        .pdf-preview { width: 45px; height: 45px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 1.2rem; }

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
            <a href="admin_notifikasi.php" class="sidebar-link active"><i class="fa-solid fa-bell me-2 text-warning"></i> <span>Notifikasi</span></a>
            <a href="skor_siswa.php" class="sidebar-link"><i class="fa-solid fa-chart-line me-2 text-success"></i> <span>Hasil Skor</span></a>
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
            <div class="mb-5">
                <h2 class="text-3xl font-black text-slate-900 tracking-tight uppercase">Manajemen <span class="text-indigo-600">Notifikasi</span></h2>
                <p class="text-slate-500 text-sm mt-1">Publikasikan pengumuman broadcast atau pesan personal ke member.</p>
            </div>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-3 fs-4"></i>
                    <span class="fw-bold small">Notifikasi berhasil diterbitkan secara real-time!</span>
                </div>
            <?php endif; ?>

            <div class="glass-card p-4 mb-5">
                <h6 class="fw-800 text-dark mb-4 px-2"><i class="fas fa-plus-circle text-primary me-2"></i>Buat Notifikasi Baru</h6>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label small fw-800 text-muted">PESAN NOTIFIKASI</label>
                            <textarea name="pesan" class="form-control rounded-4 border-slate-200" rows="3" placeholder="Tulis pengumuman di sini..." required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-800 text-muted">TARGET PENERIMA</label>
                            <select name="id_user" class="form-select rounded-4 border-slate-200">
                                <option value="">📢 Semua Pengguna (Broadcast)</option>
                                <?php
                                $userResult = $conn->query("SELECT id, username FROM users");
                                while ($user = $userResult->fetch_assoc()) {
                                    echo "<option value='{$user['id']}'>👤 {$user['username']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-800 text-muted">LAMPIRAN (GAMBAR / PDF)</label>
                            <input type="file" name="gambar" class="form-control rounded-4 border-slate-200" accept="image/*,application/pdf">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" name="submit_notif" class="btn btn-primary rounded-pill px-5 fw-800 shadow-sm border-0" style="background: linear-gradient(135deg, var(--p-blue), var(--p-indigo));">
                                <i class="fas fa-share-square me-2"></i>PUBLIKASIKAN SEKARANG
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="p-4 border-bottom border-slate-50 flex justify-between items-center bg-slate-50/50">
                    <h6 class="fw-800 text-dark mb-0"><i class="fas fa-history text-muted me-2"></i>Riwayat Notifikasi</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Info</th>
                                <th>Pesan</th>
                                <th>Target</th>
                                <th>Lampiran</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) : ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark small">#<?= $row['id'] ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></div>
                                </td>
                                <td style="max-width: 300px;">
                                    <div class="fw-500 text-dark small text-truncate-2"><?= htmlspecialchars($row['pesan']) ?></div>
                                </td>
                                <td>
                                    <?php if($row['username']): ?>
                                        <span class="user-badge"><?= $row['username'] ?></span>
                                    <?php else: ?>
                                        <span class="user-badge" style="background:#fef3c7; color:#92400e;">Broadcast</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    if (!empty($row['gambar'])): 
                                        $ext = strtolower(pathinfo($row['gambar'], PATHINFO_EXTENSION));
                                        if ($ext == 'pdf'):
                                    ?>
                                        <a href="../uploads/<?= htmlspecialchars($row['gambar']) ?>" target="_blank" class="pdf-preview">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="../uploads/<?= htmlspecialchars($row['gambar']) ?>" target="_blank">
                                            <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="img-preview" alt="Gambar">
                                        </a>
                                    <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit_notifikasi.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light rounded-pill text-success fw-bold"><i class="fas fa-edit"></i></a>
                                        <a href="hapus_notifikasi.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light rounded-pill text-danger fw-bold" onclick="return confirm('Hapus notifikasi ini?')">
    <i class="fas fa-trash"></i>
</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="mt-20 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] opacity-60">
                    MPA ELITE &bull; NOTIFICATION SYSTEM &bull; 2026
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