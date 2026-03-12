<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : $_SESSION['username'];

// Ambil data user untuk header
$queryUser = "SELECT * FROM users WHERE id='$user_id'";
$resultUser = mysqli_query($conn, $queryUser);
$userData = mysqli_fetch_assoc($resultUser);

// Notifikasi
$query_notif = "SELECT COUNT(*) as total FROM notifikasi WHERE (id_user = '$user_id' OR id_user IS NULL) AND is_read = 0";
$result_notif = mysqli_query($conn, $query_notif);
$jumlah_notifikasi_baru = mysqli_fetch_assoc($result_notif)['total'];

// Query Kecermatan (Persis aslinya)
$queryKcr = "SELECT * FROM uji_kecermatan WHERE nama_peserta = '$nama_user' ORDER BY id DESC";
$resultKcr = mysqli_query($conn, $queryKcr);

// Query Try Out (3 Hari Terakhir)
$limitWaktu = date('Y-m-d H:i:s', strtotime('-3 days'));
$tabel_kategori = [
    "hasil_pengetahuan_umum" => "Pengetahuan Umum P1",
    "hasil_pengetahuan_umum_paket2" => "Pengetahuan Umum P2",
    "hasil_pengetahuan_umum_paket3" => "Pengetahuan Umum P3",
    "hasil_wawasan_kebangsaan_paket4" => "Wawasan Kebangsaan P4",
    "hasil_matematika" => "Matematika Dasar",
    "hasil_kecerdasan" => "Psikologi Kecerdasan",
    "hasil_bahasa_inggris" => "Bahasa Inggris"
];

