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
$view = $_GET['view'] ?? 'ujian';

// ================= ACTION: SIMPAN JAWABAN (POST) =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] == 'submit') {
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);
    
    if ($data && isset($data['answers'])) {
        $stmt = $conn->prepare("INSERT INTO hasil_kecerdasan (id_user, id_soal, jawaban_benar, jawaban_salah, jawaban_user, waktu_selesai) 
                                VALUES (?, ?, ?, ?, ?, NOW())
                                ON DUPLICATE KEY UPDATE 
                                jawaban_benar = VALUES(jawaban_benar), 
                                jawaban_salah = VALUES(jawaban_salah), 
                                jawaban_user = VALUES(jawaban_user), 
                                waktu_selesai = NOW()");

        foreach ($data['answers'] as $index => $jawabanUser) {
            if (empty($jawabanUser)) continue;
            $questionId = $index + 1;
            $jawabanUserStr = is_array($jawabanUser) ? implode(',', $jawabanUser) : $jawabanUser;

            $q = $conn->prepare("SELECT jawaban FROM soal_kecerdasan WHERE id = ?");
            $q->bind_param("i", $questionId);
            $q->execute();
            $resKunci = $q->get_result()->fetch_assoc();
            
            $isCorrect = 0;
            if ($resKunci) {
                $kunci = array_map('trim', explode(',', $resKunci['jawaban']));
                $userAnswers = array_map('strtoupper', array_map('trim', (array)$jawabanUser));
                foreach ($userAnswers as $j) { if (in_array($j, $kunci)) { $isCorrect = 1; break; } }
            }
            $jBenar = $isCorrect ? 1 : 0;
            $jSalah = $isCorrect ? 0 : 1;
            $stmt->bind_param("iiiis", $userId, $questionId, $jBenar, $jSalah, $jawabanUserStr);
            $stmt->execute();
        }
        echo json_encode(['status' => 'success']);
        exit;
    }
}

