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
// 2. LOGIKA AJAX: AMBIL SOAL
if (isset($_GET['action']) && $_GET['action'] == 'fetch') {
    $nomor = isset($_GET['nomor']) ? (int)$_GET['nomor'] : 1;
    $sql = "SELECT soal, opsi_a, opsi_b, opsi_c, opsi_d FROM soal_wawasan_kebangsaan_baru WHERE id = $nomor";
    $res = $conn->query($sql);
    
    if ($res && $row = $res->fetch_assoc()) {
        echo json_encode([
            'question' => $row['soal'],
            'options'  => [$row['opsi_a'], $row['opsi_b'], $row['opsi_c'], $row['opsi_d']]
        ]);
    } else {
        echo json_encode(['question' => 'Soal tidak ditemukan.', 'options' => []]);
    }
    exit;
}

// 3. LOGIKA POST: SIMPAN JAWABAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] == 'submit') {
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);

    if ($data && isset($data['answers'])) {
        $now = date("Y-m-d H:i:s");
        $conn->query("UPDATE users SET last_activity = '$now', current_activity = 'Selesai WK' WHERE id = $userId");

        $stmt = $conn->prepare("INSERT INTO hasil_wawasan_kebangsaan (id_user, id_soal, jawaban_benar, jawaban_salah, jawaban_user, waktu_selesai) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE jawaban_benar=VALUES(jawaban_benar), jawaban_salah=VALUES(jawaban_salah), jawaban_user=VALUES(jawaban_user), waktu_selesai=VALUES(waktu_selesai)");

        foreach ($data['answers'] as $index => $jawaban) {
            if ($jawaban === null) continue;
            $questionId = $index + 1;
            
            $qKunci = $conn->query("SELECT jawaban FROM soal_wawasan_kebangsaan_baru WHERE id = $questionId");
            $kunci = $qKunci->fetch_assoc()['jawaban'] ?? '';

            $isBenar = (strtoupper(trim($jawaban)) === strtoupper(trim($kunci))) ? 1 : 0;
            $isSalah = $isBenar ? 0 : 1;

            $stmt->bind_param("iiisss", $userId, $questionId, $isBenar, $isSalah, $jawaban, $now);
            $stmt->execute();
        }
        echo json_encode(['status' => 'success']);
        exit;
    }
}

