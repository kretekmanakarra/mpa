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
            <a id="back-button" href="#" class="group flex items-center gap-3 text-xs font-bold text-slate-400 hover:text-orange-600 transition-all">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> 
                <span id="back-button-text"></span>
            </a>
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></div>
                <span class="text-[10px] font-black text-slate-400 tracking-widest uppercase">Member Hub Active</span>
            </div>
        </div>

        <div id="main-content">
            <!-- Dynamic content will be loaded here -->
        </div>

        <footer class="mt-24 text-center pb-12">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">&copy; 2026 Manakarra Assessment System</p>
        </footer>
    </div>

    <script src="../../js/kategori_kepribadian.js"></script>
</body>
</html>