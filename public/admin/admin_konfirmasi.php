<?php
session_start();
require_once '../../src/includes/config.php';

// Pastikan hanya admin yang bisa akses (is_admin = 1)
// if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
//     die("Akses khusus Admin.");
// }

// Ambil semua user yang belum aktif
$query = "SELECT id, username, phone, package, is_active FROM users WHERE is_active = 0 ORDER BY id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Aktivasi | Admin MPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Konfirmasi Pembayaran Member</h2>
        
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-900 text-white text-sm uppercase">
                    <tr>
                        <th class="p-4">Username</th>
                        <th class="p-4">Paket</th>
                        <th class="p-4">WhatsApp</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    <?php while($user = $result->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-4 font-bold"><?= $user['username'] ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-xs font-bold">
                                <?= $user['package'] ?>
                            </span>
                        </td>
                        <td class="p-4"><?= $user['phone'] ?></td>
                        <td class="p-4">
                            <span class="text-amber-500 text-xs font-bold italic">Menunggu Bayar</span>
                        </td>
                        <td class="p-4 text-center">
                            <a href="../../src/process/proses_aktivasi.php?id=<?= $user['id'] ?>" 
                               onclick="return confirm('Aktifkan akun ini?')"
                               class="bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-green-700">
                                <i class="fas fa-check mr-1"></i> Aktifkan
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($result->num_rows == 0): ?>
                    <tr>
                        <td colspan="5" class="p-10 text-center text-slate-400 italic">Tidak ada pembayaran pending.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>