<?php
session_start(); 

// 1. Koneksi Database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID User dari session login
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// 2. Ambil Status Kartu (Global Control)
$sql_card = "SELECT * FROM kontrol_card";
$result_card = $conn->query($sql_card);
$cards = [];
while ($row = $result_card->fetch_assoc()) {
    $cards[$row['nama_card']] = $row['status'];
}

// 3. Logika Filter Paket Berdasarkan Hak Akses
$selected_category = isset($_GET['view']) ? $_GET['view'] : null;
$packages = [];

if ($selected_category == 'bintara' && $user_id) {
    // Hanya mengambil paket dari tabel kecerdasan_bintara yang ID-nya ada di tabel user_access untuk user ini
    $uid = $conn->real_escape_string($user_id);
    $query_pkg = "SELECT p.* FROM kecerdasan_bintara p 
                  INNER JOIN user_access a ON p.id = a.paket_id 
                  WHERE a.user_id = '$uid' 
                  AND a.halaman_kategori = 'kecerdasan'";
    
    $result_pkg = $conn->query($query_pkg);
    if ($result_pkg && $result_pkg->num_rows > 0) {
        while ($row = $result_pkg->fetch_assoc()) {
            $packages[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kecerdasan - Professional Hub | MPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .premium-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 28px;
            padding: 2rem; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .premium-card:hover {
            transform: translateY(-10px); border-color: #4f46e5;
            box-shadow: 0 25px 50px -12px rgba(79, 70, 229, 0.12);
        }
        .icon-box {
            width: 60px; height: 60px; border-radius: 18px; display: flex;
            align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .btn-start {
            background: #0f172a; color: white; border-radius: 18px;
            transition: all 0.3s ease; font-weight: 700;
        }
        .premium-card:hover .btn-start { background: #4f46e5; }
        .disabled-state { opacity: 0.6; filter: grayscale(1); cursor: not-allowed; }
    </style>
</head>
<body class="p-6 md:p-12 min-h-screen">

    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-16">
            <button onclick="location.href='<?php echo $selected_category ? 'kategori_kecerdasan.php' : 'dashboard_casis.php'; ?>'" 
                    class="group flex items-center gap-3 text-xs font-bold text-slate-400 hover:text-indigo-600 transition-all">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> 
                <?php echo $selected_category ? 'KEMBALI KE JENJANG' : 'KEMBALI KE DASHBOARD'; ?>
            </button>
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></div>
                <span class="text-[10px] font-black text-slate-400 tracking-widest uppercase">System Online</span>
            </div>
        </div>

        <?php if (!$selected_category): ?>
            <header class="mb-12">
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight uppercase">Tes <span class="text-indigo-600">Kecerdasan</span></h1>
                <p class="text-slate-500 text-sm mt-2 font-medium">Pilih jenjang pendidikan untuk melihat paket simulasi Anda.</p>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="premium-card <?php echo !$cards['akpol1'] ? 'disabled-state' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['akpol1'] ? "location.href='?view=akpol'" : ""; ?>">
                    <div class="flex justify-between items-start mb-6">
                        <div class="icon-box bg-indigo-50 text-indigo-600"><i class="fas fa-graduation-cap"></i></div>
                        <span class="text-[10px] font-black px-4 py-1.5 rounded-full <?php echo $cards['akpol1'] ? 'bg-indigo-100 text-indigo-600' : 'bg-slate-100 text-slate-400'; ?>">
                            <?php echo $cards['akpol1'] ? 'AKTIF' : 'TERKUNCI'; ?>
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-2 tracking-tight">AKPOL</h2>
                    <p class="text-xs text-slate-500 leading-relaxed">Simulasi kecerdasan tingkat perwira dengan fokus logika analitis.</p>
                </div>

                <div class="premium-card <?php echo !$cards['bintara'] ? 'disabled-state' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['bintara'] ? "location.href='?view=bintara'" : ""; ?>">
                    <div class="flex justify-between items-start mb-6">
                        <div class="icon-box bg-cyan-50 text-cyan-600"><i class="fas fa-user-shield"></i></div>
                        <span class="text-[10px] font-black px-4 py-1.5 rounded-full <?php echo $cards['bintara'] ? 'bg-cyan-100 text-cyan-600' : 'bg-slate-100 text-slate-400'; ?>">
                            <?php echo $cards['bintara'] ? 'AKTIF' : 'TERKUNCI'; ?>
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-2 tracking-tight">BINTARA</h2>
                    <p class="text-xs text-slate-500 leading-relaxed">Latihan kecerdasan umum, numerik, dan figural untuk jenjang Bintara.</p>
                </div>

                <div class="premium-card <?php echo !$cards['tamtama'] ? 'disabled-state' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['tamtama'] ? "location.href='?view=tamtama'" : ""; ?>">
                    <div class="flex justify-between items-start mb-6">
                        <div class="icon-box bg-emerald-50 text-emerald-600"><i class="fas fa-person-military-pointing"></i></div>
                        <span class="text-[10px] font-black px-4 py-1.5 rounded-full <?php echo $cards['tamtama'] ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400'; ?>">
                            <?php echo $cards['tamtama'] ? 'AKTIF' : 'TERKUNCI'; ?>
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-2 tracking-tight">TAMTAMA</h2>
                    <p class="text-xs text-slate-500 leading-relaxed">Uji ketelitian dan kemampuan dasar untuk seleksi Tamtama Polri.</p>
                </div>
            </div>

        <?php elseif ($selected_category == 'bintara'): ?>
            <header class="mb-12">
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Modul <span class="text-indigo-600">Bintara</span></h1>
                <p class="text-slate-500 mt-2 font-medium">Menampilkan paket soal yang telah diberikan oleh instruktur.</p>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($packages as $package): ?>
                    <div class="premium-card flex flex-col h-full group">
                        <div class="icon-box bg-slate-50 text-slate-400 mb-8 transition-colors group-hover:bg-indigo-50 group-hover:text-indigo-600">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-3 tracking-tight"><?= htmlspecialchars($package['nama_paket']) ?></h2>
                        <p class="text-slate-500 text-sm flex-grow mb-8 leading-relaxed"><?= htmlspecialchars($package['deskripsi']) ?></p>
                        
                        <div class="pt-6 border-t border-slate-50">
                            <a href="<?= $package['link'] ?>" class="btn-start w-full py-4 flex items-center justify-center gap-3 shadow-lg shadow-slate-100">
                                MULAI SIMULASI <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if(empty($packages)): ?>
                    <div class="col-span-full py-24 text-center border-2 border-dashed border-slate-200 rounded-[3rem] bg-white">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-folder-open text-slate-300 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">Paket Belum Tersedia</h3>
                        <p class="text-slate-400 mt-2 max-w-xs mx-auto text-sm">Anda belum memiliki izin akses untuk paket di kategori ini. Silakan hubungi admin untuk aktivasi modul.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <footer class="mt-24 text-center pb-12">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">&copy; 2026 Manakarra Assessment System</p>
        </footer>
    </div>
</body>
</html>