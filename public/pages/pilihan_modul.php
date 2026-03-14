<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT Portal - Pilihan Modul</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/pilihan_modul.css">
</head>
<body class="p-6 md:p-12">

    <div class="max-w-7xl mx-auto flex justify-between items-center mb-12">
        <a href="dashboard_casis.php" class="bg-white border border-slate-200 py-3 px-8 rounded-2xl flex items-center gap-3 font-bold text-sm shadow-sm hover:border-blue-500 transition-all">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <div class="hidden md:flex items-center gap-4">
            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
            <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Portal Aktif • TA 2026</span>
        </div>
    </div>

    <div class="max-w-5xl mx-auto flex flex-wrap justify-center gap-2 mb-16 bg-white/50 p-2 rounded-3xl border border-white/50 backdrop-blur-md">
        <button id="btn-utama" class="tab-btn px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all">UTAMA</button>
        <a href="halaman_akademik.php" class="bg-transparent text-slate-500 px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all uppercase hover:text-blue-600">Akademik</a>
        <button id="btn-psikologi" class="tab-btn bg-transparent text-slate-500 px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all uppercase">Psikologi</button>
        <button id="btn-lainnya" class="tab-btn bg-transparent text-slate-500 px-6 py-3 rounded-2xl font-bold text-xs md:text-sm transition-all uppercase">Tes Lainnya</button>
    </div>

    <div class="max-w-6xl mx-auto">
        
        <div id="utama" class="content-section text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6">Pilih <span class="text-blue-600">Modul Try Out</span></h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto mb-16">Persiapkan diri Anda dengan sistem simulasi CAT standar nasional.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <a href="halaman_akademik.php" class="premium-card cursor-pointer group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-6"><i class="fas fa-book-open"></i></div>
                    <h2 class="text-2xl font-bold mb-3 text-slate-900">Akademik</h2>
                    <p class="text-slate-500 text-sm mb-6">Pengetahuan Umum, Wawasan Kebangsaan, dan mapel seleksi POLRI lainnya.</p>
                    <div class="text-blue-600 font-bold text-xs uppercase tracking-wider">Buka Modul <i class="fas fa-chevron-right ml-1"></i></div>
                </a>

                <div id="psikologi-main-card" class="premium-card cursor-pointer group border-blue-100 shadow-xl shadow-blue-50">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-6"><i class="fas fa-brain"></i></div>
                    <h2 class="text-2xl font-bold mb-3 text-slate-900">Psikologi</h2>
                    <p class="text-slate-500 text-sm mb-6">Simulasi kecerdasan, kecermatan, dan kepribadian akurat.</p>
                    <div class="text-green-600 font-bold text-xs uppercase tracking-wider">Buka Menu <i class="fas fa-chevron-right ml-1"></i></div>
                </div>

                <div id="lainnya-main-card" class="premium-card cursor-pointer group">
                    <div class="w-14 h-14 bg-yellow-50 text-yellow-600 rounded-2xl flex items-center justify-center text-2xl mb-6"><i class="fas fa-layer-group"></i></div>
                    <h2 class="text-2xl font-bold mb-3 text-slate-900">Lainnya</h2>
                    <p class="text-slate-500 text-sm mb-6">Paket Passhand, Mental Ideologi, hingga Mode Belajar.</p>
                    <div class="text-yellow-600 font-bold text-xs uppercase tracking-wider">Lihat Semua <i class="fas fa-chevron-right ml-1"></i></div>
                </div>
            </div>
        </div>

        <div id="psikologi" class="content-section text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-12">Modul <span class="text-indigo-600">Psikologi</span></h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <a href="pilihan_tryout.php" class="premium-card cursor-pointer group">
                    <h3 class="font-bold text-slate-900 mb-2">TryOut</h3>
                    <p class="text-xs text-slate-500 mb-6">Simulasi penuh dengan standar penilaian terbaru.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">MULAI TEST</button>
                </a>
                <a href="kategori_kecerdasan.php" class="premium-card cursor-pointer group">
                    <h3 class="font-bold text-slate-900 mb-2">Kecerdasan</h3>
                    <p class="text-xs text-slate-500 mb-6">Latih kemampuan logika, verbal, dan numerik.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">ASAH OTAK</button>
                </a>
                <a href="kategori_kepribadian.php" class="premium-card cursor-pointer group">
                    <h3 class="font-bold text-slate-900 mb-2">Kepribadian</h3>
                    <p class="text-xs text-slate-500 mb-6">Evaluasi stabilitas emosi dan profil karakter.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">ANALISIS</button>
                </a>
                <a href="pilihan_kecermatan.php" class="premium-card cursor-pointer group">
                    <h3 class="font-bold text-slate-900 mb-2">Kecermatan</h3>
                    <p class="text-xs text-slate-500 mb-6">Tingkatkan kecepatan dan ketelitian.</p>
                    <button class="w-full py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">UJI FOKUS</button>
                </a>
            </div>
        </div>

        <div id="lainnya" class="content-section text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-12">Kategori <span class="text-blue-600">Lainnya</span></h1>
            <div id="lainnya-card-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <!-- Cards will be rendered here by JavaScript -->
            </div>
        </div>

    </div>

    <div class="mt-32 text-center pb-12">
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">
            Manakarra CAT Assessment Hub &copy; 2026
        </p>
    </div>

    <script src="../../js/pilihan_modul.js"></script>
</body>
</html>