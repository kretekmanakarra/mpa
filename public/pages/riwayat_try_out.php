<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Performa | MPA Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../css/riwayat_try_out.css">
</head>
<body class="text-slate-900">

<aside class="sidebar-premium fixed top-0 left-0 h-screen w-72 z-50 hidden md:flex flex-col p-6">
    <!-- Sidebar content remains static -->
</aside>

<main class="md:ml-72 min-h-screen p-4 md:p-10">
    
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Riwayat Performa 📊</h2>
            <div class="flex flex-wrap gap-2 mt-1">
                <span id="user-package" class="bg-indigo-600 text-white text-xs px-2 py-0.5 rounded font-bold"></span>
                <span id="user-expiry" class="bg-amber-100 text-amber-700 text-xs px-2 py-0.5 rounded font-bold border"></span>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <a href="notifikasi_user.php" class="relative p-2.5 bg-white border rounded-full">
                <i class="fas fa-bell"></i>
                <span id="notification-badge" class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs flex items-center justify-center rounded-full hidden"></span>
            </a>
            <div id="user-initial" class="w-10 h-10 rounded-full profile-gradient flex items-center justify-center text-white font-bold"></div>
        </div>
    </header>

    <div class="flex border-b mb-8 gap-8">
        <button id="btn-to" class="pb-4 px-2 text-sm font-bold uppercase tracking-widest transition-all tab-active">Try Out</button>
        <button id="btn-kecermatan" class="pb-4 px-2 text-sm font-bold uppercase tracking-widest text-slate-400">Kecermatan</button>
    </div>

    <div id="tab-to">
        <div id="tab-to-content" class="space-y-4"></div>
    </div>

    <div id="tab-kecermatan" class="hidden">
        <div id="tab-kecermatan-content"></div>
    </div>
</main>

<div id="modalDetail" class="fixed inset-0 bg-slate-900/60 z-[200] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl p-10">
        <button onclick="closeKecermatanModal()" class="absolute top-6 right-6 h-10 w-10 bg-slate-100 rounded-full">✕</button>
        <h2 id="m-paket" class="text-2xl font-bold text-center mb-8"></h2>
        <div class="h-64">
             <canvas id="detailChart"></canvas>
        </div>
    </div>
</div>

<script src="../../js/riwayat_try_out.js"></script>
</body>
</html>