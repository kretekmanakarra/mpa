<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Leaderboard | MPA Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/peringkat_user.css">
</head>
<body>

<div class="flex min-h-screen">
    <aside id="sidebar-main" class="sidebar-white fixed top-0 left-0 h-screen z-50 flex flex-col p-6">
        <div class="flex items-center justify-between mb-12 px-2">
             <a href="dashboard_casis.php" class="flex items-center space-x-3">
                <img src="../../uploads/mpa2.png" alt="Logo" class="w-12 h-12 object-contain">
                <h1 class="text-base font-black text-slate-800 tracking-tighter italic leading-none uppercase">MANAKARRA<br><span class="text-indigo-600 text-sm">POLICE ACADEMY</span></h1>
            </a>
        </div>

        <nav class="flex-1 space-y-4">
            <a href="dashboard_casis.php" class="nav-link-premium mb-6 text-indigo-700 bg-indigo-50 border border-indigo-100">
                <i class="fas fa-arrow-left mr-3"></i><span>Dashboard Utama</span>
            </a>
            <div class="pb-2 px-3 text-[11px] font-extrabold text-slate-400 uppercase tracking-[0.2em]">Peringkat</div>
            <a href="peringkat_user.php?category=akademik" class="nav-link-premium">
                <i class="fas fa-star mr-3 text-lg"></i> Rank Akademik
            </a>
            <a href="peringkat_user.php?category=psikologi" class="nav-link-premium">
                <i class="fas fa-brain mr-3 text-lg"></i> Rank Psikologi
            </a>
        </nav>

        <div class="mt-auto border-t pt-6">
            <a href="logout_user.php" class="flex items-center px-5 py-4 text-red-600 font-extrabold text-sm hover:bg-red-50 rounded-2xl transition-all">
                <i class="fas fa-power-off mr-3"></i><span>Keluar</span>
            </a>
        </div>
    </aside>

    <main class="main-content p-6 md:p-12 mt-16 md:mt-0">
        <header class="mb-12 flex flex-col lg:flex-row lg:items-end justify-between gap-8">
            <div>
                <h2 id="leaderboard-title" class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight uppercase italic leading-tight">...</h2>
                <p class="text-slate-500 text-base font-medium mt-3">Menampilkan 10 peserta terbaik berdasarkan akumulasi skor sesi terakhir.</p>
            </div>
            <div id="user-rank-info" class="bg-white border-2 border-indigo-600 p-6 px-8 rounded-[2rem] shadow-2xl shadow-indigo-100 flex items-center gap-6 hidden"></div>
        </header>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-900/[0.02] border-b">
                            <th class="px-10 py-7 text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Posisi</th>
                            <th class="px-6 py-7 text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Peserta</th>
                            <th class="px-10 py-7 text-xs font-black text-slate-400 uppercase tracking-[0.2em] text-right">Total Skor</th>
                        </tr>
                    </thead>
                    <tbody id="leaderboard-body" class="divide-y divide-slate-100">
                        <!-- Data will be injected by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="../../js/peringkat_user.js"></script>
</body>
</html>