<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CAT Polri - Professional Edition</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #fcfcfd; min-height: 100vh; }
    .pro-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .pro-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
      border-color: #3b82f6;
    }
    .stagger-load { animation: fadeIn 0.7s ease forwards; opacity: 0; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
  </style>
</head>
<body class="antialiased text-slate-900">

  <nav class="w-full max-w-7xl mx-auto px-6 py-8 flex justify-between items-center">
    <a href="pilihan_modul.php" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-all flex items-center gap-2">
      ← Beranda
    </a>
  </nav>

  <main class="max-w-6xl mx-auto px-6 pb-20">
    <header class="text-center mb-16 stagger-load">
      <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-slate-900 mb-4">
        Simulasi Akademik <span class="text-blue-600">Polri</span>
      </h1>
      <p class="text-slate-500 text-lg max-w-2xl mx-auto">Pilih kategori ujian untuk memulai simulasi sistem CAT.</p>
    </header>

    <div id="category-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Categories will be loaded here by JavaScript -->
    </div>
  </main>

  <script src="../../js/halaman_akademik.js"></script>
</body>
</html>