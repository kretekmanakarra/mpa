<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';
$koneksi = new mysqli($host, $user, $password, $database);

// Proses Toggle Status
if (isset($_GET['id']) && isset($_GET['current_status'])) {
    $id = intval($_GET['id']);
    $new_status = ($_GET['current_status'] == 'aktif') ? 'nonaktif' : 'aktif';
    $koneksi->query("UPDATE paket_wk SET status = '$new_status' WHERE id = $id");
    header("Location: admin_wk.php");
    exit();
}

$result = $koneksi->query("SELECT * FROM paket_wk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin WK - Control Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-black text-slate-800 mb-8">Manajemen Paket <span class="text-red-600">WK</span></h1>
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="p-6 text-xs font-black text-slate-400 uppercase">Paket</th>
                        <th class="p-6 text-xs font-black text-slate-400 uppercase text-center">Status</th>
                        <th class="p-6 text-xs font-black text-slate-400 uppercase text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="p-6 font-bold text-slate-700"><?= $row['nama_paket'] ?></td>
                        <td class="p-6 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase <?= $row['status'] == 'aktif' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="p-6 text-right">
                            <a href="admin_wk.php?id=<?= $row['id'] ?>&current_status=<?= $row['status'] ?>" 
                               class="inline-block px-6 py-2 rounded-xl text-xs font-bold transition-all <?= $row['status'] == 'aktif' ? 'bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white' : 'bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white' ?>">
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