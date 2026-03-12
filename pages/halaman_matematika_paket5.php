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
// 2. LOGIKA AJAX (Fetch & Submit)
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'fetch' && isset($_GET['nomor'])) {
        $nomor = (int)$_GET['nomor'];
        $stmt = $conn->prepare("SELECT id, soal, opsi_a, opsi_b, opsi_c, opsi_d FROM soal_matematika_baru_paket5 WHERE id = ?");
        $stmt->bind_param("i", $nomor);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            echo json_encode([
                'question' => $row['soal'],
                'options'  => [$row['opsi_a'], $row['opsi_b'], $row['opsi_c'], $row['opsi_d']]
            ]);
        }
        exit;
    }

    if ($_GET['action'] == 'submit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data && isset($data['answers'])) {
            $now = date("Y-m-d H:i:s");
            
            // Ambil Kunci Jawaban
            $kunciMap = [];
            $resK = $conn->query("SELECT id, jawaban FROM soal_matematika_baru_paket5");
            while($rk = $resK->fetch_assoc()) {
                $kunciMap[$rk['id']] = strtoupper(trim($rk['jawaban']));
            }

            $stmt = $conn->prepare("INSERT INTO hasil_matematika_paket5 (id_user, id_soal, jawaban_benar, jawaban_salah, jawaban_user, waktu_selesai) 
                                    VALUES (?, ?, ?, ?, ?, ?)
                                    ON DUPLICATE KEY UPDATE 
                                    jawaban_benar=VALUES(jawaban_benar), jawaban_salah=VALUES(jawaban_salah), jawaban_user=VALUES(jawaban_user), waktu_selesai=VALUES(waktu_selesai)");

            foreach ($data['answers'] as $index => $jawaban) {
                if ($jawaban === null) continue;
                $questionId = $index + 1;
                $kunci = $kunciMap[$questionId] ?? '';
                $isBenar = (strtoupper(trim($jawaban)) === $kunci) ? 1 : 0;
                $isSalah = $isBenar ? 0 : 1;
                $stmt->bind_param("iiiiss", $userId, $questionId, $isBenar, $isSalah, $jawaban, $now);
                $stmt->execute();
            }

            // Update Aktivitas (Prepared Statement)
            $act = "Selesai Tryout MTK 5";
            $stmtUpd = $conn->prepare("UPDATE users SET last_activity = ?, current_activity = ? WHERE id = ?");
            $stmtUpd->bind_param("ssi", $now, $act, $userId);
            $stmtUpd->execute();

            echo json_encode(['status' => 'success']);
        }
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
    <title>MPA CAT - Matematika Paket 5 Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .glass-panel { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid #e2e8f0; border-radius: 24px; }
        .opt-item.selected { background: #0f172a !important; color: #ffffff !important; border-color: #0f172a !important; transform: translateX(8px); }
        .nav-item.answered { background: #e11d48 !important; color: white !important; border: none !important; }
        .nav-item.active { border-color: #e11d48 !important; ring: 2px; ring-color: #e11d48; }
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
            <div class="w-8 h-8 bg-rose-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">M5</div>
            <span class="text-xl font-extrabold tracking-tight text-slate-800 uppercase">MPA CAT <span class="text-rose-600">Matematika P5</span></span>
        </div>
        <div class="flex items-center gap-4 text-right">
            <div class="hidden sm:block">
                <p class="text-[10px] font-bold text-slate-400 uppercase leading-none italic">Verified Participant</p>
                <p class="text-sm font-bold text-slate-700"><?= htmlspecialchars($username) ?></p>
            </div>
            <div class="h-10 w-10 rounded-full bg-rose-100 border-2 border-white shadow-sm flex items-center justify-center font-bold text-rose-600">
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
                        <span id="q-badge" class="bg-rose-100 text-rose-700 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">Soal 1</span>
                    </div>
                    <h2 id="question-display" class="text-2xl font-bold mb-10 leading-relaxed text-slate-800 italic">Menyiapkan materi Paket 5...</h2>
                    
                    <div id="option-list" class="space-y-4"></div>

                    <div class="mt-8 pt-6 border-t border-dashed border-slate-200">
                        <button onclick="askAI()" id="btn-ai" class="flex items-center justify-center w-full md:w-auto gap-2 px-6 py-3 bg-gradient-to-r from-rose-600 to-pink-600 text-white rounded-xl font-bold text-xs hover:shadow-lg transition-all">
                            <i class="fas fa-robot animate-bounce"></i> MINTA CLUE & CARA KERJA (AI)
                        </button>
                        
                        <div id="ai-panel" class="hidden mt-4 p-5 bg-pink-50 border border-pink-100 rounded-2xl animate-fade-in">
                            <div class="flex items-center gap-2 mb-3 text-pink-700">
                                <i class="fas fa-lightbulb"></i>
                                <span class="text-xs font-black uppercase tracking-wider">AI Assistant Analysis</span>
                            </div>
                            <div id="ai-response" class="text-sm text-slate-700 leading-relaxed italic">
                                Sedang berpikir...
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-4 mt-16">
                        <button onclick="move(-1)" class="flex-1 py-4 bg-white border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition shadow-sm">← Sebelumnya</button>
                        <button onclick="move(1)" class="flex-1 py-4 bg-rose-600 text-white rounded-2xl font-bold hover:bg-rose-700 transition shadow-lg">Lanjutkan →</button>
                    </div>
                </div>
            </div>
            <aside class="space-y-6">
                <div class="bg-slate-900 text-white p-8 rounded-[32px] text-center shadow-xl border border-slate-800">
                    <p class="text-[10px] font-bold text-slate-500 tracking-[0.2em] mb-2 uppercase">Waktu Tersisa</p>
                    <div id="timer" class="text-5xl font-mono font-black italic">60:00</div>
                </div>
                <div class="glass-panel p-8 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-bold text-sm tracking-tight text-slate-500 uppercase italic">Navigasi P5</h4>
                        <span id="status-done" class="text-xs font-black text-rose-600 bg-rose-50 px-3 py-1 rounded-lg">0/40</span>
                    </div>
                    <div class="grid grid-cols-5 gap-3">
                        <?php for($i=1; $i<=40; $i++): ?>
                            <div id="nav-<?= $i ?>" onclick="fetchSoal(<?= $i ?>)" class="nav-item aspect-square flex items-center justify-center border-2 border-slate-100 rounded-xl font-bold text-xs cursor-pointer hover:border-rose-400 transition-all">
                                <?= $i ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <button id="submit-btn" onclick="finish()" class="w-full mt-10 py-4 bg-slate-100 text-slate-400 rounded-2xl font-extrabold cursor-not-allowed transition uppercase tracking-widest text-sm italic">Akhiri Tryout</button>
                </div>
            </aside>
        </div>

    <?php elseif ($view == 'result'): 
        $res = $conn->query("SELECT SUM(jawaban_benar) as benar, MAX(waktu_selesai) as terbaru FROM hasil_matematika_paket5 WHERE id_user = $userId AND waktu_selesai = (SELECT MAX(waktu_selesai) FROM hasil_matematika_paket5 WHERE id_user = $userId)");
        $rowResult = $res->fetch_assoc();
        
        $totalBenar = $rowResult['benar'] ?? 0;
        $totalSoal = 40;
        $totalSalah = $totalSoal - $totalBenar;
        
        // Skor: (Benar * 2.5) * 0.20
        $skorAkumulasi = ($totalBenar * 2.5) * 0.20; 
        $akurasi = ($totalBenar / $totalSoal) * 100;
        $lulus = $totalBenar >= 24; // Contoh ambang batas 60%
    ?>
        <div class="max-w-6xl mx-auto py-10 animate-fade-in" id="hasil-container">
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight italic underline decoration-rose-600 decoration-4 underline-offset-8">Performance Analytics</h1>
                    <p class="text-slate-500 font-medium mt-4">Matematika Paket 5 • Selesai pada <?= date('d M Y, H:i', strtotime($rowResult['terbaru'] ?? 'now')) ?></p>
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
                            <?= $lulus ? 'Passed / Lulus' : 'Failed / Tidak Lulus' ?>
                        </div>
                    </div>
                    
                    <div class="glass-panel p-6 bg-slate-900 text-white shadow-xl">
                        <h4 class="text-xs font-bold text-slate-400 mb-4 uppercase tracking-widest">Statistik Akurasi</h4>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400">Target Tercapai</span>
                                <span class="font-bold"><?= number_format($akurasi, 1) ?>%</span>
                            </div>
                            <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-rose-500 h-full transition-all duration-1000" style="width: <?= $akurasi ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="glass-panel p-6 border-l-4 border-emerald-500">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600"><i class="fas fa-check-circle text-xl"></i></div>
                                <div><p class="text-[10px] font-black text-slate-400 uppercase italic">Benar</p><p class="text-2xl font-black text-slate-800 italic"><?= $totalBenar ?></p></div>
                            </div>
                        </div>
                        <div class="glass-panel p-6 border-l-4 border-rose-500">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600"><i class="fas fa-times-circle text-xl"></i></div>
                                <div><p class="text-[10px] font-black text-slate-400 uppercase italic">Salah</p><p class="text-2xl font-black text-slate-800 italic"><?= $totalSalah ?></p></div>
                            </div>
                        </div>
                        <div class="glass-panel p-6 border-l-4 border-rose-500">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600"><i class="fas fa-bullseye text-xl"></i></div>
                                <div><p class="text-[10px] font-black text-slate-400 uppercase italic">Akurasi</p><p class="text-2xl font-black text-slate-800 italic"><?= number_format($akurasi, 1) ?>%</p></div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel p-8 bg-gradient-to-br from-white to-rose-50/30 shadow-sm">
                        <h3 class="font-bold text-lg mb-6 text-slate-800 italic">Evaluasi & Langkah Lanjutan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="?view=detail" class="group p-6 bg-white border border-slate-200 rounded-2xl hover:border-rose-500 transition-all">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="p-3 bg-slate-100 rounded-xl group-hover:bg-rose-600 group-hover:text-white transition-colors"><i class="fas fa-list-check text-xs"></i></div>
                                    <i class="fas fa-chevron-right text-slate-300"></i>
                                </div>
                                <h4 class="font-bold text-slate-800">Review & Pembahasan</h4>
                                <p class="text-xs text-slate-500 mt-1">Evaluasi setiap jawaban Anda untuk Matematika Paket 5.</p>
                            </a>
                            <a href="kategori_polri_integrated.php" class="group p-6 bg-rose-600 rounded-2xl hover:bg-rose-700 transition-all">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="p-3 bg-rose-500 rounded-xl text-white"><i class="fas fa-rotate-right text-xs"></i></div>
                                    <i class="fas fa-arrow-right text-rose-200"></i>
                                </div>
                                <h4 class="font-bold text-white">Kembali</h4>
                                <p class="text-xs text-rose-100 mt-1">Lakukan simulasi ulang untuk meningkatkan skor.</p>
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
                        backgroundColor: ['#e11d48', '#f1f5f9'],
                        borderWidth: 0
                    }]
                },
                options: { cutout: '85%', plugins: { legend: { display: false } } }
            });
        </script>

    <?php elseif ($view == 'detail'): 
        $sqlSoal = "SELECT s.*, h.jawaban_user FROM soal_matematika_baru_paket5 s 
                    LEFT JOIN hasil_matematika_paket5 h ON s.id = h.id_soal AND h.id_user = $userId 
                    WHERE h.waktu_selesai = (SELECT MAX(waktu_selesai) FROM hasil_matematika_paket5 WHERE id_user = $userId)
                    ORDER BY s.id ASC";
        $resultSoal = $conn->query($sqlSoal);
    ?>
        <div class="max-w-4xl mx-auto py-8 animate-fade-in" id="capture-area">
            <div class="flex justify-between items-center mb-10 no-capture px-4">
                <h1 class="text-3xl font-black text-slate-800 italic uppercase">Review Matematika P5</h1>
                <div class="flex gap-3">
                    <a href="?view=result" class="px-6 py-3 bg-white border border-rose-200 rounded-xl font-bold text-sm text-rose-600 shadow-sm">Kembali</a>
                    <button onclick="downloadScreenshot()" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-bold text-sm shadow-lg">Save PNG</button>
                </div>
            </div>
            <div class="space-y-8 px-4">
                <?php while($s = $resultSoal->fetch_assoc()): 
                    $uAns = $s['jawaban_user'] ?? null;
                    $isCorrect = (strtoupper(trim($uAns ?? '')) === strtoupper(trim($s['jawaban'])));
                ?>
                    <div class="glass-panel p-8 shadow-sm border border-slate-200">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-[10px] font-black bg-slate-100 text-slate-500 px-3 py-1.5 rounded-lg uppercase italic">No. <?= $s['id'] ?></span>
                            <span class="text-xs font-black uppercase px-4 py-1.5 rounded-full <?= $isCorrect ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                                <?= $uAns ? ($isCorrect ? 'Benar' : 'Salah') : 'Kosong' ?>
                            </span>
                        </div>
                        <p class="text-lg font-bold text-slate-800 mb-8 italic leading-relaxed"><?= htmlspecialchars($s['soal']) ?></p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php foreach(['A','B','C','D'] as $key): 
                                $isKunci = (strtoupper($key) === strtoupper(trim($s['jawaban'])));
                                $isUser = (strtoupper($key) === strtoupper(trim($uAns ?? '')));
                                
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
                        <?php if(isset($s['pembahasan']) && !empty($s['pembahasan'])): ?>
                        <div class="mt-8 p-6 bg-rose-50/50 border-l-4 border-rose-500 rounded-r-2xl">
                            <p class="text-[10px] font-black text-rose-600 uppercase mb-2 tracking-widest">Pembahasan:</p>
                            <p class="text-sm font-medium text-slate-700 leading-relaxed"><?= nl2br(htmlspecialchars($s['pembahasan'])) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    let currentSoal = 1, userAnswers = new Array(40).fill(null), timeLeft = 3600;

    function fetchSoal(num) {
        currentSoal = num;

        // Reset AI Panel setiap pindah soal
        const aiPanel = document.getElementById('ai-panel');
        if(aiPanel) aiPanel.classList.add('hidden');
        const btnAi = document.getElementById('btn-ai');
        if(btnAi) btnAi.disabled = false;

        document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active', 'ring-2', 'ring-rose-600'));
        const navEl = document.getElementById(`nav-${num}`);
        if(navEl) navEl.classList.add('active', 'ring-2', 'ring-rose-600');

        fetch(`?action=fetch&nomor=${num}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('q-badge').innerText = `Soal ${num} dari 40`;
                document.getElementById('question-display').innerText = data.question;
                const list = document.getElementById('option-list');
                list.innerHTML = '';
                data.options.forEach((opt, idx) => {
                    const char = String.fromCharCode(65 + idx);
                    const isSelected = (userAnswers[num-1] === char);
                    const btn = document.createElement('div');
                    btn.className = `opt-item p-6 border-2 border-slate-100 rounded-3xl cursor-pointer transition-all flex items-center gap-5 font-bold bg-white shadow-sm hover:border-rose-300 ${isSelected ? 'selected' : ''}`;
                    btn.innerHTML = `<div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-rose-600 border border-slate-100 font-black italic">${char}</div><span class="flex-1 text-lg italic tracking-tight">${opt}</span>`;
                    btn.onclick = () => selectAnswer(num, char);
                    list.appendChild(btn);
                });
            });
    }

    // FUNGSI UNTUK REQUEST KE API AI
    function askAI() {
        const questionText = document.getElementById('question-display').innerText;
        const aiPanel = document.getElementById('ai-panel');
        const aiResponse = document.getElementById('ai-response');
        const btnAi = document.getElementById('btn-ai');

        aiPanel.classList.remove('hidden');
        aiResponse.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengurai logika soal...';
        btnAi.disabled = true;

        fetch('api_ai_helper.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            // PERBAIKAN: Tambahkan subject 'matematika' di bawah ini
            body: JSON.stringify({ 
                question: questionText, 
                subject: 'matematika' 
            })
        })
        .then(res => res.json())
        .then(data => {
            aiResponse.innerHTML = data.clue;
            btnAi.disabled = false;
        })
        .catch(err => {
            aiResponse.innerHTML = "Gagal memuat bantuan dari server. Cek koneksi Anda.";
            btnAi.disabled = false;
        });
    }

    function selectAnswer(num, char) {
        userAnswers[num-1] = char;
        if(document.getElementById(`nav-${num}`)) document.getElementById(`nav-${num}`).classList.add('answered');
        const done = userAnswers.filter(a => a !== null).length;
        if(document.getElementById('status-done')) document.getElementById('status-done').innerText = `${done}/40`;
        if(done > 0) {
            const sBtn = document.getElementById('submit-btn');
            if(sBtn) {
                sBtn.className = 'w-full mt-10 py-4 bg-rose-600 text-white rounded-2xl font-black cursor-pointer shadow-xl shadow-rose-200 uppercase tracking-widest text-sm italic';
                sBtn.disabled = false;
            }
        }
        fetchSoal(num);
    }

    function move(step) {
        let target = currentSoal + step;
        if(target >= 1 && target <= 40) fetchSoal(target);
    }

    function finish() {
        if(!confirm("Akhiri Tryout Matematika Paket 5?")) return;
        const btn = document.getElementById('submit-btn');
        btn.disabled = true; btn.innerText = "SEDANG MENGIRIM...";

        fetch('?action=submit', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ answers: userAnswers })
        }).then(() => window.location.href = '?view=result');
    }

    function downloadScreenshot() {
        const actions = document.querySelectorAll('.no-capture');
        actions.forEach(a => a.classList.add('hidden'));
        const container = document.getElementById('hasil-container') || document.getElementById('capture-area');
        html2canvas(container, { scale: 2, backgroundColor: '#f8fafc' }).then(canvas => {
            actions.forEach(a => a.classList.remove('hidden'));
            const link = document.createElement('a');
            link.download = `Review_MTK_P5_Final.png`;
            link.href = canvas.toDataURL();
            link.click();
        });
    }

    if(document.getElementById('timer')) {
        setInterval(() => {
            if(timeLeft <= 0) finish();
            timeLeft--;
            const m = Math.floor(timeLeft/60), s = timeLeft%60;
            document.getElementById('timer').innerText = `${m}:${s.toString().padStart(2,'0')}`;
        }, 1000);
        fetchSoal(1);
    }
</script>
</body>
</html>