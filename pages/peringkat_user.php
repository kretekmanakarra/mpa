<?php
session_start();

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header("Location: login_user.php");
    exit();
}
$user_id = $_SESSION['user_id'];

require 'config.php';require 'config.php';

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// --- 1. KONFIGURASI BOBOT PENILAIAN ---
$bobot_akademik = [
    'pu'  => 0.30, 
    'wk'  => 0.40, 
    'num' => 0.15, 
    'ing' => 0.15  
];

// PERBAIKAN: Bobot disamakan menjadi rata-rata (1/3 atau 33.33%) agar sama dengan kalkulasi ujian (Kec + Kcm + Kpr) / 3
$bobot_psikologi = [
    'kec' => 1/3, 
    'kcm' => 1/3, 
    'kpr' => 1/3  
];

$selected_table = isset($_GET['table']) ? $_GET['table'] : 'all_akademik';

function querySesiTerakhir($conn, $prefix, $label_cat, $weight = 1) {
    $queries = [];
    $res = $conn->query("SHOW TABLES LIKE '$prefix%'");
    while($t = $res->fetch_array()) {
        $tbl = $t[0];
        if (strpos($tbl, 'hasil_jawaban_') !== false) continue;
        if (in_array($tbl, ['hasil_tryout_summary', 'hasil_tryout_final', 'hasil_passhand'])) continue;

        $cUser = $conn->query("SHOW COLUMNS FROM `$tbl` LIKE 'id_user'");
        $uCol = ($cUser->num_rows > 0) ? "id_user" : "user_id";
        
        $cBobot = $conn->query("SHOW COLUMNS FROM `$tbl` LIKE 'bobot_nilai'");
        $sCol = ($cBobot->num_rows > 0) ? "bobot_nilai" : "jawaban_benar";
        
        $cTime = $conn->query("SHOW COLUMNS FROM `$tbl` WHERE Field IN ('waktu_selesai', 'tanggal')");
        $tCol = ($cTime->num_rows > 0) ? $tCol = $cTime->fetch_assoc()['Field'] : "id";

        $scoreExpr = ($sCol == 'bobot_nilai') ? "(SUM(t1.$sCol) / 320 * 100)" : "SUM(t1.$sCol)";

        $queries[] = "SELECT t1.$uCol AS uid, $scoreExpr AS raw_score, '$label_cat' AS cat, $weight AS weight
                      FROM `$tbl` t1
                      WHERE t1.$tCol = (SELECT MAX($tCol) FROM `$tbl` t2 WHERE t2.$uCol = t1.$uCol)
                      GROUP BY t1.$uCol";
    }
    return $queries;
}

$all_queries = [];
if ($selected_table == 'all_akademik') {
    $all_queries = array_merge($all_queries, querySesiTerakhir($conn, 'hasil_pengetahuan_umum', 'pu', $bobot_akademik['pu']));
    $all_queries = array_merge($all_queries, querySesiTerakhir($conn, 'hasil_wawasan_kebangsaan', 'wk', $bobot_akademik['wk']));
    $all_queries = array_merge($all_queries, querySesiTerakhir($conn, 'hasil_matematika', 'num', $bobot_akademik['num']));
    $all_queries = array_merge($all_queries, querySesiTerakhir($conn, 'hasil_bahasa_inggris', 'ing', $bobot_akademik['ing']));
} elseif ($selected_table == 'all_psikologi') {
    $all_queries[] = "SELECT id_user AS uid, skor_kecerdasan AS raw_score, 'kec' AS cat, {$bobot_psikologi['kec']} AS weight 
                      FROM hasil_psikologi WHERE id_hasil IN (SELECT MAX(id_hasil) FROM hasil_psikologi GROUP BY id_user)";
    $all_queries[] = "SELECT id_user AS uid, skor_kecermatan AS raw_score, 'kcm' AS cat, {$bobot_psikologi['kcm']} AS weight 
                      FROM hasil_psikologi WHERE id_hasil IN (SELECT MAX(id_hasil) FROM hasil_psikologi GROUP BY id_user)";
    $all_queries[] = "SELECT id_user AS uid, skor_kepribadian AS raw_score, 'kpr' AS cat, {$bobot_psikologi['kpr']} AS weight 
                      FROM hasil_psikologi WHERE id_hasil IN (SELECT MAX(id_hasil) FROM hasil_psikologi GROUP BY id_user)";
}

$peringkat_data = [];
$user_rank_info = null;

