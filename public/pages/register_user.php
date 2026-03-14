<?php
session_start();
require '../../src/includes/config.php'; 

// Ambil data pengaturan dari database untuk sinkronisasi harga dan nama paket
$res = mysqli_query($conn, "SELECT * FROM site_settings");
$d = []; 
if ($res) {
    while($row = mysqli_fetch_assoc($res)) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}

$error = '';

// Daftar Polda di Indonesia
$polda_list = [
    "Polda Aceh", "Polda Sumatera Utara", "Polda Sumatera Barat", "Polda Riau", "Polda Kepulauan Riau",
    "Polda Jambi", "Polda Bengkulu", "Polda Sumatera Selatan", "Polda Kepulauan Bangka Belitung", "Polda Lampung",
    "Polda Metro Jaya", "Polda Jawa Barat", "Polda Banten", "Polda Jawa Tengah", "Polda DI Yogyakarta",
    "Polda Jawa Timur", "Polda Bali", "Polda Nusa Tenggara Barat", "Polda Nusa Tenggara Timur", "Polda Kalimantan Barat",
    "Polda Kalimantan Tengah", "Polda Kalimantan Selatan", "Polda Kalimantan Timur", "Polda Kalimantan Utara",
    "Polda Sulawesi Utara", "Polda Gorontalo", "Polda Sulawesi Tengah", "Polda Sulawesi Barat", "Polda Sulawesi Selatan",
    "Polda Sulawesi Tenggara", "Polda Maluku", "Polda Maluku Utara", "Polda Papua", "Polda Papua Barat"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member Premium | <?= $d['site_title'] ?? 'MPA Academy'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f4f8; }
        .package-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .package-radio:checked + .package-card {
            border-color: #4f46e5;
            background-color: #f5f3ff;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.2);
        }
        .package-radio:checked + .package-card .check-icon { display: flex; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="w-full max-w-5xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row">
        <div class="md:w-1/3 bg-slate-900 p-10 text-white flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-indigo-500/30">
                    <i class="fas fa-graduation-cap text-xl"></i>
                </div>
                <h2 class="text-3xl font-extrabold mb-4 leading-tight">Mulai Karir <span class="text-indigo-400">Polri</span> Anda.</h2>
                <p class="text-slate-400 text-sm leading-relaxed">Lengkapi profil Anda untuk mendapatkan akses simulasi CAT terbaru 2026.</p>
            </div>
            
            <div class="mt-8 space-y-4">
                <div class="flex items-center gap-3 text-xs text-slate-300">
                    <i class="fas fa-check-circle text-green-400"></i> Terintegrasi Sistem CAT Nasional
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-300">
                    <i class="fas fa-user-check text-green-400"></i> Data Profil Terverifikasi
                </div>
            </div>
        </div>

        <div class="md:w-2/3 p-8 md:p-12">
            <header class="mb-8 text-center md:text-left">
                <h3 class="text-2xl font-extrabold text-slate-800 italic uppercase">Pendaftaran Akun Baru</h3>
                <p class="text-slate-500 text-sm">Lengkapi data diri dan pilih paket belajar Anda.</p>
            </header>

            <form action="../../src/process/proses_pembayaran.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Username</label>
                        <input type="text" name="username" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all" placeholder="Username login">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Email</label>
                        <input type="email" name="email" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all" placeholder="email@gmail.com">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Password</label>
                        <input type="password" name="password" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all" placeholder="******">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">WhatsApp</label>
                        <input type="tel" name="phone" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all" placeholder="0812xxxx">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Umur</label>
                        <input type="number" name="umur" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all" placeholder="Contoh: 19">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Jenis Kelamin</label>
                        <select name="gender" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all appearance-none">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Polda Pengiriman (Asal Polda)</label>
                    <div class="relative">
                        <select name="polda" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-indigo-500 transition-all appearance-none">
                            <option value="" disabled selected>Pilih Polda Anda...</option>
                            <?php foreach ($polda_list as $polda): ?>
                                <option value="<?= $polda ?>"><?= $polda ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="bg-indigo-50/50 p-4 rounded-2xl border border-indigo-100">
                        <label class="text-[10px] font-black text-indigo-600 uppercase tracking-widest ml-2 flex items-center gap-2">
                            <i class="fas fa-ticket-alt"></i> Kode Referral Teman (Opsional)
                        </label>
                        <input type="text" name="referred_by" class="w-full mt-1 p-3 bg-white border border-indigo-100 rounded-xl outline-none font-bold uppercase focus:border-indigo-500" placeholder="CONTOH: MPA123">
                        <p class="text-[9px] text-indigo-400 mt-2 ml-2 italic">* Masukkan kode teman untuk membantu mereka mendapatkan reward.</p>
                    </div>
                </div>

                <div class="pt-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2 mb-3 block text-center">Pilih Paket Investasi Belajar</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        
                        <label class="relative group">
                            <input type="radio" name="package" value="Psikotes" class="package-radio hidden" required>
                            <div class="package-card h-full p-4 border-2 border-slate-100 rounded-3xl cursor-pointer bg-white relative">
                                <div class="check-icon hidden absolute top-3 right-3 w-5 h-5 bg-indigo-600 text-white rounded-full items-center justify-center text-[10px]">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="text-purple-600 mb-1"><i class="fas fa-brain text-xl"></i></div>
                                <h4 class="font-bold text-slate-800 text-xs tracking-tighter uppercase"><?= $d['p1_title'] ?? 'Psikotes'; ?></h4>
                                <div class="text-lg font-extrabold text-slate-900 my-1"><?= $d['p1_price'] ?? 'Rp 100k'; ?></div>
                                <p class="text-[9px] text-slate-500 leading-tight"><?= $d['p1_desc'] ?? 'Fokus Akpol & Bintara'; ?></p>
                            </div>
                        </label>

                        <label class="relative group">
                            <input type="radio" name="package" value="Full" class="package-radio hidden">
                            <div class="package-card h-full p-4 border-2 border-slate-100 rounded-3xl cursor-pointer bg-white relative">
                                <div class="absolute -top-2 left-1/2 -translate-x-1/2 bg-amber-400 text-[8px] font-black text-white px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm">
                                    <?= $d['p2_badge'] ?? 'Best Value'; ?>
                                </div>
                                <div class="check-icon hidden absolute top-3 right-3 w-5 h-5 bg-indigo-600 text-white rounded-full items-center justify-center text-[10px]">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="text-amber-500 mb-1"><i class="fas fa-crown text-xl"></i></div>
                                <h4 class="font-bold text-slate-800 text-xs tracking-tighter uppercase"><?= $d['p2_title'] ?? 'Full Access'; ?></h4>
                                <div class="text-lg font-extrabold text-slate-900 my-1"><?= $d['p2_price'] ?? 'Rp 150k'; ?></div>
                                <p class="text-[9px] text-slate-500 leading-tight"><?= $d['p2_desc'] ?? 'Semua Modul Terpadu'; ?></p>
                            </div>
                        </label>

                        <label class="relative group">
                            <input type="radio" name="package" value="Akademik" class="package-radio hidden">
                            <div class="package-card h-full p-4 border-2 border-slate-100 rounded-3xl cursor-pointer bg-white relative">
                                <div class="check-icon hidden absolute top-3 right-3 w-5 h-5 bg-indigo-600 text-white rounded-full items-center justify-center text-[10px]">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="text-indigo-600 mb-1"><i class="fas fa-book-open text-xl"></i></div>
                                <h4 class="font-bold text-slate-800 text-xs tracking-tighter uppercase"><?= $d['p3_title'] ?? 'Akademik'; ?></h4>
                                <div class="text-lg font-extrabold text-slate-900 my-1"><?= $d['p3_price'] ?? 'Rp 100k'; ?></div>
                                <p class="text-[9px] text-slate-500 leading-tight"><?= $d['p3_desc'] ?? 'PU, MTK, B.Ing, WK'; ?></p>
                            </div>
                        </label>

                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-bold text-sm uppercase tracking-widest hover:bg-indigo-600 shadow-xl shadow-indigo-100 transition-all flex items-center justify-center gap-3 group">
                    Lanjut Ke Pembayaran
                    <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-2 transition-transform"></i>
                </button>
            </form>
        </div>
    </div>

</body>
</html>