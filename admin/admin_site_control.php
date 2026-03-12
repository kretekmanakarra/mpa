<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }
require 'config.php';

// Logika Simpan Data
if (isset($_POST['save_all'])) {
    foreach ($_POST['c'] as $key => $value) {
        $val = mysqli_real_escape_string($conn, $value);
        mysqli_query($conn, "INSERT INTO site_settings (meta_key, meta_value) 
                             VALUES ('$key', '$val') 
                             ON DUPLICATE KEY UPDATE meta_value = '$val'");
    }
    header("Location: admin_site_control.php?msg=ok"); exit();
}

// Ambil data terbaru
$res = mysqli_query($conn, "SELECT * FROM site_settings");
$s = []; while($row = mysqli_fetch_assoc($res)) { $s[$row['meta_key']] = $row['meta_value']; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Landing Page | MPA Elite Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --sidebar-w: 280px;
            --p-indigo: #4f46e5;
            --p-indigo-hover: #4338ca;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            padding-bottom: 90px; /* Space for sticky footer */
        }

        /* Dark Premium Sidebar */
        .sidebar {
            width: var(--sidebar-w);
            background: #0f172a; /* Slate 900 */
            min-height: 100vh;
            position: fixed;
            z-index: 1050;
            transition: all 0.3s ease;
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-brand { padding: 2rem 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-brand img { width: 90px; border-radius: 12px; margin-bottom: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.3); }

        .sidebar-link {
            color: #94a3b8;
            padding: 0.85rem 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            margin: 0.5rem 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .sidebar-link:hover { background: rgba(255,255,255,0.05); color: #f8fafc; }
        .sidebar-link.active {
            background: var(--p-indigo);
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; transition: 0.3s; }
        
        .navbar-top {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 1rem 2.5rem;
            border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 1000;
        }

        /* Custom Tabs */
        .nav-pills .nav-link {
            color: #64748b; font-weight: 600; border-radius: 10px; padding: 0.6rem 1.2rem; margin-right: 0.5rem; transition: 0.3s;
        }
        .nav-pills .nav-link:hover { background: #f1f5f9; color: #0f172a; }
        .nav-pills .nav-link.active { background: var(--p-indigo); color: white; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2); }

        /* Form Inputs */
        .form-label { font-size: 0.8rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control {
            border-radius: 10px; border: 1px solid #cbd5e1; padding: 0.75rem 1rem; font-size: 0.9rem; color: #1e293b; background: #ffffff; transition: all 0.2s;
        }
        .form-control:focus { border-color: var(--p-indigo); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); outline: none; }
        
        .section-card { background: white; border-radius: 20px; padding: 30px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-bottom: 25px; }

        /* Sub-cards for packages */
        .package-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; transition: 0.3s; }
        .package-card:hover { border-color: #cbd5e1; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }

        /* Sticky Bottom Action Bar */
        .action-bar {
            position: fixed; bottom: 0; right: 0; left: var(--sidebar-w);
            background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px);
            border-top: 1px solid #e2e8f0; padding: 1rem 2.5rem;
            display: flex; justify-content: flex-end; align-items: center; z-index: 1040; transition: 0.3s;
        }
        
        .btn-save {
            background: var(--p-indigo); color: white; border-radius: 10px; padding: 0.7rem 2rem; font-weight: 700; border: none; font-size: 0.95rem; transition: 0.2s; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }
        .btn-save:hover { background: var(--p-indigo-hover); transform: translateY(-2px); color: white; }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .action-bar { left: 0; padding: 1rem; justify-content: center; }
            .action-bar .btn-save { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="uploads/mpa2.png" alt="Logo" onerror="this.src='https://via.placeholder.com/90?text=Logo'">
            <h5 class="fw-800 text-white mb-0 mt-2 tracking-tight">MPA ELITE</h5>
            <span class="text-indigo-400 font-bold" style="font-size: 0.65rem; letter-spacing: 1px;">MANAGEMENT SYSTEM</span>
        </div>
        <div class="mt-4">
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney w-5"></i> <span>Dashboard Utama</span></a>
            <div class="px-4 py-3"><p class="text-[0.65rem] font-bold text-slate-500 uppercase tracking-wider mb-0">Website Control</p></div>
            <a href="admin_site_control.php" class="sidebar-link active"><i class="fa-solid fa-pen-nib w-5"></i> <span>Edit Landing Page</span></a>
            <div class="px-4 py-3"><p class="text-[0.65rem] font-bold text-slate-500 uppercase tracking-wider mb-0">Modul & User</p></div>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield w-5"></i> <span>Manajemen Member</span></a>
            <a href="admin_control.php" class="sidebar-link"><i class="fa-solid fa-layer-group w-5"></i> <span>Akses Modul</span></a>
            <a href="skor_siswa.php" class="sidebar-link"><i class="fa-solid fa-chart-line w-5"></i> <span>Hasil Skor</span></a>
            <a href="manage_admin.php" class="sidebar-link"><i class="fa-solid fa-sliders w-5"></i> <span>Pengaturan Sistem</span></a>
        </div>
    </aside>

    <div class="main-content" id="main-content">
        <nav class="navbar-top d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light rounded-2 border-0 d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb mb-0 small fw-bold">
                        <li class="breadcrumb-item text-muted">Dashboard</li>
                        <li class="breadcrumb-item text-indigo-600 active">Edit Landing Page</li>
                    </ol>
                </nav>
            </div>
            
            <div class="d-flex align-items-center gap-4">
                <a href="index.php" target="_blank" class="text-slate-500 hover:text-indigo-600 text-sm font-bold transition-colors text-decoration-none">
                    <i class="fas fa-external-link-alt me-1"></i> Live Preview
                </a>
                <div class="border-start ps-4 d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block leading-tight">
                        <p class="mb-0 fw-bold text-sm text-slate-800">Administrator</p>
                        <span class="text-emerald-500 fw-bold" style="font-size: 0.65rem;"><i class="fas fa-circle me-1" style="font-size: 0.4rem; vertical-align: middle;"></i>ONLINE</span>
                    </div>
                    <a href="logout_admin.php" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-3 py-2 rounded-lg text-sm font-bold transition-colors text-decoration-none"><i class="fas fa-power-off"></i></a>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4 p-lg-5">
            <div class="mb-5">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Content Management</h2>
                <p class="text-slate-500 text-sm">Sesuaikan tampilan, teks, dan harga pada landing page website publik secara instan.</p>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 flex items-center shadow-sm">
                    <i class="fas fa-check-circle text-emerald-500 text-xl me-3"></i>
                    <div>
                        <p class="font-bold text-sm mb-0">Berhasil Disimpan!</p>
                        <p class="text-xs opacity-80 mb-0">Semua perubahan telah diterbitkan ke website utama.</p>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST">
                
                <ul class="nav nav-pills mb-4" id="settingsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-hero" type="button"><i class="fas fa-globe me-2"></i>Global & Hero</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-stats" type="button"><i class="fas fa-chart-pie me-2"></i>Statistik & Bobot</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pricing" type="button"><i class="fas fa-tags me-2"></i>Paket Harga</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-footer" type="button"><i class="fas fa-quote-left me-2"></i>Testimoni & Footer</button>
                    </li>
                </ul>

                <div class="tab-content" id="settingsTabContent">
                    
                    <div class="tab-pane fade show active" id="tab-hero">
                        <div class="section-card">
                            <h5 class="fw-bold mb-4 text-slate-800">Identitas Website</h5>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-window-maximize me-2 text-slate-400"></i>Judul Tab Browser (SEO)</label>
                                    <input type="text" name="c[site_title]" class="form-control" value="<?= $s['site_title'] ?? '' ?>" placeholder="Contoh: Manakarra Police Academy">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fab fa-whatsapp me-2 text-emerald-500"></i>Nomor WhatsApp Admin</label>
                                    <input type="text" name="c[wa_number]" class="form-control" value="<?= $s['wa_number'] ?? '' ?>" placeholder="Contoh: 628123456789">
                                    <div class="form-text text-xs mt-1 text-slate-400">Gunakan kode negara '62' tanpa '0' atau '+'.</div>
                                </div>
                            </div>

                            <hr class="border-slate-100 my-4">
                            
                            <h5 class="fw-bold mb-4 text-slate-800">Hero Section (Area Atas)</h5>
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-heading me-2 text-slate-400"></i>Headline Utama</label>
                                    <input type="text" name="c[hero_title]" class="form-control" value="<?= $s['hero_title'] ?? '' ?>" placeholder="Contoh: Wujudkan Impian Menjadi Polri">
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-align-left me-2 text-slate-400"></i>Deskripsi Sub-Headline</label>
                                    <textarea name="c[hero_desc]" class="form-control" rows="3" placeholder="Teks penjelasan singkat di bawah headline..."><?= $s['hero_desc'] ?? '' ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-stats">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-card mb-4">
                                    <h5 class="fw-bold mb-4 text-slate-800">4 Kolom Statistik Data</h5>
                                    <div class="row g-4">
                                        <?php for($i=1; $i<=4; $i++): ?>
                                            <div class="col-md-3">
                                                <div class="package-card bg-slate-50 border-0">
                                                    <label class="form-label text-indigo-600">Blok <?= $i ?></label>
                                                    <input type="text" name="c[stat<?= $i ?>_val]" class="form-control mb-2 fw-bold" value="<?= $s["stat{$i}_val"] ?? '' ?>" placeholder="Angka (Cth: 5K+)">
                                                    <input type="text" name="c[stat<?= $i ?>_label]" class="form-control text-sm" value="<?= $s["stat{$i}_label"] ?? '' ?>" placeholder="Label (Cth: Siswa)">
                                                </div>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>

                                <div class="section-card">
                                    <h5 class="fw-bold mb-4 text-slate-800">Informasi Bobot Kelulusan</h5>
                                    <div class="row g-4">
                                        <?php 
                                        $weights = [1 => 'Akademik', 2 => 'Psikotes', 3 => 'Jasmani'];
                                        foreach($weights as $num => $title): 
                                        ?>
                                        <div class="col-md-4">
                                            <div class="package-card border border-slate-200 bg-white">
                                                <h6 class="fw-bold mb-3"><span class="badge bg-slate-200 text-slate-700 me-2"><?= $num ?></span><?= $title ?></h6>
                                                <label class="form-label text-[10px]">Persentase / Nilai</label>
                                                <input type="text" name="c[weight<?= $num ?>_val]" class="form-control mb-3 fw-bold text-indigo-600" value="<?= $s["weight{$num}_val"] ?? '' ?>">
                                                <label class="form-label text-[10px]">Deskripsi Singkat</label>
                                                <textarea name="c[weight<?= $num ?>_desc]" class="form-control text-sm" rows="2"><?= $s["weight{$num}_desc"] ?? '' ?></textarea>
                                            </div>
                                        </div>
                                        <?php endforeach; ?> </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-pricing">
                        <div class="section-card">
                            <h5 class="fw-bold mb-4 text-slate-800">Pengaturan Paket Belajar</h5>
                            <div class="row g-4">
                                <?php for($i=1; $i<=3; $i++): ?>
                                <div class="col-lg-4">
                                    <div class="package-card h-100 position-relative <?= $i==2 ? 'border-indigo-300 shadow-md bg-indigo-50/30' : '' ?>">
                                        <?php if($i==2): ?>
                                            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-indigo-600 px-3 py-1">Best Seller / Utama</span>
                                        <?php endif; ?>
                                        
                                        <div class="mb-4 <?= $i==2 ? 'mt-2' : '' ?>">
                                            <label class="form-label text-[10px]">Nama Paket</label>
                                            <input type="text" name="c[p<?= $i ?>_title]" class="form-control mb-3 fw-bold" value="<?= $s["p{$i}_title"] ?? '' ?>" placeholder="Cth: Paket Lengkap">
                                            
                                            <label class="form-label text-[10px]">Harga Label</label>
                                            <input type="text" name="c[p<?= $i ?>_price]" class="form-control mb-3 text-emerald-600 fw-extrabold text-lg" value="<?= $s["p{$i}_price"] ?? '' ?>" placeholder="Rp150.000">
                                            
                                            <label class="form-label text-[10px]">Deskripsi Paket</label>
                                            <textarea name="c[p<?= $i ?>_desc]" class="form-control text-sm" rows="2"><?= $s["p{$i}_desc"] ?? '' ?></textarea>
                                        </div>
                                        
                                        <h6 class="text-xs font-bold text-slate-400 mb-2 uppercase tracking-wide">Daftar Fitur Checklist</h6>
                                        <?php for($f=1; $f<=4; $f++): ?>
                                            <div class="input-group input-group-sm mb-2">
                                                <span class="input-group-text bg-white border-end-0"><i class="fa fa-check text-emerald-500"></i></span>
                                                <input type="text" name="c[p<?= $i ?>_f<?= $f ?>]" class="form-control border-start-0 ps-0" value="<?= $s["p{$i}_f{$f}"] ?? '' ?>" placeholder="Fitur ke-<?= $f ?>">
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-footer">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="section-card h-100">
                                    <h5 class="fw-bold mb-4 text-slate-800"><i class="fas fa-comment-dots me-2 text-indigo-500"></i>Testimoni Pilihan</h5>
                                    
                                    <div class="package-card mb-3 bg-white">
                                        <label class="form-label">Nama Siswa</label>
                                        <input type="text" name="c[testi1_name]" class="form-control mb-3" value="<?= $s['testi1_name'] ?? '' ?>">
                                        <label class="form-label">Teks Ulasan</label>
                                        <textarea name="c[testi1_text]" class="form-control" rows="3"><?= $s['testi1_text'] ?? '' ?></textarea>
                                    </div>

                                    <div class="package-card bg-white">
                                        <label class="form-label">Nama Siswa 2</label>
                                        <input type="text" name="c[testi2_name]" class="form-control mb-3" value="<?= $s['testi2_name'] ?? '' ?>">
                                        <label class="form-label">Teks Ulasan 2</label>
                                        <textarea name="c[testi2_text]" class="form-control" rows="3"><?= $s['testi2_text'] ?? '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="section-card h-100">
                                    <h5 class="fw-bold mb-4 text-slate-800"><i class="fas fa-shoe-prints me-2 text-indigo-500"></i>Area Footer</h5>
                                    
                                    <label class="form-label">Teks Paragraf Footer (Tentang Kami)</label>
                                    <textarea name="c[footer_text]" class="form-control mb-4" rows="4" placeholder="Tuliskan deskripsi singkat lembaga/website Anda..."><?= $s['footer_text'] ?? '' ?></textarea>
                                    
                                    <h6 class="text-xs font-bold text-slate-400 mb-3 uppercase tracking-wide">Link Sosial Media</h6>
                                    
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-light"><i class="fab fa-instagram text-rose-500 w-4 text-center"></i></span>
                                        <input type="text" name="c[soc_ig]" class="form-control" value="<?= $s['soc_ig'] ?? '' ?>" placeholder="Link / Username Instagram">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-light"><i class="fab fa-facebook text-blue-600 w-4 text-center"></i></span>
                                        <input type="text" name="c[soc_fb]" class="form-control" value="<?= $s['soc_fb'] ?? '' ?>" placeholder="Link Fanspage Facebook">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-light"><i class="fab fa-tiktok text-slate-900 w-4 text-center"></i></span>
                                        <input type="text" name="c[soc_tk]" class="form-control" value="<?= $s['soc_tk'] ?? '' ?>" placeholder="Link / Username Tiktok">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="action-bar" id="actionBar">
                    <button type="submit" name="save_all" class="btn-save">
                        <i class="fas fa-cloud-upload-alt"></i> Simpan Perubahan Web
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar Logic
        const sidebar = document.getElementById("sidebar");
        const actionBar = document.getElementById("actionBar");
        
        document.getElementById("sidebarToggle").addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });

        // Tab Persistence (Optional but good UX: Keep same tab after save)
        document.addEventListener("DOMContentLoaded", function() {
            // Check if there's a stored active tab
            let activeTab = localStorage.getItem('activeAdminTab');
            if(activeTab) {
                let tabButton = document.querySelector(`button[data-bs-target="${activeTab}"]`);
                if(tabButton) {
                    new bootstrap.Tab(tabButton).show();
                }
            }

            // Store active tab when clicked
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
                btn.addEventListener('shown.bs.tab', function (e) {
                    localStorage.setItem('activeAdminTab', e.target.getAttribute('data-bs-target'));
                });
            });
        });
    </script>
</body>
</html>