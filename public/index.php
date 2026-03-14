<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../src/includes/config.php';

$res = mysqli_query($conn, "SELECT * FROM site_settings");
$d = []; 
if ($res) {
    while($row = mysqli_fetch_assoc($res)) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}

$wa_number = $d['wa_number'] ?? '6285159486669';
$wa_link = "https://wa.me/" . $wa_number . "?text=Halo%20Admin%20Manakarra%20PA";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $d['site_title'] ?? 'Manakarra Police Academy'; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-dark: #0f172a; /* Slate 900 */
            --accent-blue: #2563eb; /* Blue 600 */
            --accent-indigo: #4f46e5; /* Indigo 600 */
            --accent-gold: #f59e0b; /* Amber 500 */
            --bg-light: #f8fafc; /* Slate 50 */
            --text-muted: #64748b;
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #ffffff; 
            color: var(--primary-dark); 
            overflow-x: hidden; 
        }

        /* Navbar Premium */
        .navbar { transition: all 0.4s ease; padding: 1.5rem 0; }
        .navbar.scrolled {
            padding: 0.8rem 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }
        .navbar-dark-top .nav-link, .navbar-dark-top .navbar-brand { color: #ffffff !important; }
        .navbar.scrolled .nav-link, .navbar.scrolled .navbar-brand { color: var(--primary-dark) !important; }
        .navbar.scrolled .btn-masuk { color: var(--primary-dark) !important; border-color: var(--primary-dark); }
        .btn-masuk { color: white; border: 1px solid rgba(255,255,255,0.3); transition: 0.3s; }
        .btn-masuk:hover { background: white; color: var(--primary-dark) !important; }

        /* Hero Section */
        .hero-section { 
            padding: 200px 0 160px; 
            background: radial-gradient(circle at 50% 0%, #1e1b4b, var(--primary-dark));
            color: white;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.15) 0%, transparent 50%);
            animation: pulse-glow 8s infinite alternate;
        }
        @keyframes pulse-glow { 0% { transform: scale(0.9); } 100% { transform: scale(1.1); } }
        
        .hero-title { font-size: clamp(2.8rem, 6vw, 5rem); font-weight: 800; letter-spacing: -2px; line-height: 1.1; }
        .text-gradient {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Buttons */
        .btn-premium {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-indigo));
            color: white; border: none; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
        }
        .btn-premium:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(37, 99, 235, 0.4); color: white; }

        /* Stats Box Overlapping */
        .stats-wrapper { margin-top: -80px; position: relative; z-index: 10; }
        .stat-box { 
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.5); border-radius: 24px; padding: 35px 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08); transition: all 0.4s ease;
        }
        .stat-box:hover { transform: translateY(-10px); box-shadow: 0 30px 50px rgba(0,0,0,0.12); }

        /* Trust Banner */
        .trust-banner { background: var(--bg-light); padding: 20px 0; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; font-weight: 700; color: var(--text-muted); letter-spacing: 1px; text-transform: uppercase; }

        /* Cards & Sections */
        .section-title { font-weight: 800; font-size: 2.5rem; letter-spacing: -1px; margin-bottom: 1rem; color: var(--primary-dark); }
        
        /* Pricing Premium */
        .pricing-card { background: white; border: 1px solid #e2e8f0; border-radius: 28px; padding: 40px 30px; transition: 0.4s; position: relative; }
        .pricing-card:hover { border-color: #cbd5e1; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1); }
        .pricing-card.best-seller { 
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid var(--accent-indigo);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
            transform: scale(1.05); /* Make it bigger */
            z-index: 2;
        }
        .pricing-card.best-seller:hover { transform: scale(1.08); box-shadow: 0 30px 60px rgba(79, 70, 229, 0.2); }
        .price-val { font-size: 2.8rem; letter-spacing: -1.5px; }

        /* Testimonials */
        .testi-card { background: white; padding: 35px; border-radius: 24px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); position: relative; }
        .quote-icon { position: absolute; top: 20px; right: 30px; font-size: 3rem; color: #f1f5f9; z-index: 0; }
        .testi-card * { position: relative; z-index: 1; }

        /* FAQ */
        .accordion-item { border: 1px solid #e2e8f0; margin-bottom: 15px; border-radius: 16px !important; overflow: hidden; }
        .accordion-button { font-weight: 700; padding: 1.2rem 1.5rem; color: var(--primary-dark); }
        .accordion-button:not(.collapsed) { background-color: var(--bg-light); color: var(--accent-indigo); box-shadow: none; }
        .accordion-button:focus { box-shadow: none; }

        /* Floating WA */
        .floating-wa {
            position: fixed; bottom: 30px; right: 30px; background: #25d366; color: white;
            width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 30px; box-shadow: 0 10px 25px rgba(37, 211, 102, 0.4);
            z-index: 9999; text-decoration: none; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .floating-wa:hover { transform: scale(1.15) rotate(-10deg); color: white; }

        /* Media Queries */
        @media (max-width: 991px) {
            .pricing-card.best-seller { transform: scale(1); margin: 20px 0; }
            .pricing-card.best-seller:hover { transform: translateY(-5px); }
            .stats-wrapper { margin-top: -40px; }
            .navbar.navbar-dark-top { background: var(--primary-dark); padding: 0.8rem 0; }
        }
    </style>
</head>
<body>

    <a href="<?= $wa_link ?>" class="floating-wa" target="_blank" data-aos="zoom-in" data-aos-delay="1000">
        <i class="fab fa-whatsapp"></i>
    </a>

    <nav class="navbar navbar-expand-lg fixed-top navbar-dark-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-800 fs-4 tracking-tight" href="#">
                <i class="fas fa-shield-halved me-2 text-primary" style="color: #60a5fa !important;"></i>MPA <span class="fw-300">Elite</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-white" id="navIcon"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto fw-600 gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#bobot">Sistem Penilaian</a></li>
                    <li class="nav-item"><a class="nav-link" href="#harga">Paket Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimoni">Kisah Sukses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                </ul>
                <div class="d-flex gap-3 mt-3 mt-lg-0 align-items-center">
                    <a href="pages/login_user.php" class="btn btn-masuk btn-sm rounded-pill px-4 fw-bold">Masuk Log</a>
                    <a href="pages/register_user.php" class="btn btn-premium btn-sm rounded-pill px-4 fw-bold">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container relative z-10" data-aos="zoom-out" data-aos-duration="1200">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-20 mb-4 backdrop-blur">
                <span class="badge bg-warning text-dark rounded-pill">Baru</span>
                <span class="small fw-bold text-white"><?= $d['hero_badge'] ?? 'Sistem Simulasi CAT Standar POLRI 2026'; ?></span>
            </div>
            <h1 class="hero-title mb-4">
                <?= $d['hero_title'] ?? 'Persiapkan Masa Depanmu <br><span class="text-gradient">Menjadi Abdi Negara.</span>'; ?>
            </h1>
            <p class="lead mb-5 mx-auto text-white text-opacity-75" style="max-width: 700px; font-weight: 400;">
                <?= $d['hero_desc'] ?? 'Platform simulasi ujian terlengkap dengan sistem penilaian presisi, analitik real-time, dan bank soal terupdate.'; ?>
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="#harga" class="btn btn-premium btn-lg rounded-pill px-5 fw-bold">Mulai Simulasi <i class="fas fa-arrow-right ms-2"></i></a>
                <a href="<?= $wa_link ?>" class="btn btn-masuk btn-lg rounded-pill px-5 fw-bold bg-white bg-opacity-10 backdrop-blur">Tanya Admin</a>
            </div>
        </div>
    </header>

    <div class="container stats-wrapper mb-5">
        <div class="row g-4 text-center">
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-box">
                    <h2 class="fw-800 mb-1 text-primary-dark"><?= $d['stat1_val'] ?? '5K+'; ?></h2>
                    <p class="mb-0 small fw-bold" style="color: var(--text-muted);"><?= $d['stat1_label'] ?? 'Siswa Terdaftar'; ?></p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-box">
                    <h2 class="fw-800 mb-1 text-primary-dark"><?= $d['stat2_val'] ?? '98%'; ?></h2>
                    <p class="mb-0 small fw-bold" style="color: var(--text-muted);"><?= $d['stat2_label'] ?? 'Tingkat Kepuasan'; ?></p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-box">
                    <h2 class="fw-800 mb-1 text-primary-dark"><?= $d['stat3_val'] ?? '10K+'; ?></h2>
                    <p class="mb-0 small fw-bold" style="color: var(--text-muted);"><?= $d['stat3_label'] ?? 'Bank Soal Update'; ?></p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-box">
                    <h2 class="fw-800 mb-1 text-primary-dark"><?= $d['stat4_val'] ?? '24/7'; ?></h2>
                    <p class="mb-0 small fw-bold" style="color: var(--text-muted);"><?= $d['stat4_label'] ?? 'Akses Server Utama'; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="trust-banner text-center mb-5 d-none d-md-block" data-aos="fade-in">
        <div class="container">
            <div class="d-flex justify-content-center align-items-center gap-5 opacity-75">
                <span><i class="fas fa-check-circle text-success me-2"></i> Sistem Penilaian Real-time</span>
                <span><i class="fas fa-check-circle text-success me-2"></i> Algoritma Passing Grade POLRI</span>
                <span><i class="fas fa-check-circle text-success me-2"></i> Soal HOTS & Update TA 2026</span>
            </div>
        </div>
    </div>

    <section id="bobot" class="py-5 mt-4">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <p class="text-primary fw-bold text-uppercase tracking-wide mb-2" style="color: var(--accent-indigo) !important;">Metrik Kelulusan</p>
                <h2 class="section-title"><?= $d['weight_section_title'] ?? 'Standar Penilaian Terintegrasi'; ?></h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="pricing-card h-100 bg-white">
                        <div class="w-14 fh-14 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                            <i class="fas fa-book-open fs-3"></i>
                        </div>
                        <h3 class="fw-800 mb-2"><?= $d['weight1_val'] ?? '35%'; ?></h3>
                        <h5 class="fw-bold text-dark"><?= $d['weight1_label'] ?? 'Tes Akademik'; ?></h5>
                        <p class="small text-muted mt-3 mb-0 lh-lg"><?= $d['weight1_desc'] ?? 'Evaluasi komprehensif meliputi Pengetahuan Umum, Wawasan Kebangsaan, dan Matematika tingkat lanjut.'; ?></p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="pricing-card h-100 bg-white border-0" style="box-shadow: 0 10px 30px rgba(79, 70, 229, 0.08);">
                        <div class="w-14 h-14 rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px; background: rgba(245, 158, 11, 0.1); color: var(--accent-gold);">
                            <i class="fas fa-brain fs-3"></i>
                        </div>
                        <h3 class="fw-800 mb-2"><?= $d['weight2_val'] ?? '35%'; ?></h3>
                        <h5 class="fw-bold text-dark"><?= $d['weight2_label'] ?? 'Uji Psikotes'; ?></h5>
                        <p class="small text-muted mt-3 mb-0 lh-lg"><?= $d['weight2_desc'] ?? 'Pengukuran stabilitas emosi melalui Tes Kecerdasan, Kepribadian, dan simulasi Kecermatan.'; ?></p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pricing-card h-100 bg-white">
                        <div class="w-14 h-14 bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                            <i class="fas fa-running fs-3"></i>
                        </div>
                        <h3 class="fw-800 mb-2"><?= $d['weight3_val'] ?? '30%'; ?></h3>
                        <h5 class="fw-bold text-dark"><?= $d['weight3_label'] ?? 'Jasmani & Fisik'; ?></h5>
                        <p class="small text-muted mt-3 mb-0 lh-lg"><?= $d['weight3_desc'] ?? 'Pembobotan kesamaptaan jasmani dan rekam medis untuk memastikan kondisi fisik yang prima.'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="testimoni" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
                    <p class="fw-bold text-uppercase mb-2" style="color: var(--accent-indigo);">Testimoni Alumni</p>
                    <h2 class="section-title"><?= $d['testi_section_title'] ?? 'Terbukti Mencetak Generasi Unggul'; ?></h2>
                    <p class="text-muted mb-4 lh-lg"><?= $d['testi_section_desc'] ?? 'Bergabunglah dengan ribuan siswa yang telah berhasil membuktikan keakuratan sistem simulasi CAT dari Manakarra Police Academy.'; ?></p>
                    <a href="pages/register_user.php" class="btn btn-dark btn-lg rounded-pill px-5 fw-bold mt-2">Mulai Perjalananmu</a>
                </div>
                <div class="col-lg-6 offset-lg-1" data-aos="fade-left">
                    <div class="testi-card mb-4">
                        <i class="fas fa-quote-right quote-icon"></i>
                        <p class="fst-italic text-dark fs-5 mb-4 lh-base">"<?= $d['testi1_text'] ?? 'Sistemnya sangat mirip dengan tes aslinya. Nilai psikotes saya meningkat drastis setelah 2 minggu simulasi di sini.'; ?>"</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center fw-bold fs-5" style="width: 50px; height: 50px;"><?= substr($d['testi1_name'] ?? 'B', 0, 1) ?></div>
                            <div>
                                <h6 class="fw-800 mb-0"><?= $d['testi1_name'] ?? 'Bagas Pratama'; ?></h6>
                                <small class="text-muted fw-bold"><?= $d['testi1_sub'] ?? 'Lulus Bintara 2025'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="testi-card ms-lg-5">
                        <i class="fas fa-quote-right quote-icon"></i>
                        <p class="fst-italic text-dark fs-5 mb-4 lh-base">"<?= $d['testi2_text'] ?? 'Analitik hasilnya sangat detail. Saya jadi tahu kelemahan saya di bagian Kecermatan dan bisa fokus perbaiki.'; ?>"</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center fw-bold fs-5" style="width: 50px; height: 50px;"><?= substr($d['testi2_name'] ?? 'S', 0, 1) ?></div>
                            <div>
                                <h6 class="fw-800 mb-0"><?= $d['testi2_name'] ?? 'Siti Aminah'; ?></h6>
                                <small class="text-muted fw-bold"><?= $d['testi2_sub'] ?? 'Lulus Akpol 2025'; ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="harga" class="py-5">
        <div class="container py-5 mt-3">
            <div class="text-center mb-5" data-aos="fade-up">
                <p class="fw-bold text-uppercase mb-2" style="color: var(--accent-indigo);">Investasi Pendidikan</p>
                <h2 class="section-title"><?= $d['price_section_title'] ?? 'Pilih Akses Sesuai Kebutuhanmu'; ?></h2>
            </div>
            <div class="row g-4 justify-content-center align-items-center">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="pricing-card">
                        <h5 class="fw-800 mb-3 text-dark"><?= $d['p1_title'] ?? 'Paket Psikotes'; ?></h5>
                        <p class="small text-muted mb-4"><?= $d['p1_desc'] ?? 'Akses eksklusif untuk pendalaman metrik psikologi.'; ?></p>
                        <h2 class="fw-800 mb-4 text-primary-dark price-val"><?= $d['p1_price'] ?? 'Rp100k'; ?></h2>
                        <ul class="list-unstyled text-start mb-5 lh-lg fw-500 text-muted">
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p1_f1'] ?? 'Tes Kecerdasan Terarah'; ?></li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p1_f2'] ?? 'Analisis Grafik Ketahanan'; ?></li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p1_f3'] ?? 'Evaluasi Kepribadian'; ?></li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p1_f4'] ?? 'Update Bank Soal'; ?></li>
                        </ul>
                        <a href="pages/register_user.php" class="btn btn-light w-100 rounded-pill fw-bold py-3 border">Pilih Paket</a>
                    </div>
                </div>
                
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="pricing-card best-seller">
                        <div class="position-absolute w-100 text-center" style="top: -15px; left: 0;">
                            <span class="badge rounded-pill bg-dark text-white px-4 py-2 text-uppercase tracking-wider shadow-sm" style="font-size: 0.75rem; background: var(--accent-indigo) !important;"><?= $d['p2_badge'] ?? 'Rekomendasi Utama'; ?></span>
                        </div>
                        <h5 class="fw-800 mt-2 mb-3 text-dark"><?= $d['p2_title'] ?? 'Paket Full Access'; ?></h5>
                        <p class="small text-muted mb-4"><?= $d['p2_desc'] ?? 'Lisensi penuh untuk seluruh simulasi & materi ujian.'; ?></p>
                        <h2 class="fw-800 mb-4 price-val" style="color: var(--accent-indigo);"><?= $d['p2_price'] ?? 'Rp150k'; ?></h2>
                        <ul class="list-unstyled text-start mb-5 lh-lg fw-bold text-dark">
                            <li><i class="fas fa-check-circle me-2" style="color: var(--accent-indigo);"></i> <?= $d['p2_f1'] ?? 'Akses Psikotes & Akademik'; ?></li>
                            <li><i class="fas fa-check-circle me-2" style="color: var(--accent-indigo);"></i> <?= $d['p2_f2'] ?? 'Kunci Jawaban & Pembahasan'; ?></li>
                            <li><i class="fas fa-check-circle me-2" style="color: var(--accent-indigo);"></i> <?= $d['p2_f3'] ?? 'Sistem Peringkat Nasional'; ?></li>
                            <li><i class="fas fa-check-circle me-2" style="color: var(--accent-indigo);"></i> <?= $d['p2_f4'] ?? 'Soal Prediksi Eksklusif H-7'; ?></li>
                        </ul>
                        <a href="pages/register_user.php" class="btn btn-premium w-100 rounded-pill fw-bold py-3">Daftar Sekarang <i class="fas fa-lock ms-2 opacity-50"></i></a>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pricing-card">
                        <h5 class="fw-800 mb-3 text-dark"><?= $d['p3_title'] ?? 'Paket Akademik'; ?></h5>
                        <p class="small text-muted mb-4"><?= $d['p3_desc'] ?? 'Fokus pada peningkatan nalar, logika & wawasan.'; ?></p>
                        <h2 class="fw-800 mb-4 text-primary-dark price-val"><?= $d['p3_price'] ?? 'Rp100k'; ?></h2>
                        <ul class="list-unstyled text-start mb-5 lh-lg fw-500 text-muted">
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p3_f1'] ?? 'Penalaran Numerik'; ?></li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p3_f2'] ?? 'Bahasa Inggris Lanjut'; ?></li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p3_f3'] ?? 'Pengetahuan Umum (PU)'; ?></li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> <?= $d['p3_f4'] ?? 'Wawasan Kebangsaan (WK)'; ?></li>
                        </ul>
                        <a href="pages/register_user.php" class="btn btn-light w-100 rounded-pill fw-bold py-3 border">Pilih Paket</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="py-5 bg-light mt-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="section-title"><?= $d['faq_section_title'] ?? 'Ada Pertanyaan?'; ?></h2>
                    <p class="text-muted mb-4">Temukan jawaban atas pertanyaan yang paling sering diajukan oleh calon peserta didik kami.</p>
                    <div class="d-flex align-items-center gap-3 bg-white p-3 rounded-4 border shadow-sm" style="max-width: 300px;">
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle"><i class="fab fa-whatsapp fs-4"></i></div>
                        <div>
                            <p class="mb-0 small fw-bold text-muted">Masih butuh bantuan?</p>
                            <a href="<?= $wa_link ?>" class="text-dark fw-800 text-decoration-none">Hubungi Support</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1"><?= $d['faq1_q'] ?? 'Berapa lama masa aktif lisensi paket?'; ?></button>
                            </h2>
                            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <.accordion-body class="text-muted lh-lg"><?= $d['faq1_a'] ?? 'Masa aktif paket adalah 30 hari kalender sejak tanggal pembayaran dikonfirmasi oleh sistem. Anda dapat melakukan perpanjangan paket kapan saja tanpa kehilangan history nilai Anda.'; ?></div>
                            </div>
                        </div>
                        <div class="accordion-item shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2"><?= $d['faq2_q'] ?? 'Apakah platform ini kompatibel dengan Smartphone?'; ?></button>
                            </h2>
                            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted lh-lg"><?= $d['faq2_a'] ?? 'Tentu. Sistem kami menggunakan arsitektur web responsif yang dirancang khusus untuk kenyamanan maksimal saat diakses melalui Smartphone, Tablet, maupun PC/Laptop.'; ?></div>
                            </div>
                        </div>
                        <div class="accordion-item shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3"><?= $d['faq3_q'] ?? 'Seberapa akurat soal-soal simulasi yang diberikan?'; ?></button>
                            </h2>
                            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted lh-lg"><?= $d['faq3_a'] ?? 'Tim akademik kami melakukan kurasi dan pembaruan bank soal secara berkala menyesuaikan dengan kisi-kisi dan silabus ujian penerimaan POLRI terbaru tahun 2026.'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark pt-5" style="background: var(--primary-dark) !important;">
        <div class="container py-5 text-white text-opacity-75">
            <div class="row g-5">
                <div class="col-lg-4 pe-lg-5">
                    <h4 class="fw-800 text-white mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-shield-halved" style="color: #60a5fa;"></i> MPA Elite
                    </h4>
                    <p class="small lh-lg mb-4"><?= $d['footer_text'] ?? 'Platform evaluasi dan simulasi persiapan penerimaan Polri terbaik dengan analitik data presisi.'; ?></p>
                    <div class="d-flex gap-3">
                        <a href="<?= $d['soc_ig'] ?? '#'; ?>" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="fab fa-instagram"></i></a>
                        <a href="<?= $d['soc_fb'] ?? '#'; ?>" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= $d['soc_tk'] ?? '#'; ?>" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wider" style="font-size: 0.8rem;">Platform</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-3"><a href="#" class="text-white text-opacity-75 text-decoration-none hover-white">Beranda Utama</a></li>
                        <li class="mb-3"><a href="#bobot" class="text-white text-opacity-75 text-decoration-none hover-white">Sistem Penilaian</a></li>
                        <li class="mb-3"><a href="#harga" class="text-white text-opacity-75 text-decoration-none hover-white">Biaya Investasi</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wider" style="font-size: 0.8rem;">Dukungan</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-3"><a href="#faq" class="text-white text-opacity-75 text-decoration-none hover-white">Pusat Bantuan (FAQ)</a></li>
                        <li class="mb-3"><a href="<?= $wa_link ?>" class="text-white text-opacity-75 text-decoration-none hover-white">Kontak Admin</a></li>
                        <li class="mb-3"><a href="pages/login_user.php" class="text-white text-opacity-75 text-decoration-none hover-white">Portal Siswa</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wider" style="font-size: 0.8rem;">Keamanan Transaksi</h6>
                    <p class="small mb-3">Kami mendukung pembayaran yang aman dan terenkripsi melalui:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-20 px-3 py-2 fw-500">QRIS</span>
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-20 px-3 py-2 fw-500">Bank Transfer</span>
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-20 px-3 py-2 fw-500">E-Wallet</span>
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-20 px-3 py-2 fw-500">Retail Outlet</span>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4 border-white border-opacity-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white text-opacity-50">
                <p class="mb-0">© 2026 Manakarra Police Academy Hub. Hak Cipta Dilindungi.</p>
                <p class="mb-0 mt-2 mt-md-0">Sistem Engine by <span class="fw-bold text-white">MPA Elite</span></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi Animasi AOS
        AOS.init({ duration: 800, once: true, offset: 50 });

        // Efek Glass Navbar saat di-scroll
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNav');
            const navIcon = document.getElementById('navIcon');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.classList.remove('navbar-dark-top');
                navIcon.classList.remove('text-white');
                navIcon.classList.add('text-dark');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.add('navbar-dark-top');
                navIcon.classList.add('text-white');
                navIcon.classList.remove('text-dark');
            }
        });
    </script>
</body>
</html>