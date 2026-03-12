<?php
session_start();

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header("Location: login_user.php");
    exit();
}
$user_id = $_SESSION['user_id'];

require 'config.php';require 'config.php';

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 3. Ambil Data User & Validasi Paket Utama
$query_user = "SELECT package FROM users WHERE id = '$user_id'";
$res_user = $conn->query($query_user);
$userData = $res_user->fetch_assoc();
$user_package = $userData['package'] ?? 'Gratis';

$is_full_access = ($user_package === 'Full Access');

$has_akademik  = ($user_package === 'Akademik' || $is_full_access);
$has_psikologi = ($user_package === 'Psikologi' || $is_full_access);
$has_lainnya   = ($is_full_access);

// 4. Ambil Status Kontrol Card (Jadwal dari Admin)
$sql_kontrol = "SELECT * FROM kontrol_card";
$res_kontrol = $conn->query($sql_kontrol);
$db_cards = [];
if ($res_kontrol) {
    while ($row = $res_kontrol->fetch_assoc()) {
        $db_cards[$row['nama_card']] = $row;
    }
}

// 5. AMBIL NAMA KATEGORI DINAMIS (Fitur Baru)
$sql_menu = "SELECT kode_menu, nama_menu FROM kategori_menu";
$res_menu = $conn->query($sql_menu);
$nama_tampil = [];
if ($res_menu) {
    while ($row = $res_menu->fetch_assoc()) {
        $nama_tampil[$row['kode_menu']] = $row['nama_menu'];
    }
}

/**
 * 6. Fungsi Helper Akses Paket
 */
