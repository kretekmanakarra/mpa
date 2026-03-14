<?php
// PERHATIAN PENTING: 
// JANGAN PERNAH menambahkan require 'config.php' atau include 'config.php' di file ini!
// Hal itu akan menyebabkan layar putih (Blank Screen / Redirect Loop).

// Menangkap nama modul yang sedang dikunci dari parameter URL
$module_name = isset($_GET['module']) ? htmlspecialchars($_GET['module']) : "Seluruh Sistem Website";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Upgrade | Casis Royal Smart</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f4f7fb;
            overflow: hidden;
        }
        
        /* Animasi Roda Gigi (Gears) */
        .gear-spin-slow { animation: spin 8s linear infinite; }
        .gear-spin-reverse { animation: spin-reverse 6s linear infinite; }
        
        @keyframes spin { 100% { transform: rotate(360deg); } }
        @keyframes spin-reverse { 100% { transform: rotate(-360deg); } }
        
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pulse-glow { animation: pulseGlow 2s infinite alternate; }
        @keyframes pulseGlow {
            from { box-shadow: 0 0 10px rgba(79, 70, 229, 0.2); }
            to { box-shadow: 0 0 30px rgba(79, 70, 229, 0.6); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative">

    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-5%] w-[40%] h-[40%] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[50%] h-[50%] bg-amber-500/5 rounded-full blur-[120px]"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMCwwLDAsMC4wMikiLz48L3N2Zz4=')] opacity-60"></div>
    </div>

    <div class="bg-white border border-slate-200 rounded-[2.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.05)] w-full max-w-2xl relative z-10 overflow-hidden fade-in-up">
        
        <div class="h-1.5 w-full bg-slate-100 relative overflow-hidden">
            <div class="absolute top-0 left-0 h-full bg-indigo-600 w-1/2 animate-[pulse_2s_ease-in-out_infinite] rounded-r-full"></div>
        </div>

        <div class="p-10 md:p-14 text-center">
            
            <div class="relative w-32 h-32 mx-auto mb-8">
                <div class="absolute inset-0 bg-indigo-50 rounded-full pulse-glow"></div>
                <div class="absolute inset-0 flex items-center justify-center text-indigo-600/20 text-7xl gear-spin-slow">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="absolute inset-0 flex items-center justify-center text-blue-500/40 text-4xl gear-spin-reverse" style="transform: translate(25px, 25px);">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-lg border border-slate-100 flex items-center justify-center text-indigo-600 text-3xl z-10">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight uppercase italic mb-3">
                System <span class="text-indigo-600">Upgrade</span>
            </h1>
            
            <div class="inline-block bg-amber-50 border border-amber-200 px-4 py-1.5 rounded-lg mb-6">
                <p class="text-[11px] font-black text-amber-700 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    Maintenance in Progress
                </p>
            </div>

            <p class="text-slate-500 text-sm md:text-base leading-relaxed mb-8 max-w-lg mx-auto">
                Halo Casis! Bagian <strong class="text-indigo-600"><?php echo $module_name; ?></strong> saat ini sedang dalam proses <strong>peningkatan server dan sinkronisasi data</strong>. Harap tunggu beberapa saat hingga proses ini selesai.
            </p>

            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-6 text-left mb-8 flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 shrink-0">
                        <i class="fas fa-server"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status Modul</p>
                        <p class="text-sm font-bold text-slate-800">Menyinkronkan Database...</p>
                    </div>
                </div>
                <div class="text-center md:text-right w-full md:w-auto mt-2 md:mt-0">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Estimasi Selesai</p>
                    <p class="text-sm font-black text-indigo-600">Segera Kembali</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="https://wa.me/6281234567890" target="_blank" class="w-full sm:w-auto bg-slate-900 text-white px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-slate-800 transition shadow-md flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp text-emerald-400 text-lg"></i> Hubungi Admin
                </a>
                <a href="dashboard_casis.php" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-slate-50 transition shadow-sm flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>

        </div>
        
        <div class="bg-slate-50 border-t border-slate-100 p-4 text-center">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                &copy; <?php echo date("Y"); ?> Manakarra Police Academy - Elite Examination Center
            </p>
        </div>
    </div>

</body>
</html>