$view = $_GET['view'] ?? 'exam';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MPA CAT - Wawasan Kebangsaan Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .glass-panel { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid #e2e8f0; border-radius: 24px; }
        .opt-item.selected { background: #0f172a !important; color: #ffffff !important; border-color: #0f172a !important; transform: translateX(8px); }
        .nav-item.answered { background: #10b981 !important; color: white !important; border: none !important; }
        .nav-item.active { border-color: #10b981 !important; ring: 2px; ring-color: #10b981; }
        .review-correct { background: #f0fdf4; border: 2px solid #22c55e; }
        .review-wrong { background: #fef2f2; border: 2px solid #ef4444; }
        .no-capture { display: none !important; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen pb-12">

<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200 p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">WK</div>
            <span class="text-xl font-extrabold tracking-tight text-slate-800 uppercase">MPA CAT <span class="text-emerald-600">WK Paket 1</span></span>
        </div>
        <div class="flex items-center gap-4 text-right">
            <div class="hidden sm:block">
                <p class="text-[10px] font-bold text-slate-400 uppercase leading-none">ID Peserta: #<?= $userId ?></p>
                <p class="text-sm font-bold text-slate-700"><?= htmlspecialchars($username) ?></p>
            </div>
            <div class="h-10 w-10 rounded-full bg-emerald-100 border-2 border-white shadow-sm flex items-center justify-center font-bold text-emerald-600">
                <?= substr($username, 0, 1) ?>
            </div>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-4 mt-8">

    <?php if ($view == 'exam'): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
            <div class="lg:col-span-2 space-y-6">
                <div class="glass-panel p-8 md:p-12 shadow-sm min-h-[550px]">
                    <div class="flex justify-between items-center mb-8">
                        <span id="q-badge" class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">Soal 1</span>
                    </div>
                    <h2 id="question-display" class="text-2xl font-bold mb-10 leading-relaxed text-slate-800 italic">Memuat materi ujian...</h2>
                    <div id="option-list" class="space-y-4"></div>
                    <div class="flex gap-4 mt-16">
                        <button onclick="move(-1)" class="flex-1 py-4 bg-white border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition shadow-sm">← Sebelumnya</button>
                        <button onclick="move(1)" class="flex-1 py-4 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition shadow-lg">Lanjutkan →</button>
                    </div>
                </div>
            </div>
            <aside class="space-y-6">
                <div class="bg-slate-900 text-white p-8 rounded-[32px] text-center shadow-xl border border-slate-800">
                    <p class="text-[10px] font-bold text-slate-500 tracking-[0.2em] mb-2 uppercase">Waktu Tersisa</p>
                    <div id="timer" class="text-5xl font-mono font-black tracking-tighter italic">60:00</div>
                </div>
                <div class="glass-panel p-8 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-bold text-sm tracking-tight text-slate-500 uppercase italic">Navigasi</h4>
                        <span id="status-done" class="text-xs font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg">0/50</span>
                    </div>
                    <div class="grid grid-cols-5 gap-3">
                        <?php for($i=1; $i<=50; $i++): ?>
                            <div id="nav-<?= $i ?>" onclick="fetchSoal(<?= $i ?>)" class="nav-item aspect-square flex items-center justify-center border-2 border-slate-100 rounded-xl font-bold text-xs cursor-pointer hover:border-emerald-400 transition-all">
                                <?= $i ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <button id="submit-btn" onclick="finish()" class="w-full mt-10 py-4 bg-slate-100 text-slate-400 rounded-2xl font-extrabold cursor-not-allowed transition uppercase tracking-widest text-xs">Akhiri Ujian</button>
                </div>
            </aside>
        </div>

        <?php elseif ($view == 'result'): 
        $res = $conn->query("SELECT SUM(jawaban_benar) as benar, MAX(waktu_selesai) as terbaru FROM hasil_wawasan_kebangsaan WHERE id_user = $userId AND waktu_selesai = (SELECT MAX(waktu_selesai) FROM hasil_wawasan_kebangsaan WHERE id_user = $userId)");
        $rowResult = $res->fetch_assoc();
        $totalBenar = $rowResult['benar'] ?? 0;
        $totalSoal = 50;
        $totalSalah = $totalSoal - $totalBenar;
        $skorAkumulasi = ($totalBenar * 2) * 0.25; // Konsisten: Bobot 0.25
        $akurasi = ($totalBenar / $totalSoal) * 100;
        $lulus = $totalBenar >= 35;
    ?>
        <div class="max-w-6xl mx-auto py-10 animate-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight italic underline decoration-emerald-600 decoration-4 underline-offset-8">Performance Analytics</h1>
                    <p class="text-slate-500 font-medium mt-4">Wawasan Kebangsaan • Selesai pada <?= date('d M Y, H:i', strtotime($resRes['waktu'] ?? 'now')) ?></p>
                </div>
                <button onclick="window.print()" class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-bold text-slate-600 text-sm hover:bg-slate-50 transition shadow-sm">
                    <i class="fas fa-print mr-2"></i> Cetak Laporan
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-4 space-y-6">
                    <div class="glass-panel p-8 text-center flex flex-col items-center justify-center relative shadow-lg border-t-4 <?= $lulus ? 'border-t-emerald-500' : 'border-t-rose-500' ?>">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Skor Akumulasi</p>
                        <div class="relative w-48 h-48 mb-6">
                            <canvas id="scoreChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-5xl font-black text-slate-800 italic"><?= number_format($skorAkumulasi, 1) ?></span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Points</span>
                            </div>
                        </div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full font-bold text-xs uppercase tracking-widest <?= $lulus ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full <?= $lulus ? 'bg-emerald-400' : 'bg-rose-400' ?> opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 <?= $lulus ? 'bg-emerald-500' : 'bg-rose-500' ?>"></span>
                            </span>
                            <?= $lulus ? 'Lulus Ambang Batas' : 'Tidak Lulus' ?>
                        </div>
                    </div>
                    <div class="glass-panel p-6 bg-slate-900 text-white shadow-xl">
                        <h4 class="text-xs font-bold text-slate-400 mb-4 uppercase tracking-widest">Statistik Akurasi</h4>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400">Pencapaian Target</span>
                                <span class="font-bold"><?= number_format($akurasi, 1) ?>%</span>
                            </div>
                            <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full transition-all duration-1000" style="width: <?= $akurasi ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="glass-panel p-6 border-l-4 border-emerald-500 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600"><i class="fas fa-check-circle text-xl"></i></div>
                                <div><p class="text-[10px] font-black text-slate-400 uppercase italic">Benar</p><p class="text-2xl font-black text-slate-800 italic"><?= $totalBenar ?></p></div>
                            </div>
                        </div>
                        <div class="glass-panel p-6 border-l-4 border-rose-500 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600"><i class="fas fa-times-circle text-xl"></i></div>
                                <div><p class="text-[10px] font-black text-slate-400 uppercase italic">Salah</p><p class="text-2xl font-black text-slate-800 italic"><?= $totalSalah ?></p></div>
                            </div>
                        </div>
                        <div class="glass-panel p-6 border-l-4 border-indigo-500 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600"><i class="fas fa-bullseye text-xl"></i></div>
                                <div><p class="text-[10px] font-black text-slate-400 uppercase italic">Akurasi</p><p class="text-2xl font-black text-slate-800 italic"><?= number_format($akurasi, 1) ?>%</p></div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel p-8 bg-gradient-to-br from-white to-emerald-50/30 shadow-sm">
                        <h3 class="font-bold text-lg mb-6 text-slate-800 italic">Evaluasi & Langkah Lanjutan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="?view=detail" class="group p-6 bg-white border border-slate-200 rounded-2xl hover:border-emerald-500 transition-all">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="p-3 bg-slate-100 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors"><i class="fas fa-list-check"></i></div>
                                    <i class="fas fa-chevron-right text-slate-300"></i>
                                </div>
                                <h4 class="font-bold text-slate-800">Review Jawaban</h4>
                                <p class="text-xs text-slate-500 mt-1">Evaluasi setiap jawaban Anda untuk modul WK.</p>
                            </a>
                            <a href="kategori_polri_integrated.php" class="group p-6 bg-emerald-600 rounded-2xl hover:bg-emerald-700 transition-all">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="p-3 bg-emerald-500 rounded-xl text-white"><i class="fas fa-home"></i></div>
                                    <i class="fas fa-arrow-right text-indigo-200"></i>
                                </div>
                                <h4 class="font-bold text-white">Kembali Beranda</h4>
                                <p class="text-xs text-indigo-100 mt-1">Lanjutkan simulasi untuk kategori lainnya.</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            const ctx = document.getElementById('scoreChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [<?= $totalBenar ?>, <?= $totalSalah ?>],
                        backgroundColor: ['#10b981', '#f1f5f9'],
                        borderWidth: 0
                    }]
                },
                options: { cutout: '85%', plugins: { legend: { display: false } } }
            });
        </script>

    <?php elseif ($view == 'detail'): 
        $sqlSoal = "SELECT id, soal, opsi_a, opsi_b, opsi_c, opsi_d, jawaban FROM soal_wawasan_kebangsaan_baru ORDER BY id ASC";
        $resultSoal = $conn->query($sqlSoal);
        $userJawaban = [];
        $resJwb = $conn->query("SELECT id_soal, jawaban_user FROM hasil_wawasan_kebangsaan WHERE id_user = $userId AND waktu_selesai = (SELECT MAX(waktu_selesai) FROM hasil_wawasan_kebangsaan WHERE id_user = $userId)");
        while($rowJwb = $resJwb->fetch_assoc()) { $userJawaban[$rowJwb['id_soal']] = $rowJwb['jawaban_user']; }
    ?>
        <div class="max-w-4xl mx-auto py-8 animate-fade-in" id="capture-area">
            <div class="flex justify-between items-center mb-10 no-capture">
                <h1 class="text-3xl font-black text-slate-800 italic">Review Jawaban WK</h1>
                <div class="flex gap-3">
                    <a href="?view=result" class="px-6 py-3 bg-white border border-slate-200 rounded-xl font-bold text-sm text-emerald-600">Kembali</a>
                    <button onclick="downloadScreenshot()" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-bold text-sm shadow-lg"><i class="fas fa-download mr-2"></i> Save PNG</button>
                </div>
            </div>

            <div class="space-y-8">
                <?php while($s = $resultSoal->fetch_assoc()): 
                    $uAns = $userJawaban[$s['id']] ?? null;
                    $isCorrect = (strtoupper($uAns) === strtoupper($s['jawaban']));
                ?>
                    <div class="glass-panel p-8 shadow-sm border border-slate-200">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-[10px] font-black bg-slate-100 text-slate-500 px-3 py-1.5 rounded-lg uppercase italic">No. <?= $s['id'] ?></span>
                            <span class="text-xs font-black uppercase px-4 py-1.5 rounded-full <?= $isCorrect ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                                <?= $uAns ? ($isCorrect ? 'Benar' : 'Salah') : 'Kosong' ?>
                            </span>
                        </div>
                        <p class="text-lg font-bold text-slate-800 mb-8 leading-relaxed"><?= htmlspecialchars($s['soal']) ?></p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php foreach(['A','B','C','D'] as $key): 
                                $isKunci = (strtoupper($key) === strtoupper($s['jawaban']));
                                $isUser = (strtoupper($key) === strtoupper($uAns));
                                $class = 'p-5 rounded-2xl border-2 flex items-center gap-4 transition-all ';
                                if ($isKunci) $class .= 'review-correct';
                                elseif ($isUser && !$isCorrect) $class .= 'review-wrong';
                                else $class .= 'bg-white border-slate-100 opacity-60';
                            ?>
                                <div class="<?= $class ?>">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm <?= $isKunci ? 'bg-emerald-500 text-white' : ($isUser ? 'bg-rose-500 text-white' : 'bg-slate-100 text-slate-500') ?>"><?= $key ?></div>
                                    <div class="flex-1 text-sm font-bold italic"><?= htmlspecialchars($s['opsi_'.strtolower($key)]) ?></div>
                                    <?php if($isKunci): ?><i class="fas fa-check-circle text-emerald-500"></i><?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    let currentSoal = 1;
    let userAnswers = new Array(50).fill(null);
    let timeLeft = 3600;

    function fetchSoal(num) {
        currentSoal = num;
        document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active', 'ring-2', 'ring-emerald-600'));
        const navEl = document.getElementById(`nav-${num}`);
        if(navEl) navEl.classList.add('active', 'ring-2', 'ring-emerald-600');

        fetch(`halaman_wawasan_kebangsaan.php?action=fetch&nomor=${num}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('q-badge').innerText = `Soal ${num} dari 50`;
                document.getElementById('question-display').innerText = data.question;
                const list = document.getElementById('option-list');
                list.innerHTML = '';
                data.options.forEach((opt, idx) => {
                    const char = String.fromCharCode(65 + idx);
                    const isSelected = (userAnswers[num-1] === char);
                    const btn = document.createElement('div');
                    btn.className = `opt-item p-6 border-2 border-slate-100 rounded-3xl cursor-pointer transition-all flex items-center gap-5 font-bold bg-white shadow-sm hover:border-emerald-300 ${isSelected ? 'selected' : ''}`;
                    btn.innerHTML = `<div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-emerald-600 border border-slate-100 font-black italic">${char}</div><span class="flex-1 text-lg italic tracking-tight">${opt}</span>`;
                    btn.onclick = () => {
                        userAnswers[num-1] = char;
                        const navItem = document.getElementById(`nav-${num}`);
                        if(navItem) navItem.classList.add('answered');
                        document.getElementById('status-done').innerText = `${userAnswers.filter(a => a !== null).length}/50`;
                        const sb = document.getElementById('submit-btn');
                        if(userAnswers.filter(a => a !== null).length > 0) {
                            sb.className = 'w-full mt-10 py-4 bg-emerald-600 text-white rounded-2xl font-black cursor-pointer shadow-xl shadow-emerald-200 uppercase tracking-widest text-xs italic';
                            sb.disabled = false;
                        }
                        fetchSoal(num);
                    };
                    list.appendChild(btn);
                });
            });
    }

    function move(step) {
        let target = currentSoal + step;
        if(target >= 1 && target <= 50) fetchSoal(target);
    }

    function finish() {
        if(!confirm("Anda yakin ingin mengakhiri Wawasan Kebangsaan?")) return;
        fetch('halaman_wawasan_kebangsaan.php?action=submit', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ answers: userAnswers })
        }).then(() => window.location.href = 'halaman_wawasan_kebangsaan.php?view=result');
    }

    function downloadScreenshot() {
        const actions = document.querySelectorAll('.no-capture');
        actions.forEach(a => a.style.display = 'none');
        html2canvas(document.getElementById('capture-area'), { scale: 2, backgroundColor: '#f8fafc' }).then(canvas => {
            actions.forEach(a => a.style.display = 'flex');
            const link = document.createElement('a');
            link.download = 'Review_WK_MPA_Premium.png';
            link.href = canvas.toDataURL();
            link.click();
        });
    }

    if(document.getElementById('timer')) {
        const tInt = setInterval(() => {
            if(timeLeft <= 0) { clearInterval(tInt); finish(); }
            timeLeft--;
            const m = Math.floor(timeLeft/60), s = timeLeft%60;
            document.getElementById('timer').innerText = `${m}:${s.toString().padStart(2,'0')}`;
        }, 1000);
        fetchSoal(1);
    }
</script>
</body>
</html>