// ================= ACTION: AMBIL SOAL (AJAX) =================
if (isset($_GET['action']) && $_GET['action'] == 'get_soal') {
    $nomor = (int)$_GET['nomor'];
    $sql = "SELECT id, kategori, soal, opsi_a, opsi_b, opsi_c, opsi_d, opsi_e FROM soal_kecerdasan WHERE id = $nomor";
    $result = $conn->query($sql);
    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            'kategori' => $row['kategori'],
            'question' => $row['soal'],
            'options' => [$row['opsi_a'], $row['opsi_b'], $row['opsi_c'], $row['opsi_d'], $row['opsi_e']]
        ]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem CAT Premium | Manakarra Police Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; }
        .navy-bg { background-color: #1a2035; }
        .orange-theme { color: #ff7b29; }
        .orange-bg { background-color: #ff7b29; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .option-card.selected { border-color: #ff7b29; background: #fff8f4; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide { animation: slideUp 0.4s ease-out; }
    </style>
</head>
<body>

<?php if ($view == 'ujian'): ?>
    <nav class="navy-bg text-white p-4 sticky top-0 z-50 shadow-xl">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 orange-bg rounded-xl flex items-center justify-center shadow-lg"><i class="fas fa-shield-halved text-white"></i></div>
                <div>
                    <h1 class="font-extrabold tracking-tighter text-lg leading-none">Manakarra Police Academy</h1>
                    <p class="text-[10px] text-orange-300 uppercase tracking-widest font-bold">Police Academy System</p>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div id="timer" class="bg-white/10 px-6 py-2 rounded-xl font-mono font-bold text-2xl border border-white/20">60:00</div>
                <div class="hidden md:flex items-center gap-3 border-l border-white/20 pl-6">
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400 font-black uppercase mb-1">Peserta</p>
                        <p class="text-sm font-bold text-white"><?= htmlspecialchars($username); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-full orange-bg flex items-center justify-center font-bold"><?= strtoupper(substr($username, 0, 1)); ?></div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-4 md:p-8 grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="lg:col-span-3">
            <div class="glass rounded-[40px] p-8 shadow-sm border border-slate-200 min-h-[600px] flex flex-col">
                <div class="mb-8">
                    <span id="kategori-label" class="bg-orange-100 text-[#ff7b29] px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest">Psikologi Kecerdasan</span>
                    <h2 id="soal-title" class="text-3xl font-extrabold text-slate-800 mt-2">Pertanyaan #1</h2>
                </div>
                <div id="soal-text" class="text-xl text-slate-700 mb-10 leading-relaxed font-medium animate-slide">Memuat soal...</div>
                <div id="options-container" class="grid grid-cols-1 gap-4 flex-1"></div>
                <div class="flex justify-between items-center mt-12 pt-8 border-t border-slate-100">
                    <button onclick="navSoal(-1)" id="btn-prev" class="px-6 py-3 font-bold text-slate-400 hover:text-[#ff7b29] transition-all disabled:opacity-20">← Sebelumnya</button>
                    <button onclick="navSoal(1)" id="btn-next" class="px-10 py-4 navy-bg text-white rounded-2xl font-black shadow-lg hover:scale-105 transition-all">SELANJUTNYA →</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="glass rounded-[40px] p-6 sticky top-28 border border-slate-200 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Navigasi Soal</h3>
                <div class="grid grid-cols-5 gap-2 max-h-[400px] overflow-y-auto pr-2">
                    <?php for($i=1; $i<=100; $i++): ?>
                        <button id="nav-<?= $i ?>" onclick="loadSoal(<?= $i ?>)" class="h-10 w-full rounded-xl border border-slate-200 text-xs font-bold transition-all hover:bg-orange-50"><?= $i ?></button>
                    <?php endfor; ?>
                </div>
                <button onclick="finishTest()" class="w-full mt-8 py-4 orange-bg text-white rounded-2xl font-black shadow-lg shadow-orange-100 hover:bg-[#e66a1f] transition-all uppercase tracking-tight">Selesai Ujian</button>
            </div>
        </div>
    </div>

    <script>
        let currentIdx = 1;
        let answers = new Array(100).fill().map(() => []);
        let timeLeft = 3600;

        function startTimer() {
            setInterval(() => {
                let m = Math.floor(timeLeft / 60).toString().padStart(2, '0');
                let s = (timeLeft % 60).toString().padStart(2, '0');
                document.getElementById('timer').innerText = `${m}:${s}`;
                if (timeLeft <= 0) finishTest();
                timeLeft--;
            }, 1000);
        }

        async function loadSoal(num) {
            currentIdx = num;
            document.querySelectorAll('[id^="nav-"]').forEach(el => el.classList.remove('ring-2', 'ring-[#ff7b29]'));
            document.getElementById(`nav-${num}`).classList.add('ring-2', 'ring-[#ff7b29]');

            const res = await fetch(`?action=get_soal&nomor=${num}`);
            const data = await res.json();

            document.getElementById('soal-title').innerText = `Pertanyaan #${num}`;
            document.getElementById('soal-text').innerText = data.question;
            const container = document.getElementById('options-container');
            container.innerHTML = '';

            data.options.forEach((opt, i) => {
                if(!opt) return;
                const char = String.fromCharCode(65 + i);
                const isSel = answers[num-1].includes(char);
                const div = document.createElement('div');
                div.className = `option-card glass border-2 p-5 rounded-2xl cursor-pointer flex items-center gap-4 transition-all ${isSel ? 'selected' : 'border-slate-100'}`;
                div.innerHTML = `<span class="w-10 h-10 rounded-xl ${isSel ? 'orange-bg text-white' : 'bg-slate-100 text-slate-500'} flex items-center justify-center font-black">${char}</span> <span class="font-semibold text-slate-700">${opt}</span>`;
                div.onclick = () => {
                    let userAns = answers[num-1];
                    if (userAns.includes(char)) userAns.splice(userAns.indexOf(char), 1);
                    else { if (userAns.length >= 2) return; userAns.push(char); }
                    const nav = document.getElementById(`nav-${num}`);
                    userAns.length > 0 ? nav.classList.add('orange-bg', 'text-white', 'border-none') : nav.classList.remove('orange-bg', 'text-white', 'border-none');
                    loadSoal(num);
                };
                container.appendChild(div);
            });
            document.getElementById('btn-prev').disabled = (num === 1);
        }

        function navSoal(dir) { let next = currentIdx + dir; if (next >= 1 && next <= 100) loadSoal(next); }
        function finishTest() { if(confirm("Yakin ingin mengirim jawaban?")) fetch('?action=submit', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ answers: answers }) }).then(() => window.location.href = '?view=hasil'); }
        window.onload = () => { startTimer(); loadSoal(1); };
    </script>