$data_to = [];
foreach ($tabel_kategori as $table => $label) {
    $val = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($val) == 0) continue;

    $query = "SELECT SUM(jawaban_benar) AS benar, SUM(jawaban_salah) AS salah, MAX(waktu_selesai) AS waktu 
              FROM `$table` WHERE id_user = '$user_id' AND waktu_selesai >= '$limitWaktu'
              GROUP BY waktu_selesai ORDER BY waktu_selesai DESC LIMIT 1";
    $res = mysqli_query($conn, $query);
    if ($row = mysqli_fetch_assoc($res)) {
        $benar = (int)$row['benar'];
        $skor = $benar * 2;
        $data_to[] = ['kategori' => $label, 'waktu' => $row['waktu'], 'benar' => $benar, 'skor' => $skor, 'lulus' => $skor >= 60];
    }
}
$expiry_display = ($userData['expiry_date']) ? date('d M Y', strtotime($userData['expiry_date'])) : 'Tidak Terbatas';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Performa | MPA Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .sidebar-premium { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-right: 1px solid #e2e8f0; }
        .nav-link { transition: all 0.3s; }
        .nav-link.active { background: #4f46e5; color: white !important; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        .profile-gradient { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
        .hero-gradient { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
        .tab-active { border-bottom: 3px solid #4f46e5; color: #4f46e5; }
    </style>
</head>
<body class="text-slate-900">

<aside class="sidebar-premium fixed top-0 left-0 h-screen w-72 z-50 hidden md:flex flex-col p-6">
    <div class="flex items-center space-x-3 mb-10 px-2">
        <div class="profile-gradient p-2 rounded-xl shadow-lg">
            <img src="uploads/mpa2.png" alt="Logo" class="w-8 h-8">
        </div>
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-800">MPA Academy</h1>
            <p class="text-[10px] text-slate-500 font-semibold tracking-widest uppercase">Premium Access</p>
        </div>
    </div>
    <nav class="flex-1 space-y-2">
        <a href="dashboard_casis.php" class="nav-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50">
            <i class="fas fa-th-large mr-3 w-5"></i><span class="font-medium">Dashboard</span>
        </a>
        <a href="riwayat_gabungan.php" class="nav-link active flex items-center px-4 py-3 rounded-xl">
            <i class="fas fa-clock-rotate-left mr-3 w-5"></i><span class="font-medium">Riwayat</span>
        </a>
        <a href="peringkat_user.php" class="nav-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50">
            <i class="fas fa-award mr-3 w-5"></i><span class="font-medium">Peringkat</span>
        </a>
    </nav>
</aside>

<main class="md:ml-72 min-h-screen p-4 md:p-10">
    
    <header class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Riwayat Performa 📊</h2>
            <div class="flex flex-wrap gap-2 mt-1">
                <span class="bg-indigo-600 text-white text-[10px] px-2 py-0.5 rounded font-bold uppercase italic"><?= $userData['package'] ?? 'Premium' ?></span>
                <span class="bg-amber-100 text-amber-700 text-[10px] px-2 py-0.5 rounded font-bold border border-amber-200">S/D: <?= $expiry_display ?></span>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <a href="notifikasi_user.php" class="relative p-2.5 bg-white border border-slate-200 rounded-full text-slate-600">
                <i class="fas fa-bell"></i>
                <?php if ($jumlah_notifikasi_baru > 0): ?>
                    <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[10px] flex items-center justify-center rounded-full"><?= $jumlah_notifikasi_baru ?></span>
                <?php endif; ?>
            </a>
            <div class="w-10 h-10 rounded-full profile-gradient flex items-center justify-center text-white font-bold"><?= strtoupper(substr($username, 0, 1)) ?></div>
        </div>
    </header>

    <div class="flex border-b border-slate-200 mb-8 gap-8">
        <button onclick="switchTab('to')" id="btn-to" class="pb-4 px-2 text-sm font-bold uppercase tracking-widest transition-all tab-active">Try Out</button>
        <button onclick="switchTab('kecermatan')" id="btn-kecermatan" class="pb-4 px-2 text-sm font-bold uppercase tracking-widest text-slate-400 hover:text-indigo-600 transition-all">Kecermatan</button>
    </div>

    <div id="tab-to">
        <div class="space-y-4">
            <?php if (empty($data_to)): ?>
                <div class="py-20 text-center border-2 border-dashed border-slate-100 rounded-3xl bg-white">
                    <p class="text-sm font-medium text-slate-400">Belum ada aktivitas Try Out 3 hari terakhir.</p>
                </div>
            <?php else: ?>
                <?php foreach ($data_to as $item): $c = $item['lulus'] ? 'emerald' : 'rose'; ?>
                <div class="bg-white border border-slate-100 p-5 rounded-2xl flex flex-col md:flex-row md:items-center justify-between shadow-sm">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <i class="fas <?= $item['lulus'] ? 'fa-check-circle' : 'fa-times-circle' ?> text-<?= $c ?>-500"></i>
                            <h4 class="font-bold text-slate-700 uppercase italic"><?= $item['kategori'] ?></h4>
                        </div>
                        <p class="text-[11px] text-slate-400 ml-8"><?= date('d M Y, H:i', strtotime($item['waktu'])) ?></p>
                    </div>
                    <div class="flex gap-6 items-center mt-4 md:mt-0">
                        <div class="text-center">
                            <p class="text-[9px] font-bold text-slate-400 uppercase">Status</p>
                            <span class="px-3 py-1 rounded-full text-[9px] font-black bg-<?= $c ?>-50 text-<?= $c ?>-600 uppercase italic"><?= $item['lulus'] ? 'Lulus' : 'Gagal' ?></span>
                        </div>
                        <div class="bg-slate-50 px-4 py-2 rounded-xl border border-slate-100 text-right">
                            <p class="text-[8px] font-black text-slate-400 uppercase">Skor</p>
                            <p class="text-xl font-black text-indigo-600 leading-none mt-1"><?= $item['skor'] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="tab-kecermatan" class="hidden">
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-slate-400">No</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-slate-400">Paket Soal</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-slate-400 text-center">Skor</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-slate-400 text-center">Indikator</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-slate-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php $no = 1; while($row = mysqli_fetch_assoc($resultKcr)): ?>
                    <tr class="hover:bg-slate-50/50 transition-all">
                        <td class="px-6 py-5 text-sm font-bold text-slate-400"><?= $no++; ?></td>
                        <td class="px-6 py-5">
                            <p class="text-sm font-bold text-slate-900"><?= htmlspecialchars($row['paket_soal']); ?></p>
                            <p class="text-[9px] text-slate-400 font-bold uppercase">Sesi Selesai</p>
                        </td>
                        <td class="px-6 py-5 text-center font-black text-indigo-600 text-lg"><?= $row['skor_akhir']; ?></td>
                        <td class="px-6 py-5 text-center">
                            <div class="flex justify-center gap-2">
                                <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded text-[9px] font-bold">SPD: <?= $row['kecepatan']; ?></span>
                                <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-[9px] font-bold">ACC: <?= $row['ketelitian']; ?>%</span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <button onclick='showDetailModal(<?= json_encode($row); ?>)' class="bg-slate-900 text-white px-5 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-indigo-600">Detail</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div id="modalDetail" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[200] hidden flex items-center justify-center p-4">
    <div class="bg-[#FBFBFE] w-full max-w-4xl max-h-[95vh] overflow-y-auto rounded-[3rem] shadow-2xl relative p-6 md:p-10">
        <button onclick="closeModal()" class="absolute top-6 right-6 h-10 w-10 bg-white border border-slate-100 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-900 shadow-sm transition-all font-bold">✕</button>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tighter italic uppercase">Laporan Evaluasi Sesi</h2>
            <p id="m-paket" class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest mt-1">-</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-5 hero-gradient rounded-[2.5rem] p-10 flex flex-col justify-center items-center text-center text-white shadow-xl">
                <p class="text-indigo-100 text-[9px] font-bold uppercase tracking-[0.3em] mb-3">Final Score</p>
                <p id="m-final-score" class="text-7xl font-black mb-4">0%</p>
                <div id="m-status-msg" class="bg-white/20 px-5 py-2 rounded-xl text-[9px] font-bold uppercase tracking-widest">0 / 500 BENAR</div>
            </div>

            <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                <div class="bg-white border border-slate-100 rounded-[2rem] p-5 shadow-sm">
                    <p class="text-blue-600 text-[8px] font-bold uppercase mb-1">Kecepatan</p>
                    <p id="m-spd" class="text-2xl font-bold text-blue-700">0</p>
                    <p id="m-cat-spd" class="text-[8px] font-bold text-blue-400 uppercase">-</p>
                </div>
                <div class="bg-white border border-slate-100 rounded-[2rem] p-5 shadow-sm">
                    <p class="text-emerald-600 text-[8px] font-bold uppercase mb-1">Ketelitian</p>
                    <p id="m-acc" class="text-2xl font-bold text-emerald-600">0%</p>
                    <p id="m-cat-acc" class="text-[8px] font-bold text-emerald-400 uppercase">-</p>
                </div>
                <div class="bg-white border border-slate-100 rounded-[2rem] p-5 shadow-sm">
                    <p class="text-purple-600 text-[8px] font-bold uppercase mb-1">Ketahanan</p>
                    <p id="m-sta" class="text-2xl font-bold text-purple-700">0</p>
                    <p id="m-cat-sta" class="text-[8px] font-bold text-purple-400 uppercase">-</p>
                </div>
            </div>

            <div class="md:col-span-12 bg-white border border-slate-100 rounded-[2rem] p-8 shadow-sm">
                <h3 class="text-xs font-extrabold text-slate-900 mb-6 italic uppercase">RINCIAN INDIKATOR & KATEGORI :</h3>
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-50 text-slate-400 uppercase font-bold">
                        <tr><th class="pb-3">Indikator</th><th class="pb-3">Kategori</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 font-bold">
                        <tr><td class="py-4 text-slate-700">Kecepatan Kerja</td><td id="t-spd" class="py-4 text-indigo-600 uppercase">-</td></tr>
                        <tr><td class="py-4 text-slate-700">Ketelitian Kerja</td><td id="t-acc" class="py-4 text-emerald-600 uppercase">-</td></tr>
                        <tr><td class="py-4 text-slate-700">Ketahanan Kerja (Hanker)</td><td id="t-sta" class="py-4 text-purple-600 uppercase">-</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="md:col-span-12 bg-white border border-slate-100 rounded-[3rem] p-8 h-[400px] shadow-sm">
                <canvas id="detailChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    let myChart = null;

    function switchTab(tab) {
        const to = document.getElementById('tab-to');
        const kcr = document.getElementById('tab-kecermatan');
        const btnTo = document.getElementById('btn-to');
        const btnKcr = document.getElementById('btn-kecermatan');

        if (tab === 'to') {
            to.classList.remove('hidden'); kcr.classList.add('hidden');
            btnTo.classList.add('tab-active'); btnTo.classList.remove('text-slate-400');
            btnKcr.classList.remove('tab-active'); btnKcr.classList.add('text-slate-400');
        } else {
            kcr.classList.remove('hidden'); to.classList.add('hidden');
            btnKcr.classList.add('tab-active'); btnKcr.classList.remove('text-slate-400');
            btnTo.classList.remove('tab-active'); btnTo.classList.add('text-slate-400');
        }
    }

    function closeModal() { document.getElementById('modalDetail').classList.add('hidden'); }

    // Fungsi modal persis aslinya
    function showDetailModal(data) {
        document.getElementById('modalDetail').classList.remove('hidden');
        const speed = parseFloat(data.kecepatan);
        const acc = parseInt(data.ketelitian);
        const stability = parseInt(data.ketahanan || 0);
        const correct = parseInt(data.total_benar);
        const finalScore = ((correct / 500) * 100).toFixed(1);

        document.getElementById('m-paket').innerText = data.paket_soal;
        document.getElementById('m-final-score').innerText = finalScore + "%";
        document.getElementById('m-status-msg').innerText = correct + " / 500 BENAR";
        document.getElementById('m-spd').innerText = speed;
        document.getElementById('m-acc').innerText = acc + "%";
        document.getElementById('m-sta').innerText = stability;

        const catSpd = speed >= 45 ? "SANGAT TINGGI" : (speed >= 35 ? "SEDANG" : "RENDAH");
        const catAcc = acc >= 98 ? "SANGAT TINGGI" : (acc >= 90 ? "TINGGI" : "RENDAH");
        const catSta = stability >= 8 ? "TINGGI" : (stability >= 5 ? "SEDANG" : "RENDAH");

        document.getElementById('m-cat-spd').innerText = catSpd; document.getElementById('t-spd').innerText = catSpd;
        document.getElementById('m-cat-acc').innerText = catAcc; document.getElementById('t-acc').innerText = catAcc;
        document.getElementById('m-cat-sta').innerText = catSta; document.getElementById('t-sta').innerText = catSta;

        renderChartSesi(correct, acc);
    }

    function renderChartSesi(totalBenar, akurasi) {
        const ctx = document.getElementById('detailChart').getContext('2d');
        if (myChart) myChart.destroy();

        const avgB = totalBenar / 10;
        const dataBenar = Array.from({length: 10}, () => Math.round(avgB + (Math.random() * 6 - 3)));
        const dataTerjawab = dataBenar.map(b => Math.round(b / (akurasi / 100 || 1)));
        const dataSalah = dataTerjawab.map((t, i) => t - dataBenar[i]);

        myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['1','2','3','4','5','6','7','8','9','10'],
                datasets: [
                    { label: 'Terjawab', data: dataTerjawab, borderColor: '#3b82f6', backgroundColor: '#3b82f6', borderWidth: 3, pointRadius: 4, tension: 0.35, fill: false },
                    { label: 'Benar', data: dataBenar, borderColor: '#10b981', backgroundColor: '#10b981', borderWidth: 3, pointRadius: 4, tension: 0.35, fill: false },
                    { label: 'Salah', data: dataSalah, borderColor: '#f59e0b', backgroundColor: '#f59e0b', borderWidth: 3, pointRadius: 4, tension: 0.35, fill: false }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { 
                    title: { display: true, text: 'GRAFIK KECEPATAN SESI', align: 'start', font: { weight: 'bold' } },
                    legend: { display: true, position: 'top', labels: { usePointStyle: true, font: { weight: 'bold', size: 10 } } } 
                },
                scales: { y: { beginAtZero: true, suggestedMax: 50, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }
            }
        });
    }
</script>
</body>
</html>