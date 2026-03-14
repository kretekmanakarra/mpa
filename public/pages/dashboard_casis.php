<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manakarra Police Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/dashboard_casis.css">
</head>
<body class="antialiased overflow-x-hidden">

<div class="flex">
    <aside id="sidebar" class="fixed top-0 left-0 bottom-0 h-full w-80 z-[100] -translate-x-full md:translate-x-0 p-8 flex flex-col border-r transition-all duration-500 shadow-2xl overflow-y-auto custom-scroll">
        <!-- Sidebar Header -->
        <div class="mb-14 px-2">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-sm skew-x-[-15deg]"></div>
                <h1 class="text-[10px] font-black tracking-[0.4em] text-indigo-500 uppercase">SISTEM_AKTIF</h1>
            </div>
            <h1 class="text-xl font-black tracking-tighter italic uppercase leading-none mt-2">MANAKARRA <br><span class="text-indigo-600 text-lg">POLICE ACADEMY</span></h1>
            <div class="w-full h-[1px] bg-gradient-to-r from-indigo-600 to-transparent mt-4"></div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-4">
            <a data-section="dashboard" class="nav-link active flex items-center px-6 py-4"><i class="fas fa-th-large mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">BERANDA</span></a>
            <a data-section="profil" class="nav-link flex items-center px-6 py-4"><i class="fas fa-fingerprint mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">PROFIL PENGGUNA</span></a>
            <a href="menu_battle.php" class="nav-link flex items-center px-6 py-4"><i class="fas fa-crosshairs mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">ARENA PERTEMPURAN</span></a>
            <a data-section="riwayat" class="nav-link flex items-center px-6 py-4"><i class="fas fa-dna mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">ARSIP DATA</span></a>
            <a href="peringkat_user.php" class="nav-link flex items-center px-6 py-4"><i class="fas fa-ranking-star mr-4"></i><span class="text-xs font-bold uppercase tracking-widest">PAPAN PERINGKAT</span></a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="mt-8">
            <button id="theme-toggle-btn" class="w-full flex items-center justify-between p-4 mb-6 tactical-border rounded-xl group">
                <span class="text-[9px] font-black uppercase tracking-widest opacity-60">Tampilan</span>
                <i id="theme-icon" class="fas fa-sun"></i>
            </button>
            <a href="logout_user.php" class="flex items-center px-6 py-4 text-rose-500 font-bold text-xs uppercase"><i class="fas fa-power-off mr-3"></i><span>KELUAR</span></a>
        </div>
    </aside>

    <main class="md:ml-80 flex-1 p-6 md:p-12 min-h-screen transition-all duration-500">
        
        <header class="tactical-border p-6 rounded-xl mb-12 flex justify-between items-center">
            <!-- Header Left -->
            <div class="flex items-center gap-6">
                <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="md:hidden p-3 bg-indigo-600 rounded-xl text-white"><i class="fas fa-bars-staggered"></i></button>
                <div>
                    <h2 id="header-title" class="text-xl font-black italic uppercase tracking-tighter">Pusat Komando</h2>
                </div>
            </div>

            <!-- Header Right -->
            <div class="flex items-center gap-6">
                <a href="notifikasi_user.php" class="relative text-slate-400 hover:text-indigo-600 text-lg">
                    <i class="fas fa-bolt-lightning"></i>
                    <span id="notification-badge" class="absolute -top-2 -right-2 bg-indigo-600 text-white text-[9px] w-4 h-4 flex items-center justify-center rounded-sm font-black hidden">0</span>
                </a>
                <div data-section="profil" class="flex items-center gap-4 border-l border-slate-300 dark:border-white/10 pl-6 cursor-pointer group nav-link">
                    <div class="text-right hidden sm:block">
                        <p id="header-username" class="text-[10px] font-black uppercase leading-none"></p>
                        <p id="header-rank-name" class="text-[8px] text-slate-500 font-bold uppercase tracking-widest mt-1"></p>
                    </div>
                    <div class="w-10 h-10 border p-1 rotate-45"><img id="header-rank-image" src="" alt="Rank" class="w-full h-full object-cover -rotate-45"></div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <div id="section-dashboard" class="content-section active"></div>
        <div id="section-profil" class="content-section"></div>
        <div id="section-riwayat" class="content-section"></div>

    </main>
</div>

<script src="../../js/dashboard_casis.js"></script>
</body>
</html>