<?php elseif ($view == 'hasil'): 
    // ================= VIEW: HASIL SESUAI GAMBAR REFERENSI =================
    $stmt = $conn->prepare("SELECT MAX(waktu_selesai) as terbaru FROM hasil_kecerdasan WHERE id_user = ?");
    $stmt->bind_param("i", $userId); $stmt->execute();
    $lastTime = $stmt->get_result()->fetch_assoc()['terbaru'];

    $stmt = $conn->prepare("SELECT SUM(jawaban_benar) as benar, COUNT(*) as total FROM hasil_kecerdasan WHERE id_user = ? AND waktu_selesai = ?");
    $stmt->bind_param("is", $userId, $lastTime); $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    
    $benar = $res['benar'] ?? 0;
    $totalTerjawab = $res['total'] ?? 0;
    $totalSoalTersedia = 100; 
    $skor  = ($benar / $totalSoalTersedia) * 100; 
    $pass  = $skor >= 60;
    ?>
    <div class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
        <div class="bg-white rounded-[50px] shadow-2xl w-full max-w-3xl overflow-hidden animate-slide">
            
            <div class="navy-bg p-12 text-center relative">
                <div class="w-16 h-16 orange-bg rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg rotate-12">
                    <i class="fas fa-check text-white text-3xl -rotate-12"></i>
                </div>
                <h1 class="text-white text-4xl font-black tracking-tight uppercase mb-1"><?= htmlspecialchars($username); ?></h1>
                <p class="text-[#ff7b29] text-xs font-bold italic tracking-widest uppercase">Paket 1 - ID: #<?= $userId; ?></p>
            </div>

            <div class="p-10 bg-white">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="md:col-span-2 bg-[#f8faff] border border-slate-100 p-8 rounded-[30px] flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black text-indigo-300 uppercase mb-1">Skor Akhir Paket 1</p>
                            <h2 class="text-6xl font-black text-[#1a2035]"><?= number_format($skor, 2); ?></h2>
                        </div>
                        <div class="<?= $pass ? 'bg-emerald-50' : 'bg-rose-50' ?> px-4 py-2 rounded-xl">
                            <p class="text-[10px] font-black <?= $pass ? 'text-emerald-500' : 'text-rose-500' ?> uppercase">
                                <?= $pass ? 'Memenuhi Syarat (MS)' : 'Tidak Memenuhi Syarat (TMS)' ?>
                            </p>
                        </div>
                    </div>
                    <div class="bg-[#fff8f4] border border-orange-50 p-6 rounded-[30px] flex flex-col items-center justify-center text-center">
                        <p class="text-[10px] font-black text-orange-300 uppercase mb-2">Total Poin</p>
                        <h2 class="text-5xl font-black text-[#ff7b29]"><?= $benar * 5; ?></h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
                    <div class="bg-[#f0f4ff] p-6 rounded-[30px]">
                        <p class="text-[10px] font-black text-blue-400 uppercase mb-2">Jawaban Benar</p>
                        <h3 class="text-3xl font-black text-blue-700"><?= $benar; ?></h3>
                    </div>
                    <div class="bg-[#fff5f0] p-6 rounded-[30px]">
                        <p class="text-[10px] font-black text-orange-400 uppercase mb-2">Total Terjawab</p>
                        <h3 class="text-3xl font-black text-orange-700"><?= $totalTerjawab; ?> <span class="text-sm text-orange-300 font-bold">/ <?= $totalSoalTersedia; ?></span></h3>
                    </div>
                    <div class="bg-[#f8f9fa] p-6 rounded-[30px]">
                        <p class="text-[10px] font-black text-slate-400 uppercase mb-2">Status Akhir</p>
                        <h3 class="text-3xl font-black <?= $pass ? 'text-emerald-600' : 'text-rose-600' ?> uppercase"><?= $pass ? 'LULUS' : 'GAGAL' ?></h3>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-4">
                    <a href="?view=review" class="flex-1 navy-bg text-white py-5 rounded-2xl font-black text-center text-xs uppercase tracking-widest shadow-xl hover:bg-[#2a3454] transition-all">
                        Review Jawaban P1
                    </a>
                    <a href="kategori_polri_integrated.php" class="flex-1 bg-white border border-slate-200 text-slate-400 py-5 rounded-2xl font-bold text-center text-xs uppercase tracking-widest hover:bg-slate-50 transition-all">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php elseif ($view == 'review'): 
    // ================= VIEW: REVIEW DETAIL JAWABAN =================
    // Pastikan kolom 'pembahasan' ada di tabel soal_kecerdasan
    $sql = "SELECT id, soal, jawaban, pembahasan FROM soal_kecerdasan ORDER BY id ASC";
    $allSoal = $conn->query($sql);
    $userAnswers = [];
    
    // Ambil jawaban terakhir user
    $resJ = $conn->query("SELECT id_soal, jawaban_user FROM hasil_kecerdasan WHERE id_user = $userId AND waktu_selesai = (SELECT MAX(waktu_selesai) FROM hasil_kecerdasan WHERE id_user = $userId)");
    while($rj = $resJ->fetch_assoc()) $userAnswers[$rj['id_soal']] = $rj['jawaban_user'];
    ?>
    <nav class="navy-bg text-white p-4 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <h2 class="font-extrabold text-lg uppercase tracking-tight">Analisis Jawaban</h2>
            <a href="?view=hasil" class="text-xs font-bold bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20 transition-all">KEMBALI</a>
        </div>
    </nav>
    <div class="max-w-4xl mx-auto p-6 space-y-6 mb-20">
        <?php while($s = $allSoal->fetch_assoc()): 
            $uA = $userAnswers[$s['id']] ?? 'Tidak dijawab';
            $isCorrect = (strtoupper(trim($uA)) == strtoupper(trim($s['jawaban'])));
        ?>
        <div class="bg-white p-8 rounded-[35px] border <?= $isCorrect ? 'border-emerald-100' : 'border-rose-100' ?> shadow-sm animate-slide">
            <div class="flex justify-between mb-4">
                <span class="text-xs font-black text-slate-300 uppercase italic">#<?= $s['id'] ?></span>
                <span class="text-[10px] font-black uppercase px-3 py-1 rounded-lg <?= $isCorrect ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' ?>">
                    <?= $isCorrect ? 'Tepat' : 'Salah' ?>
                </span>
            </div>
            <p class="font-bold text-slate-800 text-lg mb-6 leading-relaxed"><?= $s['soal'] ?></p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs">
                    <p class="text-slate-400 font-black uppercase mb-1">Kunci Jawaban</p>
                    <p class="text-blue-600 font-black text-lg"><?= $s['jawaban'] ?></p>
                </div>
                <div class="p-4 rounded-2xl border <?= $isCorrect ? 'bg-emerald-50 border-emerald-100' : 'bg-rose-50 border-rose-100' ?> text-xs">
                    <p class="text-slate-400 font-black uppercase mb-1">Jawaban Anda</p>
                    <p class="<?= $isCorrect ? 'text-emerald-600' : 'text-rose-600' ?> font-black text-lg"><?= $uA ?></p>
                </div>
            </div>

            <div class="mt-4">
                <button onclick="togglePembahasan(<?= $s['id'] ?>)" class="text-[10px] font-black uppercase text-orange-500 hover:text-orange-700 transition-colors flex items-center gap-2">
                    <i class="fas fa-lightbulb"></i> Lihat Pembahasan
                </button>
                <div id="pembahasan-<?= $s['id'] ?>" class="hidden mt-4 p-5 bg-orange-50 border border-orange-100 rounded-2xl text-sm text-slate-700 leading-relaxed italic">
                    <strong class="block text-orange-600 mb-1 not-italic">Penjelasan:</strong>
                    <?= !empty($s['pembahasan']) ? $s['pembahasan'] : 'Tidak ada pembahasan untuk soal ini.' ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <script>
        function togglePembahasan(id) {
            const el = document.getElementById('pembahasan-' + id);
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                el.classList.add('animate-slide');
            } else {
                el.classList.add('hidden');
            }
        }
    </script>
<?php endif; ?>

</body>
</html>
<?php $conn->close(); ?>