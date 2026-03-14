<?php
session_start();
require_once '../../src/includes/config.php';

$pesan = "";

if (isset($_POST['simpan_maintenance'])) {
    $modules = ['maint_global', 'maint_battle', 'maint_psikologi', 'maint_akademik'];
    
    foreach ($modules as $mod) {
        $val = isset($_POST[$mod]) ? '1' : '0';
        $cek = $conn->query("SELECT * FROM site_settings WHERE meta_key = '$mod'");
        if ($cek->num_rows > 0) {
            $conn->query("UPDATE site_settings SET meta_value = '$val' WHERE meta_key = '$mod'");
        } else {
            $conn->query("INSERT INTO site_settings (meta_key, meta_value) VALUES ('$mod', '$val')");
        }
    }
    $pesan = "Pengaturan Status Sistem berhasil diperbarui!";
}

$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
if ($res_settings) {
    while($row = $res_settings->fetch_assoc()) { 
        $settings[$row['meta_key']] = $row['meta_value']; 
    }
}

$is_global   = ($settings['maint_global'] ?? '0') == '1';
$is_battle   = ($settings['maint_battle'] ?? '0') == '1';
$is_psiko    = ($settings['maint_psikologi'] ?? '0') == '1';
$is_akademik = ($settings['maint_akademik'] ?? '0') == '1';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - System Control | Casis Royal Smart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fb; }
        .toggle-checkbox:checked { right: 0; border-color: #4f46e5; }
        .toggle-checkbox:checked + .toggle-label { background-color: #4f46e5; }
        .toggle-checkbox:checked + .toggle-label:after { transform: translateX(100%); border-color: white; }
    </style>
</head>
<body class="p-6 md:p-10">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic flex items-center gap-3">
                    <i class="fas fa-sliders-h text-indigo-600"></i> System Control
                </h1>
                <p class="text-slate-500 font-medium mt-1 text-sm">Kelola modul mana yang sedang dalam proses upgrade.</p>
            </div>
            <a href="../pages/dashboard_casis.php" class="bg-white border border-slate-200 text-slate-600 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-slate-50 transition shadow-sm">Kembali ke Web</a>
        </div>

        <?php if ($pesan): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm animate-pulse">
            <i class="fas fa-check-circle text-xl"></i>
            <p class="font-bold text-sm"><?= $pesan ?></p>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2 bg-slate-900 rounded-[2rem] p-8 relative overflow-hidden shadow-xl border border-slate-800">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-rose-500/10 blur-3xl rounded-full pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex items-start gap-5">
                            <div class="w-14 h-14 bg-rose-500/20 text-rose-500 rounded-2xl flex items-center justify-center text-2xl border border-rose-500/30 shrink-0"><i class="fas fa-power-off"></i></div>
                            <div>
                                <h2 class="text-xl font-black text-white uppercase tracking-wider mb-1">Global System Lock</h2>
                                <p class="text-slate-400 text-xs leading-relaxed">Mengunci SELURUH website (Kecuali Halaman Admin ini).</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" name="maint_global" class="sr-only peer" <?= $is_global ? 'checked' : '' ?>>
                            <div class="w-16 h-8 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-rose-500 shadow-inner"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-7 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl border border-indigo-100"><i class="fas fa-trophy"></i></div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="maint_battle" class="sr-only peer" <?= $is_battle ? 'checked' : '' ?>>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight mb-1">Royal Battle Arena</h3>
                    <p class="text-slate-500 text-xs">Kunci menu duel 1v1 dan Tryout Massal.</p>
                </div>

                <div class="bg-white rounded-[2rem] p-7 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl border border-emerald-100"><i class="fas fa-brain"></i></div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="maint_psikologi" class="sr-only peer" <?= $is_psiko ? 'checked' : '' ?>>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight mb-1">Modul Psikologi</h3>
                    <p class="text-slate-500 text-xs">Kunci pengerjaan soal Kecerdasan, Kepribadian, Kecermatan.</p>
                </div>
            </div>

            <div class="mt-8 bg-white border border-slate-200 rounded-[2rem] p-6 flex justify-end shadow-sm">
                <button type="submit" name="simpan_maintenance" class="bg-indigo-600 text-white px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-indigo-600/30 hover:bg-slate-900 transition-colors flex items-center gap-2">
                    <i class="fas fa-save"></i> Terapkan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>