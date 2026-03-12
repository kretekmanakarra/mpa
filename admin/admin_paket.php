<?php
// Koneksi database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$koneksi = new mysqli($host, $user, $password, $database);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// LOGIKA UPDATE STATUS
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $current_status = $_GET['status'];
    $new_status = ($current_status == 'aktif') ? 'nonaktif' : 'aktif';
    
    $update = $koneksi->query("UPDATE paket_pu SET status = '$new_status' WHERE id = $id");
    if ($update) {
        header("Location: admin_paket.php?msg=success");
        exit();
    }
}

// Ambil semua data paket
$query = "SELECT * FROM paket_pu ORDER BY id DESC";
$result = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kontrol Paket Ujian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .status-toggle { transition: all 0.3s ease; }
    </style>
</head>
<body class="p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900">Kontrol <span class="text-blue-600">Paket Ujian</span></h1>
                <p class="text-slate-500">Aktifkan atau nonaktifkan paket yang muncul di halaman depan.</p>
            </div>
            <a href="index.php" class="text-sm font-bold text-blue-600 hover:underline">
                <i class="fas fa-external-link-alt mr-1"></i> Lihat Halaman User
            </a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 text-sm font-bold rounded shadow-sm">
                Status paket berhasil diperbarui!
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Nama Paket</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="<?= $row['status'] == 'nonaktif' ? 'bg-slate-50/50' : '' ?>">
                            <td class="px-6 py-6">
                                <div class="font-bold text-slate-800 text-lg"><?= htmlspecialchars($row['nama_paket']) ?></div>
                                <div class="text-xs text-slate-400"><?= htmlspecialchars($row['deskripsi']) ?></div>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <?php if($row['status'] == 'aktif'): ?>
                                    <span class="px-3 py-1 bg-green-100 text-green-600 text-[10px] font-black rounded-full uppercase">Aktif</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-red-100 text-red-600 text-[10px] font-black rounded-full uppercase">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-6 text-right">
                                <a href="admin_paket.php?action=toggle&id=<?= $row['id'] ?>&status=<?= $row['status'] ?>" 
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold status-toggle shadow-sm
                                   <?= $row['status'] == 'aktif' 
                                       ? 'bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white' 
                                       : 'bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white' ?>">
                                    <i class="fas <?= $row['status'] == 'aktif' ? 'fa-power-off' : 'fa-check-circle' ?>"></i>
                                    <?= $row['status'] == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>