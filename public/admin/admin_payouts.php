<?php
session_start();
require_once '../../src/includes/config.php';

// --- LOGIKA APPROVAL / REJECT ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_wd = (int)$_GET['id'];
    $status = ($_GET['action'] === 'approve') ? 'approved' : 'rejected';
    
    // Update status penarikan
    $conn->query("UPDATE withdrawals SET status = '$status' WHERE id = $id_wd");
    header("Location: " . $_SERVER['PHP_SELF'] . "?status=updated");
    exit();
}

// --- 1. DATA PENARIKAN SALDO (Withdrawals) ---
$query_wd = "SELECT w.*, u.username 
             FROM withdrawals w 
             LEFT JOIN users u ON w.id_user = u.id 
             ORDER BY w.created_at DESC";
$result_wd = $conn->query($query_wd);
$total_requests = ($result_wd) ? $result_wd->num_rows : 0;

// --- 2. DATA REFERRAL (Melihat Jumlah Pengguna Kode) ---
// Query ini mengambil user yang kodenya dipakai orang lain, menghitung jumlahnya, dan menampilkan nama pemilik kode
$query_target = "SELECT u2.username, u1.referred_by, COUNT(*) as total_ref 
                 FROM users u1
                 JOIN users u2 ON u1.referred_by = u2.referral_code
                 WHERE u1.referred_by IS NOT NULL AND u1.referred_by != ''
                 GROUP BY u1.referred_by 
                 ORDER BY total_ref DESC";
$result_target = $conn->query($query_target);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payouts & Affiliates | MPA Elite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; color: #1e293b; }
        .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; transition: all 0.3s ease; }
        .status-pill { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.25rem 0.75rem; border-radius: 9999px; }
        .btn-action { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="antialiased pb-10">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="bg-blue-600 p-2.5 rounded-xl text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-shield-halved text-xl"></i>
                </div>
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900 leading-none">MPA ELITE</h1>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-1">Management System</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="dashboard_admin.php" class="text-sm font-semibold text-slate-600 hover:text-blue-600 px-4 transition-colors">Dashboard</a>
                <div class="h-6 w-[1px] bg-slate-200 mx-2"></div>
                <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-full border border-slate-100">
                    <span class="h-2 w-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Admin Online</span>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 mt-10">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="premium-card p-6 flex items-center gap-5">
                <div class="h-14 w-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-hand-holding-dollar"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Payout Requests</p>
                    <p class="text-2xl font-black text-slate-800"><?= $total_requests ?></p>
                </div>
            </div>
            </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-8">
                <div class="premium-card overflow-hidden">
                    <div class="p-6 border-b border-slate-100 bg-white flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-clock text-blue-500"></i>
                            Antrian Penarikan Saldo
                        </h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/50 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                                    <th class="px-6 py-4">User & Date</th>
                                    <th class="px-6 py-4">Nominal</th>
                                    <th class="px-6 py-4">Metode Pembayaran</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if ($result_wd && $result_wd->num_rows > 0): ?>
                                    <?php while($row = $result_wd->fetch_assoc()): ?>
                                    <tr class="hover:bg-slate-50/80 transition-all group">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($row['username'] ?? 'User Dihapus') ?></p>
                                            <p class="text-[10px] text-slate-400 font-medium"><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-extrabold text-blue-700 text-sm">Rp <?= number_format($row['amount'], 0, ',', '.') ?></p>
                                        </td>
                                        <td class="px-6 py-4 text-xs">
                                            <span class="font-bold text-slate-700 block mb-0.5"><?= htmlspecialchars($row['method']) ?></span>
                                            <span class="font-mono text-slate-400 bg-slate-100 px-1 rounded"><?= htmlspecialchars($row['account_number']) ?></span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php 
                                                if($row['status'] == 'pending') echo '<span class="status-pill bg-amber-50 text-amber-600 border border-amber-100">Pending</span>';
                                                elseif($row['status'] == 'approved') echo '<span class="status-pill bg-emerald-50 text-emerald-600 border border-emerald-100">Sukses</span>';
                                                else echo '<span class="status-pill bg-rose-50 text-rose-600 border border-rose-100">Ditolak</span>';
                                            ?>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <?php if($row['status'] == 'pending'): ?>
                                            <div class="flex justify-end gap-2">
                                                <a href="?action=approve&id=<?= $row['id'] ?>" onclick="return confirm('Setujui pembayaran ini?')" class="btn-action h-8 w-8 bg-blue-600 text-white rounded-lg flex items-center justify-center shadow-md shadow-blue-100">
                                                    <i class="fas fa-check text-xs"></i>
                                                </a>
                                                <a href="?action=reject&id=<?= $row['id'] ?>" onclick="return confirm('Tolak pembayaran ini?')" class="btn-action h-8 w-8 bg-white text-rose-500 border border-rose-200 rounded-lg flex items-center justify-center hover:bg-rose-50">
                                                    <i class="fas fa-times text-xs"></i>
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="py-12 text-center text-slate-400 font-medium italic text-sm">Belum ada permintaan penarikan saldo.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="premium-card p-6 bg-white shadow-xl shadow-slate-200/50">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="font-bold text-slate-800">Affiliate Monitor</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Berdasarkan Penggunaan Kode</p>
                        </div>
                        <i class="fas fa-users-rays text-blue-500 text-xl"></i>
                    </div>
                    
                    <div class="space-y-4">
                        <?php if ($result_target && $result_target->num_rows > 0): ?>
                            <?php while($target = $result_target->fetch_assoc()): ?>
                            <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex justify-between items-center group transition-all hover:border-blue-300">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 border border-slate-100 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-id-badge"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800"><?= htmlspecialchars($target['username']) ?></p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[10px] font-bold text-blue-600 tracking-tighter bg-blue-50 px-1.5 rounded uppercase">Kode: <?= htmlspecialchars($target['referred_by']) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-baseline justify-end gap-1">
                                        <p class="text-xl font-black text-slate-800"><?= $target['total_ref'] ?></p>
                                        <i class="fas fa-user text-[10px] text-slate-300"></i>
                                    </div>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase leading-none">Pengguna Kode</p>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="py-10 text-center border-2 border-dashed border-slate-100 rounded-3xl">
                                <p class="text-xs text-slate-400 font-medium italic">Data referral belum tersedia.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-8 p-4 bg-blue-600 rounded-2xl text-white">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-circle-info opacity-70"></i>
                            <p class="text-[11px] font-bold uppercase tracking-wider">Info Sistem</p>
                        </div>
                        <p class="text-xs leading-relaxed opacity-90">Daftar ini menunjukkan pemilik kode referral dan berapa banyak orang yang mendaftar menggunakan kode mereka.</p>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>