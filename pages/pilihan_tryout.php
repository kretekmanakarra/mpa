<?php
// Koneksi database tetap sama
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM kontrol_card";
$result = $conn->query($sql);
$cards = [];
while ($row = $result->fetch_assoc()) {
    $cards[$row['nama_card']] = $row['status'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Assessment Hub - CAT Simulation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        /* Professional Sidebar-style Navbar */
        .side-accent {
            width: 4px;
            height: 100%;
            position: absolute;
            left: 0;
            top: 0;
            background: #2563eb;
            border-radius: 4px 0 0 4px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .prof-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .prof-card:not(.disabled):hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        .prof-card:hover .side-accent {
            opacity: 1;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        .disabled {
            background: #f1f5f9;
            opacity: 0.7;
            cursor: not-allowed !important;
            pointer-events: none;
        }

        .btn-primary {
            background: #1e293b;
            color: white;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #334155;
            box-shadow: 0 4px 12px rgba(30, 41, 59, 0.2);
        }

        .header-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }
    </style>
</head>
<body class="min-h-screen">

    <div class="w-full bg-white border-b border-slate-200 px-8 py-3 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-6">
            <button onclick="location.href='dashboard_casis.php'" class="text-slate-500 hover:text-slate-900 transition-colors">
                <i class="fas fa-chevron-left mr-2"></i> Dashboard
            </button>
            <div class="h-4 w-px bg-slate-200"></div>
            <span class="text-xs font-semibold tracking-widest text-slate-400 uppercase">Assessment Hub v2.0</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-xs font-medium px-2 py-1 bg-blue-50 text-blue-600 rounded">Official Server</span>
            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500">
                <i class="fas fa-user-tie text-xs"></i>
            </div>
        </div>
    </div>

    <div class="header-gradient py-16 px-8 mb-12">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-4 tracking-tight">Seleksi Psikologi Polri</h1>
            <p class="text-slate-300 max-w-2xl text-lg leading-relaxed">
                Pilih modul simulasi berbasis Computer Assisted Test (CAT) untuk mempersiapkan kompetensi psikologi sesuai jenjang yang Anda tuju.
            </p>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-8 pb-20">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="text-sm font-bold text-slate-400 uppercase tracking-[0.2em]">Pilihan Program</h2>
            <div class="flex-grow h-px bg-slate-200"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="prof-card p-8 flex flex-col <?php echo !$cards['tryoutt'] ? 'disabled' : ''; ?>"
                 onclick="if(<?php echo $cards['tryoutt'] ? 'true' : 'false'; ?>) location.href='tryout_kecerdasan_tamtama.php'">
                <div class="side-accent"></div>
                
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-slate-50 border border-slate-100 rounded-lg text-slate-700">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                    <?php if($cards['tryoutt']): ?>
                        <span class="flex items-center text-[11px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase">
                            <span class="status-dot bg-emerald-500 animate-pulse"></span> Available
                        </span>
                    <?php else: ?>
                        <span class="flex items-center text-[11px] font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full uppercase">
                            <i class="fas fa-lock mr-2"></i> Locked
                        </span>
                    <?php endif; ?>
                </div>

                <h3 class="text-xl font-bold text-slate-900 mb-2">Simulasi Tamtama</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-8">
                    Ujian mencakup Kecerdasan, Kepribadian, dan Pengamatan Visual sesuai standar Mabes Polri untuk jenjang Tamtama.
                </p>

                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-6">
                    <div class="flex gap-4">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Durasi</p>
                            <p class="text-xs font-semibold text-slate-700">90 Menit</p>
                        </div>
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Soal</p>
                            <p class="text-xs font-semibold text-slate-700">100 Butir</p>
                        </div>
                    </div>
                    <button class="btn-primary px-5 py-2.5 rounded-lg text-xs font-bold flex items-center gap-2">
                        AKSES MODUL <i class="fas fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            <div class="prof-card p-8 flex flex-col <?php echo !$cards['tryoutb'] ? 'disabled' : ''; ?>"
                 onclick="if(<?php echo $cards['tryoutb'] ? 'true' : 'false'; ?>) location.href='persiapan_tryout.html'">
                <div class="side-accent"></div>
                
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-slate-50 border border-slate-100 rounded-lg text-slate-700">
                        <i class="fas fa-shield-halved fa-lg"></i>
                    </div>
                    <?php if($cards['tryoutb']): ?>
                        <span class="flex items-center text-[11px] font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase">
                            <span class="status-dot bg-blue-500 animate-pulse"></span> Available
                        </span>
                    <?php else: ?>
                        <span class="flex items-center text-[11px] font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full uppercase">
                            <i class="fas fa-lock mr-2"></i> Locked
                        </span>
                    <?php endif; ?>
                </div>

                <h3 class="text-xl font-bold text-slate-900 mb-2">Simulasi Bintara</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-8">
                    Paket lengkap persiapan Bintara PTU, Brimob, dan Bakomsus dengan integrasi sistem penilaian terbaru.
                </p>

                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-6">
                    <div class="flex gap-4">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Durasi</p>
                            <p class="text-xs font-semibold text-slate-700">120 Menit</p>
                        </div>
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Soal</p>
                            <p class="text-xs font-semibold text-slate-700">150 Butir</p>
                        </div>
                    </div>
                    <button class="btn-primary px-5 py-2.5 rounded-lg text-xs font-bold flex items-center gap-2">
                        AKSES MODUL <i class="fas fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

        </div>

        <div class="mt-12 p-6 bg-slate-100 border border-slate-200 rounded-xl flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <i class="fas fa-circle-info text-slate-400"></i>
                <p class="text-xs text-slate-600 font-medium">Pastikan koneksi internet stabil sebelum memulai ujian. Sistem akan otomatis menyimpan progres Anda.</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-white border border-slate-200 rounded text-[10px] font-bold text-slate-500 tracking-tighter uppercase">Cloud Sync: Active</span>
                <span class="px-3 py-1 bg-white border border-slate-200 rounded text-[10px] font-bold text-slate-500 tracking-tighter uppercase">Security: encrypted</span>
            </div>
        </div>
    </main>

    <footer class="py-8 text-center border-t border-slate-100">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">&copy; 2026 Professional Assessment Intelligence System</p>
    </footer>

</body>
</html>