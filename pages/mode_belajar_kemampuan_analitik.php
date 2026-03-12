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

// 2. Inisialisasi Session Skor khusus kategori Analitik
if (!isset($_SESSION['score_analitik'])) {
    $_SESSION['score_analitik'] = [
        'benar' => 0, 
        'salah' => 0, 
        'dijawab' => [] 
    ];
}

// 3. Simpan Skor ke Session (Dijalankan saat pindah soal)
if (isset($_GET['last_idx']) && isset($_GET['status'])) {
    $last_idx = (int)$_GET['last_idx'];
    $status = $_GET['status'];

    if (!isset($_SESSION['score_analitik']['dijawab'][$last_idx])) {
        if ($status == 'correct') {
            $_SESSION['score_analitik']['benar']++;
        } else if ($status == 'wrong') {
            $_SESSION['score_analitik']['salah']++;
        }
        $_SESSION['score_analitik']['dijawab'][$last_idx] = $status;
    }
}

// 4. Ambil Data Soal (Tanpa Limit agar navigasi lengkap)
$sql = "SELECT * FROM kemampuan_analitik ORDER BY id ASC";
$result = $conn->query($sql);
$total_questions = $result->num_rows;

$current_index = isset($_GET['index']) ? (int)$_GET['index'] : 0;

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}
$soal = (isset($questions[$current_index])) ? $questions[$current_index] : null;