function checkAccess($conn, $user_id, $kategori, $paket_id) {
    $stmt = $conn->prepare("SELECT id FROM user_access WHERE user_id = ? AND halaman_kategori = ? AND paket_id = ?");
    $stmt->bind_param("isi", $user_id, $kategori, $paket_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return ($result->num_rows > 0);
}

// Konfigurasi Data Akademik dengan Nama Dinamis
$akademik_data = [
    'PENGETAHUAN UMUM' => [
        'title' => $nama_tampil['Pengetahuan Umum'] ?? 'Pengetahuan Umum', 
        'icon' => 'fa-globe', 'color' => 'blue', 'db_key' => 'pengetahuan_umum',
        'map' => [
            1 => ['nama' => 'Paket 1: Dasar', 'link' => 'halaman_pengetahuan_umum.php'],
            2 => ['nama' => 'Paket 2: Menengah', 'link' => 'halaman_pengetahuan_umum_paket2.php'],
            3 => ['nama' => 'Paket 3: Premium', 'link' => 'halaman_pengetahuan_umum_paket3.php'],
            4 => ['nama' => 'Paket 4: Eksklusif', 'link' => 'halaman_pengetahuan_umum_paket4.php'],
            5 => ['nama' => 'Paket 5: Final Master', 'link' => 'halaman_pengetahuan_umum_paket5.php'],
        ]
    ],
    'WAWASAN KEBANGSAAN' => [
        'title' => $nama_tampil['Wawasan Kebangsaan'] ?? 'Wawasan Kebangsaan', 
        'icon' => 'fa-shield-halved', 'color' => 'emerald', 'db_key' => 'wawasan_kebangsaan',
        'map' => [
            1 => ['nama' => 'Paket 1: Pilar Negara', 'link' => 'halaman_wawasan_kebangsaan.php'],
            2 => ['nama' => 'Paket 2: Sejarah', 'link' => 'halaman_wawasan_kebangsaan_paket2.php'],
            3 => ['nama' => 'Paket 3: Bela Negara', 'link' => 'halaman_wawasan_kebangsaan_paket3.php'],
            4 => ['nama' => 'Paket 4: Integritas Nasional', 'link' => 'halaman_wawasan_kebangsaan_paket4.php'],
            5 => ['nama' => 'Paket 5: Final Evaluation', 'link' => 'halaman_wawasan_kebangsaan_paket5.php'],
        ]
    ],
    'NUMERIK' => [
        'title' => $nama_tampil['Matematika'] ?? 'Matematika', 
        'icon' => 'fa-calculator', 'color' => 'indigo', 'db_key' => 'matematika',
        'map' => [
            1 => ['nama' => 'Paket 1: Aritmatika Dasar', 'link' => 'halaman_matematika_paket1.php'],
            2 => ['nama' => 'Paket 2: Aljabar & Logika', 'link' => 'halaman_matematika_paket2.php'],
            3 => ['nama' => 'Paket 3: Geometri & Ruang', 'link' => 'halaman_matematika_paket3.php'],
            4 => ['nama' => 'Paket 4: Statistik & Data', 'link' => 'halaman_matematika_paket4.php'],
            5 => ['nama' => 'Paket 5: Advance Quantitative', 'link' => 'halaman_matematika_paket5.php'],
        ]
    ],
    'BAHASA INGGRIS' => [
        'title' => $nama_tampil['Bahasa Inggris'] ?? 'Bahasa Inggris', 
        'icon' => 'fa-language', 'color' => 'rose', 'db_key' => 'bahasa_inggris',
        'map' => [
            1 => ['nama' => 'Paket 1: Basic Structure', 'link' => 'halaman_bahasa_inggris.php'],
            2 => ['nama' => 'Paket 2: Reading Comprehension', 'link' => 'halaman_bahasa_inggris_paket2.php'],
            3 => ['nama' => 'Paket 3: Advanced Grammar', 'link' => 'halaman_bahasa_inggris_paket3.php'],
            4 => ['nama' => 'Paket 4: Vocabulary & Context', 'link' => 'halaman_bahasa_inggris_paket4.php'],
            5 => ['nama' => 'Paket 5: Master Simulation', 'link' => 'halaman_bahasa_inggris_paket5.php'],
        ]
    ]
];

// 7. Ambil Data Psikologi
$uid = $conn->real_escape_string($user_id);
$pkgs_kecerdasan = $conn->query("SELECT p.*, a.id as access_id FROM kecerdasan_bintara p LEFT JOIN user_access a ON p.id = a.paket_id AND a.user_id = '$uid' AND a.halaman_kategori = 'kecerdasan' ORDER BY p.id ASC");
$pkgs_kepribadian = $conn->query("SELECT p.*, a.id as access_id FROM kepribadian_bintara p LEFT JOIN user_access a ON p.id = a.paket_id AND a.user_id = '$uid' AND a.halaman_kategori = 'kepribadian' ORDER BY p.id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT Portal - Integrated Master</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Skalakan seluruh body ke 67% */
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            zoom: 67%; 
            -moz-transform: scale(0.67); 
            -moz-transform-origin: top center;
        }
        
        /* Animasi Transisi Tab */
        .tab-content { display: none; opacity: 0; transform: translateY(10px); transition: all 0.4s ease; }
        .tab-content.active { display: block; opacity: 1; transform: translateY(0); animation: fadeIn 0.5s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        /* State Navigasi Aktif */
        .nav-active { background: #1e293b !important; color: white !important; box-shadow: 0 10px 25px -5px rgba(30, 41, 59, 0.4); }
        
        /* Desain Kartu & Lock */
        .locked-card { opacity: 0.7; filter: grayscale(0.5); position: relative; }
        .locked-card::after { content: ''; position: absolute; inset: 0; background: rgba(248, 250, 252, 0.4); border-radius: inherit; z-index: 5; cursor: not-allowed; }
        
        /* CSS Lama untuk tab Psikologi & Lainnya yang belum diubah */
        .premium-card-old { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid #ffffff; border-radius: 28px; transition: all 0.4s ease; display: flex; flex-direction: column; }
        .premium-card-old:hover:not(.locked-card) { transform: translateY(-8px); border-color: #3b82f6; box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.15); }
        .locked-item-old { background: #f1f5f9 !important; border-color: #e2e8f0 !important; cursor: not-allowed; }
    </style>
</head>
<body class="relative min-h-screen bg-slate-50 overflow-x-hidden selection:bg-blue-500 selection:text-white pb-20">

    <div class="fixed top-[-20%] left-[-10%] w-[500px] h-[500px] bg-blue-400/20 rounded-full blur-[100px] pointer-events-none -z-10"></div>
    <div class="fixed bottom-[-20%] right-[-10%] w-[600px] h-[600px] bg-indigo-400/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

    <div class="p-6 md:p-12 relative z-10">
        <div class="max-w-7xl mx-auto flex justify-between items-center mb-16">
            <button onclick="location.href='dashboard_casis.php'" class="bg-white/80 backdrop-blur-md border border-white/50 py-3 px-6 rounded-2xl flex items-center gap-3 font-bold text-xs uppercase text-slate-500 hover:text-slate-900 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <i class="fas fa-arrow-left"></i> Dashboard Utama
            </button>
            <div class="bg-white/80 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/50 flex items-center gap-3 shadow-sm">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest leading-none">
                    Paket: <span class="text-slate-800"><?= htmlspecialchars($user_package) ?></span>
                </p>
            </div>
        </div>

        <div class="max-w-4xl mx-auto flex flex-wrap justify-center gap-3 mb-20 bg-white/60 p-2.5 rounded-[2rem] border border-white shadow-sm backdrop-blur-xl">
            <button onclick="openTab('utama')" id="btn-utama" class="tab-btn nav-active px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Overview</button>
            <button onclick="openTab('akademik')" id="btn-akademik" class="tab-btn <?= !$has_akademik ? 'opacity-40 cursor-not-allowed' : 'bg-transparent text-slate-500 hover:bg-slate-100/50 hover:text-slate-800' ?> px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Akademik</button>
            <button onclick="openTab('psikologi')" id="btn-psikologi" class="tab-btn <?= !$has_psikologi ? 'opacity-40 cursor-not-allowed' : 'bg-transparent text-slate-500 hover:bg-slate-100/50 hover:text-slate-800' ?> px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Psikologi</button>
            <button onclick="openTab('lainnya')" id="btn-lainnya" class="tab-btn <?= !$has_lainnya ? 'opacity-40 cursor-not-allowed' : 'bg-transparent text-slate-500 hover:bg-slate-100/50 hover:text-slate-800' ?> px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Lainnya</button>
        </div>

        <div class="max-w-7xl mx-auto">
            
            <div id="utama" class="tab-content active">
                <div class="text-center mb-16">
                    <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
                        Platform <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">Simulasi CAT</span>
                    </h1>
                    <p class="text-slate-500 text-lg max-w-2xl mx-auto font-medium leading-relaxed">Persiapkan diri Anda dengan sistem evaluasi cerdas yang terintegrasi standar nasional.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    <div onclick="openTab('akademik')" class="relative bg-white/70 backdrop-blur-2xl p-10 rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(59,130,246,0.15)] hover:-translate-y-2 transition-all duration-500 cursor-pointer group overflow-hidden <?= !$has_akademik ? 'locked-card' : '' ?>">
                        <?php if(!$has_akademik): ?>
                            <div class="absolute top-8 right-8 bg-slate-900/5 backdrop-blur-md text-slate-500 text-[10px] font-bold px-4 py-2 rounded-full border border-slate-200/50 z-10 uppercase tracking-widest"><i class="fas fa-lock mr-1.5"></i> Locked</div>
                        <?php endif; ?>
                        
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-50 to-blue-100/50 text-blue-600 rounded-[1.5rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="fas fa-book-open"></i>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors duration-300 tracking-tight">Akademik</h2>
                        <p class="text-slate-500 text-sm mb-10 leading-relaxed">Materi komprehensif mencakup Pengetahuan Umum, Wawasan Kebangsaan, Matematika, dan Bahasa Inggris.</p>
                        
                        <div class="flex items-center text-sm font-bold text-blue-600 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                            Akses Modul <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1.5 transition-transform duration-300"></i>
                        </div>
                    </div>

                    <div onclick="openTab('psikologi')" class="relative bg-white/70 backdrop-blur-2xl p-10 rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(99,102,241,0.15)] hover:-translate-y-2 transition-all duration-500 cursor-pointer group overflow-hidden <?= !$has_psikologi ? 'locked-card' : '' ?>">
                        <?php if(!$has_psikologi): ?>
                            <div class="absolute top-8 right-8 bg-slate-900/5 backdrop-blur-md text-slate-500 text-[10px] font-bold px-4 py-2 rounded-full border border-slate-200/50 z-10 uppercase tracking-widest"><i class="fas fa-lock mr-1.5"></i> Locked</div>
                        <?php endif; ?>
                        
                        <div class="w-20 h-20 bg-gradient-to-br from-indigo-50 to-indigo-100/50 text-indigo-600 rounded-[1.5rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="fas fa-brain"></i>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-indigo-600 transition-colors duration-300 tracking-tight">Psikologi</h2>
                        <p class="text-slate-500 text-sm mb-10 leading-relaxed">Simulasi evaluasi psikometrik mendalam meliputi uji kecerdasan, kecermatan, dan kepribadian adaptif.</p>
                        
                        <div class="flex items-center text-sm font-bold text-indigo-600 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                            Akses Modul <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1.5 transition-transform duration-300"></i>
                        </div>
                    </div>

                    <div onclick="openTab('lainnya')" class="relative bg-white/70 backdrop-blur-2xl p-10 rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(245,158,11,0.15)] hover:-translate-y-2 transition-all duration-500 cursor-pointer group overflow-hidden <?= !$has_lainnya ? 'locked-card' : '' ?>">
                        <?php if(!$has_lainnya): ?>
                            <div class="absolute top-8 right-8 bg-slate-900/5 backdrop-blur-md text-slate-500 text-[10px] font-bold px-4 py-2 rounded-full border border-slate-200/50 z-10 uppercase tracking-widest"><i class="fas fa-lock mr-1.5"></i> Locked</div>
                        <?php endif; ?>
                        
                        <div class="w-20 h-20 bg-gradient-to-br from-amber-50 to-amber-100/50 text-amber-600 rounded-[1.5rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-amber-600 transition-colors duration-300 tracking-tight">Menu Khusus</h2>
                        <p class="text-slate-500 text-sm mb-10 leading-relaxed">Akses pendukung tambahan seperti Passhand interaktif, Mental Ideologi, PMK, dan Mode Belajar Mandiri.</p>
                        
                        <div class="flex items-center text-sm font-bold text-amber-600 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                            Akses Modul <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1.5 transition-transform duration-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div id="akademik" class="tab-content">
                <?php if ($has_akademik): ?>
                <div class="text-center mb-16">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4 tracking-tight">Kategori <span class="text-blue-600">Akademik</span></h1>
                    <p class="text-slate-500 font-medium max-w-xl mx-auto">Pilih mata pelajaran yang ingin Anda evaluasi hari ini.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                    <?php foreach ($akademik_data as $key => $kat): 
                        $is_off_card = (isset($db_cards[$key]) && $db_cards[$key]['status'] == 0);
                        $c = $kat['color'];
                    ?>
                        <div class="relative bg-white/70 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white shadow-sm hover:shadow-xl transition-all duration-500 <?= $is_off_card ? 'locked-card' : '' ?>">
                            
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-14 h-14 rounded-[1.2rem] bg-gradient-to-br from-<?= $c ?>-50 to-<?= $c ?>-100 flex items-center justify-center text-<?= $c ?>-600 shadow-inner">
                                    <i class="fas <?= $kat['icon'] ?> text-2xl"></i>
                                </div>
                                <h3 class="text-xl font-extrabold text-slate-800 tracking-tight leading-tight"><?= str_replace(' ', '<br>', $kat['title']) ?></h3>
                            </div>

                            <div class="space-y-3">
                                <?php for ($id = 1; $id <= 5; $id++): 
                                    $p_info = $kat['map'][$id] ?? null;
                                    if ($p_info): 
                                        $is_active = checkAccess($conn, $user_id, $kat['db_key'], $id);
                                        $is_locked = !$is_active || $is_off_card;
                                ?>
                                    <a href="<?= $is_locked ? 'javascript:void(0)' : $p_info['link'] ?>" 
                                       onclick="<?= $is_locked ? "alert('Paket terkunci. Silakan hubungi admin untuk aktivasi modul ini.')" : "" ?>"
                                       class="group relative flex items-center justify-between p-4 rounded-2xl border transition-all duration-300 overflow-hidden 
                                       <?= $is_locked 
                                            ? 'bg-slate-50 border-slate-100 cursor-not-allowed opacity-75' 
                                            : 'bg-white/50 border-white hover:border-'.$c.'-200 hover:bg-white hover:shadow-lg hover:shadow-'.$c.'-500/10' ?>">
                                        
                                        <?php if(!$is_locked): ?>
                                            <div class="absolute inset-0 bg-gradient-to-r from-<?= $c ?>-50/0 via-<?= $c ?>-50/0 to-<?= $c ?>-50/40 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        <?php endif; ?>

                                        <div class="relative flex items-center gap-3 z-10">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center transition-colors 
                                                <?= $is_locked 
                                                    ? 'bg-slate-200 text-slate-400' 
                                                    : 'bg-'.$c.'-50 text-'.$c.'-500 group-hover:bg-'.$c.'-500 group-hover:text-white' ?>">
                                                <?php if($is_locked): ?>
                                                    <i class="fas fa-lock text-[10px]"></i>
                                                <?php else: ?>
                                                    <span class="text-xs font-bold"><?= $id ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="text-[13px] font-bold transition-colors <?= $is_locked ? 'text-slate-400' : 'text-slate-700 group-hover:text-'.$c.'-700' ?>">
                                                <?= explode(':', $p_info['nama'])[1] ?? $p_info['nama'] ?> </span>
                                        </div>
                                        
                                        <i class="fas <?= $is_locked ? 'fa-lock text-slate-300' : 'fa-chevron-right text-slate-300 group-hover:text-'.$c.'-500 group-hover:translate-x-1' ?> text-xs transition-all relative z-10"></i>
                                    </a>
                                <?php endif; endfor; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div id="psikologi" class="tab-content text-center">
                <?php if ($has_psikologi): ?>
                <h1 class="text-4xl font-extrabold text-slate-900 mb-12 tracking-tight">Eksplorasi <span class="text-indigo-600">Psikologi</span></h1>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left mb-16">
                    <?php 
                    // Menyiapkan data array menggunakan nama dinamis dari database
                    $psikologi_tryout_data = [
                        'MODUL TRYOUT TAMTAMA' => [$nama_tampil['TryOut Tamtama'] ?? 'TryOut Tamtama', 'tryout_kecerdasan_tamtama.php'], 
                        'MODUL TRYOUT BINTARA/AKPOL' => [$nama_tampil['TryOut Psikologi Bintara'] ?? 'TryOut Psikologi Bintara', 'tryout_psikologi.php']
                    ];
                    foreach($psikologi_tryout_data as $k => $v): 
                        $off = ($db_cards[$k]['status'] == 0); ?>
                        <div class="premium-card-old p-8 <?= $off ? 'locked-card' : '' ?>" onclick="<?= $off ? "alert('Modul Nonaktif')" : "location.href='".$v[1]."'" ?>">
                            <h4 class="font-bold text-slate-900 mb-2"><?= $v[0] ?></h4>
                            <button class="w-full mt-auto py-3.5 <?= $off ? 'bg-slate-400' : 'bg-slate-900' ?> text-white rounded-xl text-[10px] font-bold uppercase tracking-wider"><?= $off ? 'LOCKED' : 'MULAI UJIAN' ?></button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mb-16">
                    <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest px-4 text-left mb-6"><?= $nama_tampil['MODUL KECERMATAN'] ?? 'Modul Kecermatan' ?></h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                        <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group hover:border-rose-300 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="font-bold text-slate-900 text-base">Angka Hilang</h4>
                                <button onclick="location.href='kecermatan_angka_pro.php'" class="bg-rose-50 text-rose-600 px-5 py-2 rounded-xl text-[10px] font-bold hover:bg-rose-600 hover:text-white transition-all">MULAI</button>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">Uji fokus numerik instan untuk mengukur kecepatan reaksi angka.</p>
                        </div>
                        <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group hover:border-rose-300 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="font-bold text-slate-900 text-base">Huruf Hilang</h4>
                                <button onclick="location.href='kecermatan.php'" class="bg-rose-50 text-rose-600 px-5 py-2 rounded-xl text-[10px] font-bold hover:bg-rose-600 hover:text-white transition-all">MULAI</button>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">Ketajaman mata terhadap alfabet dan pengenalan karakter cepat.</p>
                        </div>
                        <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group hover:border-rose-300 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="font-bold text-slate-900 text-base">Simbol Hilang</h4>
                                <button onclick="location.href='kecermatan_simbol_pro.php'" class="bg-rose-50 text-rose-600 px-5 py-2 rounded-xl text-[10px] font-bold hover:bg-rose-600 hover:text-white transition-all">MULAI</button>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">Fokus tinggi pada bentuk abstrak untuk menguji ketelitian visual.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 text-left">
                    <div class="space-y-4">
                        <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest px-4 mb-6"><?= $nama_tampil['MODUL KECERDASAN'] ?? 'Modul Kecerdasan' ?></h2>
                        <?php while($p = $pkgs_kecerdasan->fetch_assoc()): 
                            $is_locked = is_null($p['access_id']); ?>
                            <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group transition-all <?= $is_locked ? 'locked-item-old opacity-70' : 'hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-500/10' ?>">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-bold text-slate-900 text-sm"><?= ($is_locked ? '<i class="fas fa-lock mr-2 text-slate-400"></i>' : '').htmlspecialchars($p['nama_paket']) ?></h4>
                                    <?php if(!$is_locked): ?>
                                        <button onclick="location.href='<?= $p['link'] ?>'" class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl text-[10px] font-bold hover:bg-indigo-600 hover:text-white transition-all">MULAI</button>
                                    <?php else: ?>
                                        <span class="text-[9px] font-black text-red-400 uppercase tracking-tighter bg-red-50 px-3 py-1.5 rounded-lg">Locked</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-[11px] text-slate-500 leading-relaxed"><?= htmlspecialchars($p['deskripsi']) ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest px-4 mb-6"><?= $nama_tampil['MODUL KEPRIBADIAN'] ?? 'Modul Kepribadian' ?></h2>
                        <?php while($p = $pkgs_kepribadian->fetch_assoc()): 
                            $is_locked = is_null($p['access_id']); ?>
                            <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group transition-all <?= $is_locked ? 'locked-item-old opacity-70' : 'hover:border-amber-300 hover:shadow-lg hover:shadow-amber-500/10' ?>">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-bold text-slate-900 text-sm"><?= ($is_locked ? '<i class="fas fa-lock mr-2 text-slate-400"></i>' : '').htmlspecialchars($p['nama_paket']) ?></h4>
                                    <?php if(!$is_locked): ?>
                                        <button onclick="location.href='<?= $p['link'] ?>'" class="bg-amber-50 text-amber-600 px-4 py-2 rounded-xl text-[10px] font-bold hover:bg-amber-500 hover:text-white transition-all">MULAI</button>
                                    <?php else: ?>
                                        <span class="text-[9px] font-black text-red-400 uppercase tracking-tighter bg-red-50 px-3 py-1.5 rounded-lg">Locked</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-[11px] text-slate-500 leading-relaxed"><?= htmlspecialchars($p['deskripsi']) ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div id="lainnya" class="tab-content text-center">
                <?php if ($has_lainnya): ?>
                <h1 class="text-4xl font-extrabold text-slate-900 mb-12 tracking-tight">Menu <span class="text-amber-500">Ekstra</span></h1>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                    <div class="premium-card-old p-8 cursor-pointer rounded-[2.5rem]" onclick="location.href='halaman_passhand.php'">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-[1.2rem] flex items-center justify-center text-xl font-bold mb-6 shadow-lg shadow-blue-500/30">PS</div>
                        <h4 class="font-bold text-slate-900 text-lg mb-2"><?= $nama_tampil['PassHand'] ?? 'PassHand' ?></h4>
                        <p class="text-sm text-slate-500 mb-6">Uji pengetahuan dengan sistem passhand interaktif.</p>
                    </div>
                    <div class="premium-card-old p-8 cursor-pointer rounded-[2.5rem]" onclick="location.href='pilih_mode_belajar.php'">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-[1.2rem] flex items-center justify-center text-xl font-bold mb-6 shadow-lg shadow-purple-500/30">MB</div>
                        <h4 class="font-bold text-slate-900 text-lg mb-2"><?= $nama_tampil['Mode Belajar'] ?? 'Mode Belajar' ?></h4>
                        <p class="text-sm text-slate-500 mb-6">Metode belajar mandiri yang adaptif dan terstruktur.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <footer class="mt-20 text-center pb-10 border-t pt-10 border-slate-200/50 relative z-10">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em]">Manakarra Assessment Hub &bull; 2026</p>
    </footer>

    <script>
        function openTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(c => {
                c.classList.remove('active');
                setTimeout(() => { if(!c.classList.contains('active')) c.style.display = 'none'; }, 400);
            });
            
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('nav-active');
                b.classList.add('bg-transparent', 'text-slate-500');
            });

            setTimeout(() => {
                const target = document.getElementById(tabId);
                target.style.display = 'block';
                // Trigger reflow to restart animation
                void target.offsetWidth; 
                target.classList.add('active');
            }, 50);

            const btn = document.getElementById('btn-' + tabId);
            btn.classList.add('nav-active');
            btn.classList.remove('bg-transparent', 'text-slate-500');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>