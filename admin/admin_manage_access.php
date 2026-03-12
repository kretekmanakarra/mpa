<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Koneksi Database
$koneksi = new mysqli('localhost', 'mpan1697_cat_simulation', 'Mamuju01@', 'mpan1697_cat_simulation');

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// 2. Ambil Semua User untuk Sidebar
$users_query = $koneksi->query("SELECT id, username FROM users ORDER BY username ASC");
$all_users = $users_query->fetch_all(MYSQLI_ASSOC);

// 3. Handle User Terpilih
$selected_user = (isset($_GET['user_id']) && strlen($_GET['user_id']) > 0) ? $_GET['user_id'] : null;

$current_access = [];
$user_name = "";
$user_package = "";

if ($selected_user !== null) {
    $uid = $koneksi->real_escape_string($selected_user);
    // Ambil info user termasuk paket utama (Full Access/Akademik/Psikologi)
    $u_info = $koneksi->query("SELECT username, package FROM users WHERE id = '$uid'")->fetch_assoc();
    
    if ($u_info) {
        $user_name = $u_info['username'];
        $user_package = $u_info['package']; 

        // Ambil data hak akses spesifik dari tabel user_access
        $access_query = $koneksi->query("SELECT halaman_kategori, paket_id FROM user_access WHERE user_id = '$uid'");
        while ($row = $access_query->fetch_assoc()) {
            $current_access[$row['halaman_kategori']][] = $row['paket_id'];
        }
    }
}