// Reset Progres
if (isset($_GET['reset'])) {
    unset($_SESSION['score_analitik']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kemampuan Analitik - CAT Simulation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .option-card { border: 2px solid #e2e8f0; transition: all 0.2s; cursor: pointer; }
        .option-card:hover:not(.is-locked) { border-color: #3b82f6; background-color: #eff6ff; transform: translateX(5px); }
        .option-card.is-selected { border-color: #2563eb; background-color: #ebf2ff; }
        .option-card.is-correct { border-color: #10b981 !important; background-color: #ecfdf5 !important; }
        .option-card.is-wrong { border-color: #ef4444 !important; background-color: #fef2f2 !important; }
        .is-locked { cursor: default !important; pointer-events: none !important; opacity: 0.9; }
        
        .explanation-box { display: none; animation: slideUp 0.4s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-[1440px] mx-auto px-6 py-4 flex justify-between items-center">
            <a href="pilih_mode_belajar.php" class="text-slate-500 hover:text-blue-600 font-bold text-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> KEMBALI
            </a>
            <div class="flex items-center gap-4">
                <div class="flex gap-3">
                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">
                        BENAR: <?php echo $_SESSION['score_analitik']['benar']; ?>
                    </span>
                    <span class="text-xs font-bold text-red-500 bg-red-50 px-3 py-1 rounded-lg border border-red-100">
                        SALAH: <?php echo $_SESSION['score_analitik']['salah']; ?>
                    </span>
                </div>
                <a href="?reset=1" class="text-[10px] font-black text-slate-400 hover:text-red-500 tracking-widest ml-4">RESET</a>
            </div>
        </div>
    </nav>

    <main class="max-w-[1440px] mx-auto px-6 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="flex-grow">
                <?php if ($soal): ?>
                <div class="bg-white border border-slate-200 rounded-3xl p-8 md:p-10 shadow-sm mb-6">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase italic">Soal Analitik #<?php echo $current_index + 1; ?></span>
                        <div class="h-px flex-grow bg-slate-100"></div>
                    </div>

                    <h2 class="text-lg md:text-xl font-bold text-slate-900 leading-relaxed mb-10">
                        <?php echo nl2br(htmlentities($soal['soal'], ENT_QUOTES, 'UTF-8')); ?>
                    </h2>

                    <div id="optionsGrid" class="space-y-4">
                        <?php 
                        $opsi = ['A' => $soal['jawaban_a'], 'B' => $soal['jawaban_b'], 'C' => $soal['jawaban_c'], 'D' => $soal['jawaban_d']];
                        foreach ($opsi as $key => $val): ?>
                        <div class="option-card p-5 rounded-2xl flex items-center gap-4 group" 
                             data-key="<?php echo $key; ?>" onclick="selectThis('<?php echo $key; ?>', this)">
                            <div class="icon-box w-10 h-10 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center font-bold text-slate-400 transition-all group-hover:text-blue-600">
                                <?php echo $key; ?>
                            </div>
                            <div class="flex-grow font-semibold text-slate-700"><?php echo htmlentities($val, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-4 mb-10">
                    <button id="btnCheck" onclick="processAnswer('<?php echo $soal['jawaban_benar']; ?>')" 
                            class="w-full md:w-auto bg-slate-900 text-white px-12 py-4 rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                        Cek Analisis
                    </button>
                    
                    <?php if ($current_index < $total_questions - 1): ?>
                    <a id="btnNext" href="#" style="display:none" 
                       class="w-full md:w-auto bg-blue-600 text-white px-12 py-4 rounded-2xl font-bold text-center shadow-lg shadow-blue-200">
                        Soal Berikutnya <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <?php else: ?>
                    <a id="btnFinish" href="?index=<?php echo $total_questions; ?>&last_idx=<?php echo $current_index; ?>&status=finish" style="display:none" 
                       class="w-full md:w-auto bg-emerald-600 text-white px-12 py-4 rounded-2xl font-bold text-center shadow-lg shadow-emerald-200">
                        Selesaikan Sesi <i class="fas fa-flag-checkered ml-2"></i>
                    </a>
                    <?php endif; ?>
                </div>

                <div id="explanationBox" class="explanation-box">
                    <div id="statusLabel" class="p-5 rounded-2xl font-bold mb-6 border flex items-center gap-3"></div>
                    <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm">
                        <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-brain text-blue-500"></i> Pembahasan Logis
                        </h3>
                        <p class="text-slate-600 italic leading-relaxed">
                            <?php echo nl2br(htmlentities($soal['pembahasan'], ENT_QUOTES, 'UTF-8')); ?>
                        </p>
                    </div>
                </div>

                <?php else: 
                    // LOGIKA TAMPILAN SKOR AKHIR
                    $skor_benar = $_SESSION['score_analitik']['benar'];
                    $skor_salah = $_SESSION['score_analitik']['salah'];
                    $nilai_akhir = ($total_questions > 0) ? round(($skor_benar / $total_questions) * 100, 1) : 0;
                ?>
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-xl max-w-2xl mx-auto">
                    <div class="w-24 h-24 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    
                    <h2 class="text-3xl font-black text-slate-900 mb-2">Analisis Selesai!</h2>
                    <p class="text-slate-500 mb-8">Berikut adalah rangkuman performa logika Anda:</p>

                    <div class="grid grid-cols-3 gap-4 mb-10">
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                            <div class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Tepat</div>
                            <div class="text-2xl font-bold text-emerald-700"><?php echo $skor_benar; ?></div>
                        </div>
                        <div class="p-4 rounded-2xl bg-red-50 border border-red-100">
                            <div class="text-[10px] font-black text-red-600 uppercase tracking-widest mb-1">Meleset</div>
                            <div class="text-2xl font-bold text-red-700"><?php echo $skor_salah; ?></div>
                        </div>
                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                            <div class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Skor</div>
                            <div class="text-2xl font-bold text-blue-700"><?php echo $nilai_akhir; ?></div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4 justify-center">
                        <a href="?reset=1" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                            Ulangi Sesi
                        </a>
                        <a href="pilih_mode_belajar.php" class="bg-slate-100 text-slate-600 px-10 py-4 rounded-2xl font-bold hover:bg-slate-200 transition-all">
                            Menu Utama
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="w-full lg:w-80 flex-shrink-0">
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm sticky top-28">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Daftar Soal</h4>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded"><?php echo $total_questions; ?></span>
                    </div>

                    <div class="grid grid-cols-5 gap-2 custom-scroll max-h-[400px] overflow-y-auto pr-2">
                        <?php for($i=0; $i<$total_questions; $i++): 
                            $btnClass = "bg-white text-slate-400 border-slate-200";
                            if(isset($_SESSION['score_analitik']['dijawab'][$i])) {
                                $btnClass = ($_SESSION['score_analitik']['dijawab'][$i] == 'correct') 
                                            ? "bg-emerald-500 text-white border-emerald-500" 
                                            : "bg-red-500 text-white border-red-500";
                            }
                            if($i == $current_index) $btnClass .= " ring-2 ring-blue-600 ring-offset-2 z-10";
                        ?>
                        <a href="?index=<?php echo $i; ?>" 
                           class="w-full aspect-square rounded-xl border flex items-center justify-center font-bold text-xs transition-all <?php echo $btnClass; ?>">
                            <?php echo $i + 1; ?>
                        </a>
                        <?php endfor; ?>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <div class="flex justify-between text-[10px] font-black text-slate-400 uppercase mb-2">
                            <span>Progress</span>
                            <span><?php echo count($_SESSION['score_analitik']['dijawab']); ?>/<?php echo $total_questions; ?></span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <?php $perc = ($total_questions > 0) ? (count($_SESSION['score_analitik']['dijawab']) / $total_questions) * 100 : 0; ?>
                            <div class="bg-blue-600 h-full transition-all duration-700" style="width: <?php echo $perc; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        let myChoice = null;

        function selectThis(key, el) {
            if (el.classList.contains('is-locked')) return;
            document.querySelectorAll('.option-card').forEach(c => c.classList.remove('is-selected'));
            el.classList.add('is-selected');
            myChoice = key;
        }

        function processAnswer(correctKey) {
            if (!myChoice) {
                alert("Analisis dulu jawabannya, lalu pilih satu!");
                return;
            }

            const isCorrect = (myChoice === correctKey);
            const status = isCorrect ? 'correct' : 'wrong';

            document.querySelectorAll('.option-card').forEach(card => {
                card.classList.add('is-locked');
                const cardKey = card.getAttribute('data-key');

                if (cardKey === correctKey) {
                    card.classList.add('is-correct');
                } else if (cardKey === myChoice && !isCorrect) {
                    card.classList.add('is-wrong');
                }
            });

            const label = document.getElementById('statusLabel');
            if (isCorrect) {
                label.className = "p-5 rounded-2xl font-bold mb-6 border bg-emerald-50 text-emerald-700 border-emerald-100";
                label.innerHTML = '<i class="fas fa-check-circle"></i> Analisis Anda Tepat!';
            } else {
                label.className = "p-5 rounded-2xl font-bold mb-6 border bg-red-50 text-red-700 border-red-100";
                label.innerHTML = '<i class="fas fa-times-circle"></i> Analisis Kurang Tepat.';
            }

            document.getElementById('explanationBox').style.display = 'block';
            document.getElementById('btnCheck').style.display = 'none';
            
            const next = document.getElementById('btnNext');
            if (next) {
                next.style.display = 'block';
                next.href = `?index=<?php echo $current_index + 1; ?>&last_idx=<?php echo $current_index; ?>&status=${status}`;
            }

            const finish = document.getElementById('btnFinish');
            if (finish) {
                finish.style.display = 'block';
                finish.href = `?index=<?php echo $total_questions; ?>&last_idx=<?php echo $current_index; ?>&status=${status}`;
            }

            window.scrollTo({ top: document.getElementById('explanationBox').offsetTop - 120, behavior: 'smooth' });
        }
    </script>
</body>
</html>