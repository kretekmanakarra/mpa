<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Bintara | MPA Elite Admin</title>
    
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

        /* Glass Card Premium */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            transition: all 0.4s;
        }
        .glass-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 20px 40px 0 rgba(31, 38, 135, 0.1);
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
            <img src="uploads/mpa2.png" alt="Logo">
            <h5 class="fw-800 mt-3 mb-0" style="letter-spacing: -0.5px; color: #0f172a;">MPA ELITE</h5>
            <small class="text-muted fw-bold" style="font-size: 0.6rem;">MANAGEMENT SYSTEM</small>
        </div>
        <div class="mt-4">
            <a href="dashboard_admin.php" class="sidebar-link"><i class="fa-solid fa-house-chimney me-2"></i> <span>Dashboard Utama</span></a>
            <hr class="mx-4 my-3 opacity-5">
            <a href="admin_site_control.php" class="sidebar-link"><i class="fa-solid fa-house-laptop me-2"></i> <span>Edit Landing Page</span></a>
            <a href="admin_manage_users.php" class="sidebar-link"><i class="fa-solid fa-user-shield me-2 text-info"></i> <span>Manajemen Member</span></a>
            <a href="index_bintara.php" class="sidebar-link active"><i class="fa-solid fa-graduation-cap me-2 text-indigo-600"></i> <span>Psikologi Bintara</span></a>
            <a href="master_control_tryout.php" class="sidebar-link"><i class="fa-solid fa-brain me-2 text-danger"></i> <span>Pengaturan Soal</span></a>
            <a href="admin_control.php" class="sidebar-link"><i class="fa-solid fa-layer-group me-2 text-warning"></i> <span>Akses Modul</span></a>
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
            <header class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                    <span class="text-blue-700 font-black tracking-widest text-[9px] uppercase">Bintara Specialization</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight mb-4 uppercase">
                    Manajemen Psikologi <span class="text-indigo-600">Bintara</span>
                </h1>
                <p class="text-slate-500 text-sm max-w-lg mx-auto font-medium">Kelola modul pembelajaran khusus dan bank soal untuk kualifikasi Bintara Polri.</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-5xl mx-auto">
                <a href="manage_bintara.php?type=kecerdasan" class="group">
                    <div class="glass-card p-10 rounded-[2.5rem] flex flex-col items-center border-slate-100 text-center">
                        <div class="w-20 h-20 bg-blue-600 rounded-3xl flex items-center justify-center mb-8 shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-lightbulb text-3xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-800 mb-3 uppercase">Paket Kecerdasan</h2>
                        <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">Konfigurasi bank soal kognitif, deret angka, dan logika penalaran khusus bintara.</p>
                        <span class="text-blue-600 font-black text-[10px] uppercase tracking-widest flex items-center">
                            KELOLA MODUL <i class="fa-solid fa-arrow-right ms-2 group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <a href="manage_bintara.php?type=kepribadian" class="group">
                    <div class="glass-card p-10 rounded-[2.5rem] flex flex-col items-center border-slate-100 text-center">
                        <div class="w-20 h-20 bg-emerald-500 rounded-3xl flex items-center justify-center mb-8 shadow-lg shadow-emerald-200 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-face-smile text-3xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-800 mb-3 uppercase">Paket Kepribadian</h2>
                        <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">Pengaturan tes psikologi kepribadian, minat bakat, dan attitude pendaftar.</p>
                        <span class="text-emerald-600 font-black text-[10px] uppercase tracking-widest flex items-center">
                            KELOLA MODUL <i class="fa-solid fa-arrow-right ms-2 group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </a>
            </div>
            
            <footer class="mt-24 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] opacity-60">
                    &copy; 2026 MANAKARRA POLICE ACADEMY &bull; PROFESSIONAL SYSTEM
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