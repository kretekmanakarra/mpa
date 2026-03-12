<?php
// Mengambil logika koneksi dan kontrol card dari tes_lainnya.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    $cards = [
        'tryout_kecerdasan' => 0,
        'mental_ideologi' => 0,
        'pmk' => 0,
        'mb' => 0
    ];
} else {
    $sql = "SELECT * FROM kontrol_card";
    $result = $conn->query($sql);
    $cards = [];
    while ($row = $result->fetch_assoc()) {
        $cards[$row['nama_card']] = $row['status'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT Portal - Integrated Edition</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.05) 0, transparent 50%), 
                radial-gradient(at 100% 100%, rgba(99, 102, 241, 0.05) 0, transparent 50%);
            min-height: 100vh;
        }

        .premium-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 1);
            border-radius: 28px;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .premium-card:hover:not(.disabled) {
            transform: translateY(-10px);
            border-color: #3b82f6;
            box-shadow: 0 25px 50px -12px rgba(59, 130, 246, 0.15);
        }

        .disabled {
            opacity: 0.5;
            cursor: not-allowed;
            filter: grayscale(0.8);
            pointer-events: none;
        }

        .nav-active {
            background: #3b82f6 !important;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        .content-section { display: none; }
        .content-section.active { display: block; animation: fadeInUp 0.5s ease forwards; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-7xl mx-auto flex justify-between items-center mb-12">
        <button onclick="location.href='dashboard_casis.php'" class="bg-white border border-slate-200 py-3 px-8 rounded-2xl flex items-center gap-3 font-bold text-sm shadow-sm hover:border-blue-500 transition-all">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        <div class="hidden md:flex items-center gap-4">
            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
            <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Portal Aktif • TA 2026</span>
        </div>
    </div>

    <div class="max-w-5xl mx-auto flex flex-wrap justify-center gap-2 mb-16 bg-white/50 p-2 rounded-3xl border border-white/50 backdrop-blur-md">
        <button onclick="openTab('utama')" id="btn-utama" class="tab-btn nav-active px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all">UTAMA</button>
        <button onclick="location.href='halaman_akademik.php'" class="bg-transparent text-slate-500 px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all uppercase hover:text-blue-600">Akademik</button>
        <button onclick="openTab('psikologi')" id="btn-psikologi" class="tab-btn bg-transparent text-slate-500 px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all uppercase">Psikologi</button>
        <button onclick="openTab('lainnya')" id="btn-lainnya" class="tab-btn bg-transparent text-slate-500 px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all uppercase">Tes Lainnya</button>
    </div>

    <div class="max-w-6xl mx-auto">
        
        <div id="utama" class="content-section active text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6">Pilih <span class="text-blue-600">Modul Try Out</span></h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto mb-16">Persiapkan diri Anda dengan sistem simulasi CAT standar nasional.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <div onclick="location.href='halaman_akademik.php'" class="premium-card cursor-pointer group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-6 transition-all group-hover:bg-blue-600 group-hover:text-white"><i class="fas fa-book-open"></i></div>
                    <h2 class="text-2xl font-bold mb-3 text-slate-900">Akademik</h2>
                    <p class="text-slate-500 text-sm mb-6">Pengetahuan Umum, Wawasan Kebangsaan, dan mapel seleksi POLRI lainnya.</p>
                    <div class="text-blue-600 font-bold text-xs uppercase tracking-wider">Buka Modul <i class="fas fa-chevron-right ml-1"></i></div>
                </div>

                <div onclick="openTab('psikologi')" class="premium-card cursor-pointer group border-blue-100 shadow-xl shadow-blue-50">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-6 transition-all group-hover:bg-green-600 group-hover:text-white"><i class="fas fa-brain"></i></div>
                    <h2 class="text-2xl font-bold mb-3 text-slate-900">Psikologi</h2>
                    <p class="text-slate-500 text-sm mb-6">Simulasi kecerdasan, kecermatan, dan kepribadian akurat.</p>
                    <div class="text-green-600 font-bold text-xs uppercase tracking-wider">Buka Menu <i class="fas fa-chevron-right ml-1"></i></div>
                </div>

                <div onclick="openTab('lainnya')" class="premium-card cursor-pointer group">
                    <div class="w-14 h-14 bg-yellow-50 text-yellow-600 rounded-2xl flex items-center justify-center text-2xl mb-6 transition-all group-hover:bg-yellow-600 group-hover:text-white"><i class="fas fa-layer-group"></i></div>
                    <h2 class="text-2xl font-bold mb-3 text-slate-900">Lainnya</h2>
                    <p class="text-slate-500 text-sm mb-6">Paket Passhand, Mental Ideologi, hingga Mode Belajar.</p>
                    <div class="text-yellow-600 font-bold text-xs uppercase tracking-wider">Lihat Semua <i class="fas fa-chevron-right ml-1"></i></div>
                </div>
            </div>
        </div>

        <div id="psikologi" class="content-section text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-12">Modul <span class="text-indigo-600">Psikologi</span></h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div onclick="location.href='pilihan_tryout.php'" class="premium-card cursor-pointer group">
                    <div class="w-12 h-12 bg-slate-100 text-slate-900 rounded-xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all"><i class="fas fa-file-invoice"></i></div>
                    <h3 class="font-bold text-slate-900 mb-2">TryOut</h3>
                    <p class="text-xs text-slate-500 mb-6">Simulasi penuh dengan standar penilaian terbaru.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold transition-all hover:bg-indigo-600">MULAI TEST</button>
                </div>
                <div onclick="location.href='kategori_kecerdasan.php'" class="premium-card cursor-pointer group">
                    <div class="w-12 h-12 bg-slate-100 text-slate-900 rounded-xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all"><i class="fas fa-lightbulb"></i></div>
                    <h3 class="font-bold text-slate-900 mb-2">Kecerdasan</h3>
                    <p class="text-xs text-slate-500 mb-6">Latih kemampuan logika, verbal, dan numerik.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold transition-all hover:bg-indigo-600">ASAH OTAK</button>
                </div>
                <div onclick="location.href='kategori_kepribadian.php'" class="premium-card cursor-pointer group">
                    <div class="w-12 h-12 bg-slate-100 text-slate-900 rounded-xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all"><i class="fas fa-shield-heart"></i></div>
                    <h3 class="font-bold text-slate-900 mb-2">Kepribadian</h3>
                    <p class="text-xs text-slate-500 mb-6">Evaluasi stabilitas emosi dan profil karakter.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold transition-all hover:bg-indigo-600">ANALISIS</button>
                </div>
                <div onclick="location.href='pilihan_kecermatan.php'" class="premium-card cursor-pointer group">
                    <div class="w-12 h-12 bg-slate-100 text-slate-900 rounded-xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all"><i class="fas fa-timer"></i></div>
                    <h3 class="font-bold text-slate-900 mb-2">Kecermatan</h3>
                    <p class="text-xs text-slate-500 mb-6">Tingkatkan kecepatan dan ketelitian.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold transition-all hover:bg-indigo-600">UJI FOKUS</button>
                </div>
            </div>
        </div>

        <div id="lainnya" class="content-section text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-12">Kategori <span class="text-blue-600">Lainnya</span></h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div class="premium-card <?php echo !$cards['tryout_kecerdasan'] ? 'disabled' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['tryout_kecerdasan'] ? "location.href='halaman_passhand.php'" : ""; ?>">
                    <div class="w-14 h-14 bg-blue-600 text-white flex items-center justify-center rounded-2xl mb-6 text-xl font-bold">PS</div>
                    <h3 class="text-xl font-bold text-slate-900">PassHand</h3>
                    <p class="text-slate-500 text-xs mt-2">Uji pengetahuan dengan passhand yang menantang!</p>
                </div>
                <div class="premium-card <?php echo !$cards['mental_ideologi'] ? 'disabled' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['mental_ideologi'] ? "location.href='paket_wawasan_kebangsaan.php'" : ""; ?>">
                    <div class="w-14 h-14 bg-green-500 text-white flex items-center justify-center rounded-2xl mb-6 text-xl font-bold">MI</div>
                    <h3 class="text-xl font-bold text-slate-900">Mental Ideologi</h3>
                    <p class="text-slate-500 text-xs mt-2">Tantang dirimu dengan materi ideologi!</p>
                </div>
                <div class="premium-card <?php echo !$cards['pmk'] ? 'disabled' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['pmk'] ? "location.href='paket_mtk.php'" : ""; ?>">
                    <div class="w-14 h-14 bg-yellow-500 text-white flex items-center justify-center rounded-2xl mb-6 text-xl font-bold">PMK</div>
                    <h3 class="text-xl font-bold text-slate-900">PMK</h3>
                    <p class="text-slate-500 text-xs mt-2">Tantang dirimu dengan materi psikologi!</p>
                </div>
                <div class="premium-card <?php echo !$cards['mb'] ? 'disabled' : 'cursor-pointer'; ?>" 
                     onclick="<?php echo $cards['mb'] ? "location.href='pilih_mode_belajar.php'" : ""; ?>">
                    <div class="w-14 h-14 bg-purple-500 text-white flex items-center justify-center rounded-2xl mb-6 text-xl font-bold">MB</div>
                    <h3 class="text-xl font-bold text-slate-900">Mode Belajar</h3>
                    <p class="text-slate-500 text-xs mt-2">Pilih metode belajar yang sesuai!</p>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-32 text-center pb-12">
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">
            Manakarra CAT Assessment Hub &copy; 2026
        </p>
    </div>

    <script>
        function openTab(tabId) {
            document.querySelectorAll('.content-section').forEach(section => section.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('nav-active');
                btn.classList.add('bg-transparent', 'text-slate-500');
            });
            const activeBtn = document.getElementById('btn-' + tabId);
            if (activeBtn) {
                activeBtn.classList.add('nav-active');
                activeBtn.classList.remove('bg-transparent', 'text-slate-500');
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>