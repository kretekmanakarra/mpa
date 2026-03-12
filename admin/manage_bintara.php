<?php
// 1. Koneksi ke Database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';
$koneksi = new mysqli($host, $user, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// 2. Inisialisasi Variabel (Penting agar tidak error)
$type = isset($_GET['type']) ? $_GET['type'] : 'kecerdasan';
$table = ($type == 'kepribadian') ? 'kepribadian_bintara' : 'kecerdasan_bintara';
$title = ucfirst($type);
$msg = "";

// 3. Logika Tambah Paket
if (isset($_POST['add'])) {
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['link'];

    $query = "INSERT INTO $table (nama_paket, deskripsi, link) VALUES ('$nama_paket', '$deskripsi', '$link')";
    if ($koneksi->query($query) === TRUE) {
        $msg = "Paket berhasil dipublikasikan!";
    }
}

// 4. Logika Update Paket
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['link'];

    $query = "UPDATE $table SET nama_paket='$nama_paket', deskripsi='$deskripsi', link='$link' WHERE id=$id";
    if ($koneksi->query($query) === TRUE) {
        $msg = "Perubahan berhasil disimpan!";
    }
}

// 5. Logika Hapus Paket
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM $table WHERE id=$id";
    if ($koneksi->query($query)) {
        $msg = "Paket telah dihapus!";
    }
}

// 6. Ambil Data untuk Ditampilkan
$query = "SELECT * FROM $table";
$result = $koneksi->query($query);
$packages = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $packages[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor Professional | <?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .input-premium { background: #ffffff; border: 1.5px solid #e2e8f0; transition: all 0.2s; }
        .input-premium:focus { border-color: #3b82f6; ring: 4px rgba(59, 130, 246, 0.1); outline: none; }
        .btn-shadow { box-shadow: 0 4px 14px 0 rgba(59, 130, 246, 0.3); }
    </style>
</head>
<body class="p-6 md:p-12">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <nav class="flex text-sm text-slate-400 mb-2">
                    <a href="index_bintara.php" class="hover:text-blue-600">Dashboard</a>
                    <span class="mx-2">/</span>
                    <span class="text-slate-600 font-medium">Pengaturan <?= $title ?></span>
                </nav>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Manajemen Paket <?= $title ?></h1>
            </div>
            <div class="flex items-center gap-4">
                <?php if($msg): ?>
                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-xl text-sm font-bold border border-green-200"><?= $msg ?></span>
                <?php endif; ?>
                <a href="index_bintara.php" class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 sticky top-10">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-2 h-8 bg-blue-600 rounded-full"></div>
                        <h2 class="text-xl font-bold italic tracking-tight uppercase text-slate-800">Editor Data</h2>
                    </div>

                    <form method="POST" action="?type=<?= $type ?>" class="space-y-6">
                        <input type="hidden" name="id" id="packageId">
                        
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Nama Paket</label>
                            <input type="text" name="nama_paket" id="nama_paket" placeholder="Contoh: Paket Psikotes Tahap 1" required class="w-full input-premium rounded-xl px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Link Navigasi</label>
                            <select name="link" id="link" class="w-full input-premium rounded-xl px-4 py-3 text-sm appearance-none">
                                <?php 
                                $prefix = ($type == 'kepribadian') ? 'halaman_kepribadian' : 'halaman_kecerdasan';
                                echo "<option value='$prefix.php'>Modul 01 (Utama)</option>";
                                for($i=2; $i<=5; $i++) echo "<option value='{$prefix}_paket$i.php'>Modul 0$i (Tambahan)</option>";
                                ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Modul</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Jelaskan isi paket secara singkat..." class="w-full input-premium rounded-xl px-4 py-3 text-sm"></textarea>
                        </div>
                        
                        <div class="pt-4 space-y-3">
                            <button type="submit" name="add" id="saveButton" class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl hover:bg-blue-700 transition btn-shadow">
                                Publikasikan Paket
                            </button>
                            <button type="submit" name="update" id="updateButton" style="display: none;" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl hover:bg-black transition shadow-lg text-white">
                                Simpan Perubahan
                            </button>
                            <button type="button" onclick="location.reload()" class="w-full text-slate-400 text-xs font-medium hover:text-slate-600 transition">Batalkan Input</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-8">
                <?php if(empty($packages)): ?>
                    <div class="bg-white p-20 text-center rounded-3xl border border-dashed border-slate-300">
                        <p class="text-slate-400">Belum ada paket data untuk kategori ini.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($packages as $package): ?>
                            <div class="bg-white p-7 rounded-3xl border border-slate-100 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 flex flex-col group">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="px-3 py-1 bg-slate-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-widest border border-slate-100">
                                        Active Module
                                    </div>
                                    <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                        <button onclick="editPackage(<?= $package['id'] ?>, '<?= addslashes($package['nama_paket']) ?>', '<?= addslashes($package['deskripsi']) ?>', '<?= $package['link'] ?>')" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <a href="?type=<?= $type ?>&delete=<?= $package['id'] ?>" onclick="return confirm('Hapus data?')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </a>
                                    </div>
                                </div>
                                
                                <h3 class="text-xl font-bold text-slate-800 mb-2"><?= $package['nama_paket'] ?></h3>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow"><?= $package['deskripsi'] ?></p>
                                
                                <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold text-slate-400 font-mono italic">Link: <?= $package['link'] ?></span>
                                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function editPackage(id, nama, deskripsi, link) {
            document.getElementById('packageId').value = id;
            document.getElementById('nama_paket').value = nama;
            document.getElementById('deskripsi').value = deskripsi;
            document.getElementById('link').value = link;

            document.getElementById('saveButton').style.display = 'none';
            document.getElementById('updateButton').style.display = 'block';
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>