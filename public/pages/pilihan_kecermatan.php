<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kecermatan - Architecture Light</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfcfd;
            /* Pola titik-titik halus untuk kesan premium */
            background-image: radial-gradient(#e5e7eb 0.8px, transparent 0.8px);
            background-size: 24px 24px;
            min-height: 100vh;
            color: #0f172a;
        }

        /* Card Modern Light */
        .premium-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 32px;
            padding: 2.5rem;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .premium-card:hover {
            transform: translateY(-12px);
            border-color: #3b82f6;
            box-shadow: 0 40px 80px -15px rgba(59, 130, 246, 0.1);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: #f8fafc;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            transition: all 0.4s ease;
        }

        .premium-card:hover .icon-circle {
            background: #3b82f6;
            color: white;
            transform: scale(1.1) rotate(-5deg);
        }

        .card-number {
            position: absolute;
            top: 2rem;
            right: 2.5rem;
            font-size: 3rem;
            font-weight: 800;
            color: #f1f5f9;
            z-index: 0;
            transition: all 0.4s ease;
        }

        .premium-card:hover .card-number {
            color: #eff6ff;
            transform: scale(1.2);
        }

        .btn-back {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #64748b;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            border-color: #3b82f6;
            color: #3b82f6;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.1);
        }

        /* Gradient Text */
        .text-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6 mb-20">
        <button onclick="location.href='dashboard_casis.php'" 
                class="btn-back w-fit py-3 px-8 rounded-2xl flex items-center gap-3 font-bold text-sm uppercase tracking-wider">\n            <i class="fas fa-chevron-left"></i> Dashboard
        </button>
        <div class="flex items-center gap-4 bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Status Sesi</p>
                <p class="text-sm font-bold text-slate-700">Waktu Terbatas</p>
            </div>
        </div>
    </div>

    <div class="text-center mb-24">
        <h1 class="text-5xl md:text-7xl font-extrabold tracking-tighter text-gradient mb-6">\n            Kecermatan
        </h1>
        <p class="text-slate-500 font-medium text-lg md:text-xl max-w-2xl mx-auto">\n            Metode instrumen tes untuk mengukur kecepatan persepsi dan akurasi visual dalam kondisi tekanan waktu.
        </p>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
        
        <div onclick="location.href='kecermatan_angka_pro.php'" class="premium-card cursor-pointer group">\n            <span class="card-number">01</span>
            <div class="icon-circle text-3xl text-slate-400 group-hover:text-white">\n                <i class="fas fa-hashtag"></i>
            </div>
            <div class="relative z-10">\n                <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors">Angka Hilang</h2>
                <p class="text-slate-500 leading-relaxed text-sm">\n                    Analisis kolom angka dan temukan karakter yang tidak ada di baris referensi. Uji fokus numerik Anda.
                </p>
            </div>
            <div class="mt-12 flex items-center gap-2 text-blue-600 font-bold text-xs uppercase tracking-[0.2em]">\n                Mulai Ujian <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-2"></i>
            </div>
        </div>

        <div onclick="location.href='kecermatan.php'" class="premium-card cursor-pointer group">\n            <span class="card-number">02</span>
            <div class="icon-circle text-3xl text-slate-400 group-hover:text-white">\n                <i class="fas fa-font"></i>
            </div>
            <div class="relative z-10">\n                <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors">Huruf Hilang</h2>
                <p class="text-slate-500 leading-relaxed text-sm">\n                    Pencocokan pola alfabetis secara instan. Dirancang untuk mengasah ketajaman mata terhadap detail terkecil.
                </p>
            </div>
            <div class="mt-12 flex items-center gap-2 text-blue-600 font-bold text-xs uppercase tracking-[0.2em]">\n                Mulai Ujian <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-2"></i>
            </div>
        </div>

        <div onclick="location.href='kecermatan_simbol_pro.php'" class="premium-card cursor-pointer group">\n            <span class="card-number">03</span>
            <div class="icon-circle text-3xl text-slate-400 group-hover:text-white">\n                <i class="fas fa-shapes"></i>
            </div>
            <div class="relative z-10">\n                <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors">Simbol Hilang</h2>
                <p class="text-slate-500 leading-relaxed text-sm">\n                    Tingkat tersulit dengan pola abstrak. Membutuhkan konsentrasi tinggi untuk membedakan bentuk-bentuk serupa.
                </p>
            </div>
            <div class="mt-12 flex items-center gap-2 text-blue-600 font-bold text-xs uppercase tracking-[0.2em]">\n                Mulai Ujian <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-2"></i>
            </div>
        </div>

    </div>

    <div class="mt-32 border-t border-slate-100 pt-10 text-center">
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">Manakarra Assessment Center &bull; 2026</p>
    </div>

</body>
</html>