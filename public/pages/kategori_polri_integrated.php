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
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            zoom: 67%; 
            -moz-transform: scale(0.67); 
            -moz-transform-origin: top center;
        }
        .tab-content { display: none; animation: fadeIn 0.5s ease forwards; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .nav-active { background: #1e293b !important; color: white !important; box-shadow: 0 10px 25px -5px rgba(30, 41, 59, 0.4); }
        
        .locked-card { opacity: 0.7; filter: grayscale(0.5); position: relative; }
        .locked-card::after { content: ''; position: absolute; inset: 0; background: rgba(248, 250, 252, 0.4); border-radius: inherit; z-index: 5; cursor: not-allowed; }
        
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
            <a href="dashboard_casis.php" class="bg-white/80 backdrop-blur-md border border-white/50 py-3 px-6 rounded-2xl flex items-center gap-3 font-bold text-xs uppercase text-slate-500 hover:text-slate-900 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <i class="fas fa-arrow-left"></i> Dashboard Utama
            </a>
            <div id="user-package-pill" class="bg-white/80 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/50 flex items-center gap-3 shadow-sm">
                <!-- User package will be rendered here by JS -->
            </div>
        </div>

        <div id="main-navigation" class="max-w-4xl mx-auto flex flex-wrap justify-center gap-3 mb-20 bg-white/60 p-2.5 rounded-[2rem] border border-white shadow-sm backdrop-blur-xl">
            <!-- Navigation buttons will be rendered here by JS -->
        </div>

        <div id="main-content-area" class="max-w-7xl mx-auto">
            <!-- All tab content will be rendered here by JS -->
        </div>
    </div>

    <footer class="mt-20 text-center pb-10 border-t pt-10 border-slate-200/50 relative z-10">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em]">Manakarra Assessment Hub &bull; 2026</p>
    </footer>

    <script src="../../js/kategori_polri_integrated.js"></script>
</body>
</html>