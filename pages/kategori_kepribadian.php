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

// 2. Ambil Status Kartu (Global Control dari Tabel Kontrol)
$sql_card = "SELECT * FROM kontrol_card";
$result_card = $conn->query($sql_card);
$cards = [];
while ($row = $result_card->fetch_assoc()) {
    $cards[$row['nama_card']] = $row['status'];
}

// 3. Logika Filter Paket Berdasarkan Hak Akses Admin
$view = isset($_GET['view']) ? $_GET['view'] : 'main';
$packages = [];

if ($view == 'bintara' && $user_id) {
    // Sinkronisasi dengan tabel user_access: Hanya tampilkan paket yang sudah dicentang admin
    $uid = $conn->real_escape_string($user_id);
    $query_pkg = "SELECT a.paket_id, p.nama_paket, p.deskripsi, p.link 
              FROM user_access a 
              LEFT JOIN kepribadian_bintara p ON a.paket_id = p.id 
              WHERE a.user_id = '$uid' 
              AND a.halaman_kategori = 'kepribadian'";
    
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
    <title>Kepribadian - Assessment Hub | MPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .premium-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 28px;
            padding: 2.5rem; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .premium-card:hover {
            transform: translateY(-10px); border-color: #f59e0b;
            box-shadow: 0 25px 50px -12px rgba(245, 158, 11, 0.15);
        }
        .icon-box {
            width: 64px; height: 64px; border-radius: 20px; display: flex;
            align-items: center; justify-content: center; font-size: 1.75rem;
        }
        .btn-start {
            background: #0f172a; color: white; border-radius: 18px;
            transition: all 0.3s ease; font-weight: 700;
        }
        .premium-card:hover .btn-start { background: #f59e0b; }
        .disabled-state { opacity: 0.6; filter: grayscale(1); cursor: not-allowed; }
    </style>
</head>
<body class="p-6 md:p-12 min-h-screen">

    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-16">
            <button onclick="location.href='<?php echo ($view == 'main') ? 'dashboard_casis.php' : 'kategori_kepribadian.php'; ?>'" 
                    class="group flex items-center gap-3 text-xs font-bold text-slate-400 hover:text-orange-600 transition-all">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> 
                <?php echo ($view == 'main') ? 'KEMBALI KE DASHBOARD' : 'KEMBALI KE KATEGORI'; ?>
            </button>
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></div>
                <span class="text-[10px] font-black text-slate-400 tracking-widest uppercase">Member Hub Active</span>
            </div>
        </div>

        <?php if ($view == 'main'): ?>
            <header class="mb-12 border-l-4 border-orange-500 pl-6">
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight uppercase">Tes <span class="text-orange-500">Kepribadian</span></h1>
                <p class="text-slate-500 text-sm mt-1 font-medium">Evaluasi Profil Karakter dan Kesiapan Mental Seleksi</p>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="premium-card <?php echo !$cards['akpol2'] ? 'disabled-state' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['akpol2'] ? "location.href='#'" : ""; ?>">
                    <div class="flex justify-between items-start mb-6">
                        <div class="icon-box bg-orange-50 text-orange-600"><i class="fas fa-user-tie"></i></div>
                        <span class="text-[10px] font-black px-4 py-1.5 rounded-full <?php echo $cards['akpol2'] ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-400'; ?>">
                            <?php echo $cards['akpol2'] ? 'READY' : 'LOCKED'; ?>
                        </span>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">AKPOL</h2>
                    <p class="text-sm text-slate-500 leading-relaxed">Profil kepemimpinan dan integritas calon Perwira Polri.</p>
                </div>

                <div class="premium-card <?php echo !$cards['bintara2'] ? 'disabled-state' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['bintara2'] ? "location.href='?view=bintara'" : ""; ?>">
                    <div class="flex justify-between items-start mb-6">
                        <div class="icon-box bg-amber-50 text-amber-600"><i class="fas fa-heart-pulse"></i></div>
                        <span class="text-[10px] font-black px-4 py-1.5 rounded-full <?php echo $cards['bintara2'] ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-400'; ?>">
                            <?php echo $cards['bintara2'] ? 'READY' : 'LOCKED'; ?>
                        </span>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">BINTARA</h2>
                    <p class="text-sm text-slate-500 leading-relaxed">Stabilitas emosi dan penyesuaian diri Bintara PTU & Brimob.</p>
                </div>

                <div class="premium-card <?php echo !$cards['tamtama2'] ? 'disabled-state' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['tamtama2'] ? "location.href='#'" : ""; ?>">
                    <div class="flex justify-between items-start mb-6">
                        <div class="icon-box bg-yellow-50 text-yellow-600"><i class="fas fa-fingerprint"></i></div>
                        <span class="text-[10px] font-black px-4 py-1.5 rounded-full <?php echo $cards['tamtama2'] ? 'bg-yellow-100 text-yellow-600' : 'bg-slate-100 text-slate-400'; ?>">
                            <?php echo $cards['tamtama2'] ? 'READY' : 'LOCKED'; ?>
                        </span>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">TAMTAMA</h2>
                    <p class="text-sm text-slate-500 leading-relaxed">Penilaian karakter dasar dan loyalitas jenjang Tamtama.</p>
                </div>
            </div>

        <?php elseif ($view == 'bintara'): ?>
            <header class="mb-12">
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Modul <span class="text-orange-500">Kepribadian</span> Bintara</h1>
                <p class="text-slate-500 mt-2 font-medium">Daftar paket simulasi yang diizinkan untuk akun Anda.</p>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($packages as $package): ?>
                    <div class="premium-card flex flex-col h-full group">
                        <div class="icon-box bg-slate-50 text-slate-400 mb-8 transition-colors group-hover:bg-orange-50 group-hover:text-orange-600">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-3 tracking-tight"><?= htmlspecialchars($package['nama_paket']) ?></h2>
                        <p class="text-slate-500 text-sm flex-grow mb-8 leading-relaxed"><?= htmlspecialchars($package['deskripsi']) ?></p>
                        
                        <div class="pt-6 border-t border-slate-50">
                            <a href="<?= $package['link'] ?>" class="btn-start w-full py-4 flex items-center justify-center gap-3 shadow-lg shadow-slate-100 uppercase tracking-tighter text-xs">
                                KERJAKAN PAKET <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if(empty($packages)): ?>
                    <div class="col-span-full py-32 text-center border-2 border-dashed border-slate-200 rounded-[3rem] bg-white">
                        <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-user-lock text-orange-200 text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 tracking-tight">Akses Paket Terkunci</h3>
                        <p class="text-slate-400 mt-2 max-w-xs mx-auto text-sm font-medium">Modul kepribadian belum diaktifkan oleh Admin. Silakan hubungi pusat bantuan untuk aktivasi.</p>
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