// 4. Konfigurasi Kategori
$categories = [
    'pengetahuan_umum'   => ['label' => 'Pengetahuan Umum', 'icon' => 'book-open', 'color' => 'indigo'],
    'matematika'         => ['label' => 'Matematika', 'icon' => 'calculator', 'color' => 'emerald'],
    'bahasa_inggris'     => ['label' => 'Bahasa Inggris', 'icon' => 'globe', 'color' => 'blue'],
    'wawasan_kebangsaan' => ['label' => 'Wawasan Kebangsaan', 'icon' => 'shield-check', 'color' => 'rose'],
    'kecerdasan'         => ['label' => 'Kecerdasan (Bintara)', 'icon' => 'brain', 'color' => 'cyan'],
    'kepribadian'        => ['label' => 'Kepribadian (Bintara)', 'icon' => 'smile', 'color' => 'orange']
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Access Control | MPA Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar-item.active { background-color: #4f46e5; color: white; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.2); }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-slate-900 antialiased">

    <div class="flex h-screen overflow-hidden">
        <aside class="w-80 bg-white border-r border-slate-200 flex flex-col shadow-sm">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-sm tracking-tight text-slate-900 leading-none">MPA ACADEMY</h1>
                        <p class="text-[10px] text-slate-400 font-bold mt-1 tracking-widest uppercase">Admin Panel</p>
                    </div>
                </div>
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    <input type="text" id="userSearch" placeholder="Cari nama peserta..." 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-4 custom-scrollbar space-y-1" id="userList">
                <?php foreach($all_users as $user): ?>
                <a href="?user_id=<?= $user['id'] ?>" 
                   class="sidebar-item flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-semibold transition-all group <?= ($selected_user == $user['id']) ? 'active' : 'text-slate-600 hover:bg-slate-50' ?>">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-[10px] font-bold <?= ($selected_user == $user['id']) ? 'bg-white/20 text-white' : 'bg-indigo-50 text-indigo-600' ?>">
                            <?= strtoupper(substr($user['username'], 0, 2)) ?>
                        </div>
                        <span class="truncate"><?= htmlspecialchars($user['username']) ?></span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-hidden">
            <?php if ($selected_user !== null && $user_name !== ""): ?>
                <header class="glass-header border-b border-slate-200 px-8 py-5 flex items-center justify-between z-10">
                    <div class="flex items-center gap-6">
                        <a href="dashboard_admin.php" class="group flex items-center justify-center w-12 h-12 rounded-2xl bg-slate-100 hover:bg-indigo-600 transition-all duration-300 shadow-sm">
                            <i data-lucide="home" class="w-5 h-5 text-slate-500 group-hover:text-white"></i>
                        </a>
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900 leading-tight">Kontrol Hak Akses</h2>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">User: <span class="text-indigo-600"><?= htmlspecialchars($user_name) ?></span> 
                                    <span class="ml-2 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-[9px]"><?= strtoupper($user_package) ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </header>

                <div class="flex-1 overflow-y-auto p-8 custom-scrollbar bg-slate-50/30">
                    <form action="save_access.php" method="POST" class="max-w-6xl mx-auto">
                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($selected_user) ?>">
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-32">
                            <?php foreach($categories as $key => $cat): ?>
                            <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden transition-all hover:shadow-md">
                                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-2xl bg-white shadow-sm flex items-center justify-center text-<?= $cat['color'] ?>-600">
                                            <i data-lucide="<?= $cat['icon'] ?>" class="w-5 h-5"></i>
                                        </div>
                                        <span class="font-bold text-slate-800 tracking-tight"><?= $cat['label'] ?></span>
                                    </div>
                                    <button type="button" onclick="toggleCategory('<?= $key ?>')" class="text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:text-indigo-800 transition-colors">Pilih Semua</button>
                                </div>

                                <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-4" id="group-<?= $key ?>">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                    <?php 
                                        // 1. Cek dari database user_access
                                        $in_database = (isset($current_access[$key]) && in_array($i, $current_access[$key]));

                                        // 2. Logika Otomatis Berdasarkan Paket Utama di tabel users
                                        $auto_check = false;
                                        if ($user_package === 'Full Access') {
                                            $auto_check = true; // 5 centang
                                        } elseif ($user_package === 'Akademik' || $user_package === 'Psikologi') {
                                            if ($i <= 3) { $auto_check = true; } // 3 centang pertama
                                        }

                                        $is_checked = $in_database || $auto_check;
                                    ?>
                                    <label class="relative block cursor-pointer group">
                                        <input type="checkbox" name="akses[<?= $key ?>][]" value="<?= $i ?>" 
                                            <?= $is_checked ? 'checked' : '' ?>
                                            class="peer hidden">
                                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 bg-white group-hover:border-indigo-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all duration-300">
                                            <div class="w-6 h-6 rounded-lg border-2 border-slate-200 flex items-center justify-center peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all">
                                                <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                            </div>
                                            <span class="text-sm font-bold text-slate-600 group-hover:text-slate-900 peer-checked:text-indigo-800">Paket <?= $i ?></span>
                                        </div>
                                    </label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="fixed bottom-10 right-10 z-50">
                            <button type="submit" class="bg-slate-900 text-white px-10 py-5 rounded-[2rem] font-bold shadow-2xl shadow-slate-400 hover:bg-indigo-600 hover:-translate-y-2 transition-all flex items-center gap-4 group">
                                <i data-lucide="save" class="w-6 h-6 group-hover:animate-pulse"></i>
                                <span class="tracking-wide text-lg">Update Hak Akses</span>
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="flex-1 flex flex-col items-center justify-center text-center p-12">
                    <div class="w-24 h-24 bg-white border border-slate-100 shadow-xl rounded-[2.5rem] flex items-center justify-center mb-8">
                        <i data-lucide="user-plus" class="w-10 h-10 text-indigo-500"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">Pilih Peserta</h3>
                    <p class="text-slate-400 mt-3 max-w-xs font-medium uppercase text-[11px] tracking-widest">Pilih nama pada sidebar untuk mengelola akses paket CAT.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        lucide.createIcons();
        document.getElementById('userSearch').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.sidebar-item');
            items.forEach(item => {
                const name = item.querySelector('span').innerText.toLowerCase();
                item.style.display = name.includes(term) ? 'flex' : 'none';
            });
        });

        function toggleCategory(key) {
            const group = document.getElementById('group-' + key);
            const checkboxes = group.querySelectorAll('input[type="checkbox"]');
            const areAllChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => { cb.checked = !areAllChecked; });
        }
    </script>
</body>
</html>