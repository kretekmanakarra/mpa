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
$username = $_SESSION['username'] ?? 'Peserta';
$userId   = $_SESSION['user_id'];
$view     = $_GET['view'] ?? 'ujian';

// ==========================================
// LOGIKA PENGACAKAN STATIS (HANYA SAAT RESET)
// ==========================================
function generateRandomOrder($conn) {
    // Pastikan tabel soal_kepribadian_paket4 tersedia
    $resIds = $conn->query("SELECT id FROM soal_kepribadian_paket4");
    $allIds = [];
    if($resIds) {
        while($r = $resIds->fetch_assoc()) $allIds[] = $r['id'];
    }
    shuffle($allIds);
    return $allIds;
}

if ($view == 'reset') {
    $conn->query("DELETE FROM hasil_kepribadian_paket4 WHERE id_user = $userId");
    $_SESSION['soal_order_p4'] = generateRandomOrder($conn);
    unset($_SESSION['opsi_acak_p4']);
    header('Location: ?view=ujian');
    exit;
}

if (!isset($_SESSION['soal_order_p4'])) {
    $_SESSION['soal_order_p4'] = generateRandomOrder($conn);
}

// ==========================================
// LOGIKA API
// ==========================================
if (isset($_GET['action'])) {
    // Ambil Soal Berdasarkan Urutan Acak Sesi
    if ($_GET['action'] == 'get_soal') {
        $index = (int)$_GET['index'];
        $realId = $_SESSION['soal_order_p4'][$index];
        
        $res = $conn->query("SELECT * FROM soal_kepribadian_paket4 WHERE id = $realId");
        if($r = $res->fetch_assoc()) {
            // Urutan Opsi tetap statis selama sesi aktif
            if (!isset($_SESSION['opsi_acak_p4'][$realId])) {
                $options = [
                    ['id' => 1, 'text' => $r['opsi_a']],
                    ['id' => 2, 'text' => $r['opsi_b']],
                    ['id' => 3, 'text' => $r['opsi_c']],
                    ['id' => 4, 'text' => $r['opsi_d']],
                    ['id' => 5, 'text' => $r['opsi_e']]
                ];
                shuffle($options); 
                $_SESSION['opsi_acak_p4'][$realId] = $options;
            }

            echo json_encode([
                'realId' => $realId,
                'kategori' => $r['kategori'],
                'q' => $r['soal'],
                'opt' => $_SESSION['opsi_acak_p4'][$realId]
            ]);
        }
        exit;
    }

    // Simpan Jawaban
    if ($_GET['action'] == 'simpan' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data && isset($data['answers'])) {
            $stmt = $conn->prepare("INSERT INTO hasil_kepribadian_paket4 (id_user, id_soal, jawaban_user, bobot_nilai) 
                                    VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE jawaban_user=VALUES(jawaban_user), bobot_nilai=VALUES(bobot_nilai)");
            foreach ($data['answers'] as $soalId => $ans) {
                if (empty($ans)) continue;
                $val = intval($ans[0]);
                $bobotMap = [1 => 5, 2 => 4, 3 => 3, 4 => 2, 5 => 1];
                $bobot = $bobotMap[$val] ?? 0;
                $stmt->bind_param("iiii", $userId, $soalId, $val, $bobot);
                $stmt->execute();
            }
            echo json_encode(['status' => 'success']);
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MPA CAT - Kepribadian Paket 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f5f3ff; color: #1e293b; }
        .opt-card { transition: all 0.2s; border: 2px solid #f1f5f9; cursor: pointer; padding: 14px 20px; border-radius: 16px; background: white; max-width: 600px; display: flex; align-items: center; }
        .opt-card:hover { border-color: #7c3aed; background: #f5f3ff; transform: translateY(-2px); }
        .opt-card.selected { background: #0f172a; color: white; border-color: #0f172a; }
        .n-btn { width: 38px; height: 38px; font-size: 13px; font-weight: 700; border-radius: 10px; border: 1px solid #e2e8f0; background: white; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .n-btn.done { background: #7c3aed !important; color: white !important; border: none; }
        .n-btn.active { ring: 2px solid #7c3aed; color: #7c3aed; border-color: #7c3aed; }
        .custom-scroll::-webkit-scrollbar { width: 5px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #ddd6fe; border-radius: 10px; }
    </style>
</head>
<body class="text-sm">

<?php if ($view == 'ujian'): ?>
    <nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 px-8 py-4 border-b flex justify-between items-center h-16">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-violet-600 rounded-xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-violet-200">4</div>
            <span class="text-xl font-extrabold tracking-tight text-violet-600 uppercase">MPA PAKET 4</span>
        </div>
        <div id="timer" class="text-2xl font-black font-mono text-slate-800 bg-slate-100 px-6 py-2 rounded-2xl border border-slate-200">60:00</div>
        <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block leading-tight">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Peserta</p>
                <p class="text-sm font-extrabold text-slate-700"><?= htmlspecialchars($username) ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-white font-bold shadow-lg"><?= substr($username,0,1) ?></div>
        </div>
    </nav>

    <div class="max-w-[1440px] mx-auto grid grid-cols-12 gap-6 p-6">
        <div class="col-span-12 lg:col-span-8 flex flex-col gap-6">
            <div class="bg-white rounded-[2rem] p-10 shadow-xl border border-white">
                <div class="flex justify-between items-center mb-8">
                    <span class="bg-violet-100 text-violet-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest" id="kat-display">KEPRIBADIAN P4</span>
                    <span id="q-status" class="text-sm font-bold text-slate-400 uppercase tracking-widest">Soal 1</span>
                </div>
                <h2 id="q-text" class="text-2xl font-extrabold text-slate-800 leading-tight mb-10 min-h-[80px]">Memuat...</h2>
                <div id="options" class="flex flex-col gap-3"></div>
            </div>
            <div class="flex gap-4">
                <button onclick="move(-1)" class="w-32 py-4 bg-white border border-slate-200 rounded-2xl font-bold text-slate-600 hover:bg-slate-50 transition-all">Kembali</button>
                <button onclick="move(1)" class="w-48 py-4 bg-violet-600 text-white rounded-2xl font-black shadow-lg hover:bg-violet-700 transition-all">LANJUTKAN</button>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-4">
            <div class="bg-white rounded-[2rem] p-6 shadow-xl border border-white">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Navigasi</h3>
                    <span class="text-xs font-bold text-violet-500 bg-violet-50 px-3 py-1 rounded-lg" id="answered-count">0</span>
                </div>
                <div class="grid grid-cols-5 gap-2 h-[450px] overflow-y-auto pr-2 custom-scroll">
                    <?php 
                    $totalSoalCount = count($_SESSION['soal_order_p4']);
                    for($i=1; $i<=$totalSoalCount; $i++): 
                    ?>
                        <button id="nav-<?= $i ?>" onclick="loadSoal(<?= $i-1 ?>)" class="n-btn"><?= $i ?></button>
                    <?php endfor; ?>
                </div>
                <button onclick="finish()" class="w-full mt-6 py-4 bg-slate-900 text-white rounded-2xl font-black text-xs tracking-[0.2em] hover:bg-black transition-all">AKHIRI PAKET 4</button>
            </div>
        </div>
    </div>

    <script>
        let currentIdx = 0; let answers = {}; let timeLeft = 3600;
        const totalCount = <?= count($_SESSION['soal_order_p4']) ?>;

        function loadSoal(index) {
            currentIdx = index;
            document.querySelectorAll('.n-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(`nav-${index+1}`).classList.add('active');
            fetch(`?action=get_soal&index=${index}`).then(r => r.json()).then(d => {
                document.getElementById('kat-display').innerText = d.kategori || 'Kepribadian P4';
                document.getElementById('q-status').innerText = `Soal ${index+1} / ${totalCount}`;
                document.getElementById('q-text').innerText = d.q;
                let h = ''; const L = ['A','B','C','D','E'];
                d.opt.forEach((o, i) => {
                    let isSelected = (answers[d.realId] && answers[d.realId][0] == o.id) ? 'selected' : '';
                    h += `<div class="opt-card ${isSelected}" onclick="hit(${d.realId}, ${o.id})">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-violet-600 bg-violet-50 mr-4 text-sm">${L[i]}</span> 
                            <span class="font-bold text-sm">${o.text}</span>
                          </div>`;
                });
                document.getElementById('options').innerHTML = h;
            });
        }
        function hit(realId, val) { 
            answers[realId] = [val]; 
            document.getElementById(`nav-${currentIdx+1}`).classList.add('done');
            document.getElementById('answered-count').innerText = `${Object.keys(answers).length}/${totalCount}`;
            loadSoal(currentIdx); 
        }
        function move(s) { let t = currentIdx+s; if(t>=0 && t<totalCount) loadSoal(t); }
        function finish() { if(confirm('Selesaikan tes Paket 4?')) fetch('?action=simpan', {method:'POST', body:JSON.stringify({answers:answers})}).then(()=> window.location.href='?view=hasil'); }
        setInterval(() => { timeLeft--; let m=Math.floor(timeLeft/60), s=timeLeft%60; if(document.getElementById('timer')) document.getElementById('timer').innerText = `${m}:${s<10?'0'+s:s}`; if(timeLeft<=0) finish(); }, 1000);
        loadSoal(0);
    </script>

<?php elseif ($view == 'hasil'): ?>
    <?php
    $res = $conn->query("SELECT * FROM hasil_kepribadian_paket4 WHERE id_user = $userId");
    $total = 0; $count = 0; $benar = 0;
    while($r = $res->fetch_assoc()){ 
        $total += $r['bobot_nilai']; 
        $count++; 
        if($r['bobot_nilai'] >= 3) $benar++;
    }
    $skor = $count > 0 ? $total / 6 : 0;
    $isLulus = ($total >= 61);
    ?>
    <div class="max-w-4xl mx-auto pt-16 px-6 pb-20">
        <div class="bg-white rounded-[3rem] shadow-2xl border border-white overflow-hidden">
            <div class="bg-slate-900 p-12 text-center text-white relative">
                <div class="w-20 h-20 bg-violet-600 rounded-3xl mx-auto mb-6 flex items-center justify-center shadow-2xl rotate-6">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h1 class="text-3xl font-black uppercase tracking-widest"><?= htmlspecialchars($username) ?></h1>
                <p class="text-violet-400 font-bold text-sm mt-2 uppercase tracking-widest italic">PAKET 4 - EVALUASI FINAL</p>
            </div>
            
            <div class="p-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div class="md:col-span-2 bg-slate-50 rounded-[2rem] p-8 border border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Skor Akhir Paket 4</p>
                            <h2 class="text-6xl font-black text-slate-900"><?= number_format($skor, 2) ?></h2>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-5 py-2 <?= $isLulus ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?> rounded-xl font-black text-xs uppercase tracking-widest italic">
                                <?= $isLulus ? 'MEMENUHI SYARAT (MS)' : 'TIDAK MEMENUHI SYARAT (TMS)' ?>
                            </span>
                        </div>
                    </div>
                    <div class="bg-orange-50 rounded-[2rem] p-8 border border-orange-100 text-center flex flex-col justify-center">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-1">Total Akumulasi Poin</p>
                        <p class="text-4xl font-black text-orange-600"><?= $total ?></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-12">
                    <div class="bg-blue-50 border border-blue-100 p-6 rounded-3xl">
                        <p class="text-[10px] font-black text-blue-600 uppercase mb-2">Jawaban Benar</p>
                        <p class="text-2xl font-black text-blue-900"><?= $benar ?></p>
                    </div>
                    <div class="bg-violet-50 border border-violet-100 p-6 rounded-3xl text-center md:text-left">
                        <p class="text-[10px] font-black text-violet-600 uppercase mb-2">Total Terjawab</p>
                        <p class="text-2xl font-black text-violet-900"><?= $count ?></p>
                    </div>
                    <div class="col-span-2 md:col-span-1 bg-slate-50 border border-slate-100 p-6 rounded-3xl">
                        <p class="text-[10px] font-black text-slate-400 uppercase mb-2">Status Akhir</p>
                        <p class="text-2xl font-black <?= $isLulus ? 'text-green-600' : 'text-red-600' ?> uppercase"><?= $isLulus ? 'LULUS' : 'GAGAL' ?></p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="?view=review" class="flex-1 bg-slate-900 text-white py-5 rounded-2xl font-black text-center text-xs tracking-[0.2em] hover:bg-black transition-all shadow-xl">REVIEW JAWABAN P4</a>
                    <a href="kategori_polri_integrated.php" class="flex-1 bg-white border-2 border-slate-200 text-slate-600 py-5 rounded-2xl font-black text-center text-xs tracking-[0.2em] hover:bg-slate-50 transition-all">Kembali</a>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($view == 'review'): ?>
    <div class="max-w-4xl mx-auto p-6 pt-10">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-3xl font-black text-slate-800 uppercase tracking-tight">Review <span class="text-violet-500">Koreksi</span></h1>
                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">Peserta: <?= htmlspecialchars($username) ?></p>
            </div>
            <a href="?view=hasil" class="flex items-center gap-2 font-black text-slate-400 border border-slate-200 px-6 py-2.5 rounded-xl hover:bg-slate-100 transition-all uppercase text-[10px] tracking-widest">← Kembali</a>
        </div>
        <?php
        $limit = 5; $p = isset($_GET['p']) ? (int)$_GET['p'] : 1; $offset = ($p - 1) * $limit;
        $userAns = []; $ansRes = $conn->query("SELECT id_soal, jawaban_user FROM hasil_kepribadian_paket4 WHERE id_user = $userId");
        if($ansRes) while($r = $ansRes->fetch_assoc()) $userAns[$r['id_soal']] = $r['jawaban_user'];
        
        $soals = $conn->query("SELECT * FROM soal_kepribadian_paket4 LIMIT $offset, $limit");
        if($soals) while($s = $soals->fetch_assoc()):
            $sid = $s['id']; $uA = $userAns[$sid] ?? 0;
        ?>
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 mb-8">
                <div class="flex items-start gap-5 mb-8">
                    <span class="w-10 h-10 bg-slate-800 text-white rounded-xl flex-shrink-0 flex items-center justify-center font-black"><?= $sid ?></span>
                    <p class="text-xl font-bold text-slate-800 leading-snug"><?= htmlspecialchars($s['soal']) ?></p>
                </div>
                <div class="grid gap-3">
                    <?php 
                    $labels = ['a','b','c','d','e']; 
                    $kategoriPoin = [
                        5 => 'Sangat Sesuai',
                        4 => 'Sesuai',
                        3 => 'Netral',
                        2 => 'Tidak Sesuai',
                        1 => 'Sangat Tidak Sesuai'
                    ];
                    foreach($labels as $idx => $key): 
                        $val = $idx+1; $isU = ($uA == $val); 
                        $bobotSoal = $s['bobot_'.$key];
                        $teksKategori = $kategoriPoin[$bobotSoal] ?? 'Lainnya';
                    ?>
                        <div class="flex items-center justify-between p-5 rounded-2xl border-2 transition-all <?= $isU ? 'border-violet-500 bg-violet-50' : 'border-slate-50 bg-slate-50/40' ?>">
                            <div class="flex items-center gap-4">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-xs <?= $isU ? 'bg-violet-500 text-white' : 'bg-slate-200 text-slate-500' ?>"><?= strtoupper($key) ?></span>
                                <div class="flex flex-col">
                                    <span class="<?= $isU ? 'font-bold text-violet-900' : 'text-slate-600 font-medium' ?> text-sm"><?= htmlspecialchars($s['opsi_'.$key]) ?></span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider <?= $isU ? 'text-violet-600' : 'text-slate-400' ?>">
                                        <?= $teksKategori ?>
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="block text-xs font-black <?= $isU ? 'text-violet-700' : 'text-slate-400' ?>">
                                    <?= $bobotSoal ?> PTS
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endwhile; ?>
        <div class="flex justify-center gap-2 mt-10 pb-20">
            <?php 
            $resTotal = $conn->query("SELECT COUNT(*) FROM soal_kepribadian_paket4");
            $totalS = $resTotal ? $resTotal->fetch_row()[0] : 0;
            for($i=1; $i<=ceil($totalS/$limit); $i++): ?>
                <a href="?view=review&p=<?= $i ?>" class="w-10 h-10 rounded-xl flex items-center justify-center font-bold transition-all <?= $i==$p ? 'bg-violet-500 text-white shadow-lg' : 'bg-white text-slate-400 border border-slate-200 hover:border-violet-300' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
<?php endif; ?>

</body>
</html>