if (!empty($all_queries)) {
    $union_sql = implode(" UNION ALL ", $all_queries);
    $final_sql = "SELECT u.id, u.username, 
                  SUM(CASE WHEN g.cat = 'pu' THEN g.raw_score ELSE 0 END) as sc_pu,
                  SUM(CASE WHEN g.cat = 'wk' THEN g.raw_score ELSE 0 END) as sc_wk,
                  SUM(CASE WHEN g.cat = 'num' THEN g.raw_score ELSE 0 END) as sc_num,
                  SUM(CASE WHEN g.cat = 'ing' THEN g.raw_score ELSE 0 END) as sc_ing,
                  SUM(CASE WHEN g.cat = 'kec' THEN g.raw_score ELSE 0 END) as sc_kec,
                  SUM(CASE WHEN g.cat = 'kcm' THEN g.raw_score ELSE 0 END) as sc_kcm,
                  SUM(CASE WHEN g.cat = 'kpr' THEN g.raw_score ELSE 0 END) as sc_kpr,
                  SUM(g.raw_score * g.weight) as total_akhir
                  FROM ($union_sql) AS g
                  INNER JOIN users u ON g.uid = u.id
                  GROUP BY u.id, u.username
                  ORDER BY total_akhir DESC";

    $result = $conn->query($final_sql);
    if ($result) {
        $rank = 1;
        while ($row = $result->fetch_assoc()) {
            $data = [
                'rank' => $rank, 'nama' => $row['username'],
                'pu' => (float)$row['sc_pu'], 'wk' => (float)$row['sc_wk'], 'num' => (float)$row['sc_num'], 'ing' => (float)$row['sc_ing'],
                'kec' => (float)$row['sc_kec'], 'kcm' => (float)$row['sc_kcm'], 'kpr' => (float)$row['sc_kpr'],
                'total' => round($row['total_akhir'], 2), 'is_me' => ($row['id'] == $user_id)
            ];
            if ($rank <= 10) $peringkat_data[] = $data;
            if ($row['id'] == $user_id) $user_rank_info = $data;
            $rank++;
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id" ng-app="MPAApp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Leaderboard | MPA Academy</title>
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* IMPLEMENTASI ZOOM 67% */
        html { zoom: 0.67; } 
        @media screen and (max-width: 768px) { html { zoom: 1; } } /* Normal kembali di HP agar tidak kekecilan */

        body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; overflow-x: hidden; }
        .sidebar-white { background: white; border-right: 1px solid #e2e8f0; width: 18rem; transition: transform 0.3s ease; }
        
        /* Navigasi Mobile Perbaikan */
        @media (max-width: 768px) {
            .sidebar-white { transform: translateX(-100%); position: fixed; height: 100vh; }
            .sidebar-white.active { transform: translateX(0); }
            .main-content { margin-left: 0 !important; width: 100% !important; }
        }

        .nav-link-premium { transition: all 0.2s ease; color: #64748b; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; padding: 0.85rem 1.25rem; border-radius: 14px; }
        .nav-link-premium.active { background: #0f172a; color: white !important; box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.2); }
        .nav-link-premium:hover:not(.active) { background: #f1f5f9; color: #0f172a; transform: translateX(4px); }
        .glass-card { background: white; border-radius: 2rem; border: 1px solid #e2e8f0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .rank-number { background: linear-gradient(45deg, #0f172a, #4f46e5); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.75rem; }
        [ng-cloak] { display: none !important; }
        .main-content { margin-left: 18rem; width: calc(100% - 18rem); }
    </style>
</head>
<body ng-controller="RankController" ng-cloak>

<div class="flex min-h-screen">
    <div id="mobile-nav-header" class="md:hidden fixed top-0 left-0 w-full bg-white border-b p-4 z-[60] flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="uploads/mpa2.png" alt="Logo" class="w-8 h-8 object-contain">
            <span class="font-black text-xs italic uppercase tracking-tighter">MPA Academy</span>
        </div>
        <button onclick="toggleSidebar()" class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <aside id="sidebar-main" class="sidebar-white fixed top-0 left-0 h-screen z-50 flex flex-col p-6 shadow-2xl md:shadow-none">
        <div class="flex items-center justify-between mb-12 px-2">
            <div class="flex items-center space-x-3">
                <img src="uploads/mpa2.png" alt="Logo" class="w-12 h-12 object-contain">
                <h1 class="text-base font-black text-slate-800 tracking-tighter italic leading-none uppercase">MANAKARRA<br><span class="text-indigo-600 text-sm">POLICE ACADEMY</span></h1>
            </div>
            <button onclick="toggleSidebar()" class="md:hidden text-slate-400"><i class="fas fa-times"></i></button>
        </div>

        <nav class="flex-1 space-y-4 overflow-y-auto pr-2">
            <a href="dashboard_casis.php" class="nav-link-premium mb-6 text-indigo-700 bg-indigo-50 border border-indigo-100">
                <i class="fas fa-arrow-left mr-3"></i><span>Dashboard Utama</span>
            </a>
            <div class="pb-2 px-3 text-[11px] font-extrabold text-slate-400 uppercase tracking-[0.2em]">Peringkat Global</div>
            <a href="peringkat_user.php?table=all_akademik" class="nav-link-premium <?= $selected_table == 'all_akademik' ? 'active' : '' ?>">
                <i class="fas fa-star mr-3 text-lg"></i> Global Rank Akademik
            </a>
            <a href="peringkat_user.php?table=all_psikologi" class="nav-link-premium <?= $selected_table == 'all_psikologi' ? 'active' : '' ?>">
                <i class="fas fa-brain mr-3 text-lg"></i> Global Rank Psikologi
            </a>
        </nav>

        <div class="mt-auto border-t pt-6">
            <a href="logout_user.php" class="flex items-center px-5 py-4 text-red-600 font-extrabold text-sm hover:bg-red-50 rounded-2xl transition-all">
                <i class="fas fa-power-off mr-3"></i><span>Keluar Akun</span>
            </a>
        </div>
    </aside>

    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-[45] hidden"></div>

    <main class="main-content p-6 md:p-12 mt-16 md:mt-0">
        <header class="mb-12 flex flex-col lg:flex-row lg:items-end justify-between gap-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest mb-4">
                    <i class="fas fa-trophy text-xs"></i> Leaderboard System
                </div>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight uppercase italic leading-tight">
                    <?= ($selected_table == 'all_akademik' ? 'Ranking Global <span class="text-indigo-600">Akademik</span>' : 'Ranking Global <span class="text-indigo-600">Psikologi</span>') ?>
                </h2>
                <p class="text-slate-500 text-base font-medium mt-3">Menampilkan 10 peserta terbaik berdasarkan akumulasi skor sesi terakhir.</p>
            </div>
            
            <?php if($user_rank_info): ?>
            <div class="bg-white border-2 border-indigo-600 p-6 px-8 rounded-[2rem] shadow-2xl shadow-indigo-100 flex items-center gap-6">
                <div class="h-16 w-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-3xl font-black text-white">
                    <?= $user_rank_info['rank'] ?>
                </div>
                <div>
                    <div class="text-[11px] font-black text-indigo-600 uppercase tracking-[0.2em] mb-1">Peringkat Anda</div>
                    <div class="text-3xl font-black text-slate-900 italic"><?= number_format($user_rank_info['total'], 2) ?> <span class="text-sm font-bold text-slate-400 not-italic">POIN</span></div>
                </div>
            </div>
            <?php endif; ?>
        </header>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-900/[0.02] border-b">
                            <th class="px-10 py-7 text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Posisi</th>
                            <th class="px-6 py-7 text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Data Peserta & Analisis Bobot</th>
                            <th class="px-10 py-7 text-xs font-black text-slate-400 uppercase tracking-[0.2em] text-right">Total Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr ng-repeat="user in ranks" ng-class="{'bg-indigo-50/40': user.is_me}" class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-10 py-10">
                                <div class="flex items-center gap-5">
                                    <span class="rank-number font-black italic">#{{ user.rank }}</span>
                                    <i ng-if="user.rank == 1" class="fas fa-crown text-3xl text-amber-500"></i>
                                </div>
                            </td>
                            <td class="px-6 py-10">
                                <div class="flex flex-col gap-4">
                                    <div class="flex items-center gap-3">
                                        <span class="font-extrabold text-slate-900 text-2xl capitalize tracking-tight">{{ user.nama }}</span>
                                        <span ng-if="user.is_me" class="bg-indigo-600 text-[10px] text-white px-3 py-1 rounded-full font-black uppercase tracking-widest shadow-md">Profil Saya</span>
                                    </div>
                                    
                                    <div class="flex flex-wrap gap-3" ng-if="selectedTable == 'all_akademik'">
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[80px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">PU (30%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.pu * 0.3) | number:2}}</span>
                                        </div>
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[80px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">WK (40%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.wk * 0.4) | number:2}}</span>
                                        </div>
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[80px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">MAT (15%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.num * 0.15) | number:2}}</span>
                                        </div>
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[80px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">ING (15%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.ing * 0.15) | number:2}}</span>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap gap-3" ng-if="selectedTable == 'all_psikologi'">
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[100px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">Kecerdasan (33.3%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.kec / 3) | number:2}}</span>
                                        </div>
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[100px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">Kepribadian (33.3%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.kpr / 3) | number:2}}</span>
                                        </div>
                                        <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm flex flex-col min-w-[100px]">
                                            <span class="text-[9px] text-slate-400 font-black uppercase mb-1">Kecermatan (33.3%)</span>
                                            <span class="text-base font-black text-slate-800">{{(user.kcm / 3) | number:2}}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 py-10 text-right">
                                <div class="text-5xl font-black text-slate-900 italic group-hover:text-indigo-600 transition-colors">
                                    {{ user.total | number:2 }}
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    angular.module('MPAApp', []).controller('RankController', function($scope) {
        $scope.ranks = <?= json_encode($peringkat_data) ?> || [];
        $scope.selectedTable = "<?= $selected_table ?>";
    });

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar-main');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('hidden');
    }
</script>
</body>
</html>