<?php
session_start();

// 1. Proteksi Halaman
if (!isset($_SESSION[user_id]) || $_SESSION[user_id] === "") {
    header("Location: login_user.php");
    exit();
}
$user_id = $_SESSION[user_id];

require 'config.php';require 'config.php';

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$username = $_SESSION[username] ?? 'Peserta';
$userId   = $_SESSION[user_id];
$username = $_SESSION['nama_user'] ?? $_SESSION['username'] ?? 'Peserta';
$step     = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$view     = $_GET['view'] ?? 'ujian';

$hasilId = $_SESSION['current_hasil_id'] ?? null;

// ================= LOGIKA RESET & START (Step 1) =================
if ($step == 1 && $view == 'ujian') {
    $idPaket = 1; 
    $stmtStart = $conn->prepare("INSERT INTO hasil_psikologi (id_user, id_paket, status) VALUES (?, ?, 'TMS')");
    $stmtStart->bind_param("ii", $userId, $idPaket);
    $stmtStart->execute();
    
    $hasilId = $conn->insert_id;
    $_SESSION['current_hasil_id'] = $hasilId;
    $_SESSION['skor_kecerdasan'] = 0;
    $_SESSION['skor_kepribadian'] = 0;
    $_SESSION['skor_kecermatan'] = 0;
}

// ================= HANDLER API =================
if ($step == 2 && isset($_GET['action'])) {
    if ($_GET['action'] == 'get_soal') {
        $nomor = (int)$_GET['nomor'];
        $sql = "SELECT * FROM master_soal WHERE id_soal = $nomor AND modul = 'kecerdasan'";
        $result = $conn->query($sql);
        if ($row = $result->fetch_assoc()) {
            echo json_encode([
                'q' => $row['soal_teks'], 
                'img' => $row['soal_gambar'], 
                'opt' => [$row['opsi_a'], $row['opsi_b'], $row['opsi_c'], $row['opsi_d'], $row['opsi_e']]
            ]);
        }
        exit;
    }
    if ($_GET['action'] == 'submit') {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data && isset($data['answers']) && $hasilId) {
            $totalBenar = 0;
            $stmt = $conn->prepare("INSERT INTO hasil_detail_jawaban (id_hasil, id_soal, jawaban_user, is_correct) VALUES (?, ?, ?, ?)");
            foreach ($data['answers'] as $idx => $ans) {
                if (empty($ans)) continue;
                $qid = $idx + 1;
                $ansStr = is_array($ans) ? implode(',', $ans) : $ans;
                $qKunci = $conn->query("SELECT kunci_jawaban FROM master_soal WHERE id_soal = $qid")->fetch_assoc();
                $isCorrect = (trim(strtoupper($ansStr)) == trim(strtoupper($qKunci['kunci_jawaban'] ?? ''))) ? 1 : 0;
                $totalBenar += $isCorrect;
                $stmt->bind_param("iisi", $hasilId, $qid, $ansStr, $isCorrect);
                $stmt->execute();
            }
            $skorFinal = ($totalBenar / 100) * 100;
            $_SESSION['skor_kecerdasan'] = $skorFinal;
            $conn->query("UPDATE hasil_psikologi SET skor_kecerdasan = $skorFinal WHERE id_hasil = $hasilId");
        }
        exit;
    }
}

if ($step == 4 && isset($_GET['action'])) {
    if ($_GET['action'] == 'get_soal') {
        $index = (int)$_GET['index'];
        $res = $conn->query("SELECT * FROM master_soal WHERE modul = 'kepribadian' LIMIT $index, 1");
        if($r = $res->fetch_assoc()) {
            $options = [
                ['id'=>1, 'text'=>$r['opsi_a']], 
                ['id'=>2, 'text'=>$r['opsi_b']], 
                ['id'=>3, 'text'=>$r['opsi_c']], 
                ['id'=>4, 'text'=>$r['opsi_d']], 
                ['id'=>5, 'text'=>$r['opsi_e']]
            ];
            shuffle($options); // Acak opsi
            echo json_encode([
                'realId' => $r['id_soal'], 
                'q' => $r['soal_teks'], 
                'opt' => $options
            ]);
        }
        exit;
    }
    if ($_GET['action'] == 'simpan') {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($hasilId) {
            $totalBobot = 0;
            $stmt = $conn->prepare("INSERT INTO hasil_detail_jawaban (id_hasil, id_soal, jawaban_user, poin_didapat) VALUES (?, ?, ?, ?)");
            foreach ($data['answers'] as $sid => $ans) {
                if (empty($ans)) continue;
                $v = intval($ans[0]);
                $mapOpsi = [1=>'a', 2=>'b', 3=>'c', 4=>'d', 5=>'e'];
                $char = $mapOpsi[$v];
                $resB = $conn->query("SELECT bobot_$char as b FROM master_soal WHERE id_soal = $sid")->fetch_assoc();
                $b = $resB['b'] ?? 0;
                $totalBobot += $b;
                $stmt->bind_param("iisi", $hasilId, $sid, $v, $b); 
                $stmt->execute();
            }
            $skorKep = ($totalBobot / (64 * 5)) * 100;
            $_SESSION['skor_kepribadian'] = $skorKep;
            $conn->query("UPDATE hasil_psikologi SET skor_kepribadian = $skorKep WHERE id_hasil = $hasilId");
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Assessment | MPA Elite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@700;800&display=swap');
        
        body { font-family: 'Inter', sans-serif; background: #F8FAFC; color: #0F172A; }
        .font-test { font-family: 'JetBrains Mono', monospace; }
        
        .hero-gradient { background: linear-gradient(135deg, #0F172A 0%, #334155 100%); }
        .accent-gradient { background: linear-gradient(135deg, #4F46E5 0%, #3B82F6 100%); }
        
        .nav-n { transition: all 0.2s; border: 1px solid #E2E8F0; cursor: pointer; color: #64748B; background: #fff;}
        .nav-n:hover { border-color: #CBD5E1; background: #F1F5F9; }
        .nav-n.active { border-color: #4F46E5; color: #4F46E5; background: #EEF2FF; font-weight: 700; box-shadow: 0 0 0 1px #4F46E5; }
        .nav-n.done { background: #0F172A; color: white; border-color: #0F172A; }
        
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
        .custom-scroll:hover::-webkit-scrollbar-thumb { background: #94A3B8; }

        /* Animasi Feedback Kecermatan (Premium UI) */
        .correct-hit { animation: pulseGreen 0.25s ease; border-color: #10b981 !important; background-color: #ecfdf5; color: #10b981; }
        @keyframes pulseGreen { 50% { transform: scale(1.02); } }
        
        .wrong-flash { animation: flashRed 0.3s ease-in-out; border-color: #ef4444 !important; background-color: #fee2e2; color: #ef4444; }
        @keyframes flashRed { 25% { transform: translateX(5px); } 50% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
    </style>
</head>
<body class="select-none text-slate-800 antialiased min-h-screen flex flex-col">

<?php if ($view == 'ujian'): ?>
    <?php if (in_array($step, [1, 3, 5])): ?>
        <div class="flex-grow flex flex-col items-center justify-center p-6 text-center bg-white">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
                <i class="fas fa-microchip text-2xl"></i>
            </div>
            <h1 class="text-xs font-bold text-slate-400 mb-2 uppercase tracking-widest">System Authorization</h1>
            <h2 class="text-3xl font-bold text-slate-900 mb-8">
                <?php if($step==1) echo "Tahap I: Kecerdasan"; elseif($step==3) echo "Tahap II: Kepribadian"; else echo "Tahap III: Kecermatan"; ?>
            </h2>
            <div class="text-8xl font-black text-slate-900 font-test leading-none" id="timer-text">10</div>
        </div>
        <script>
            let sec = 10;
            const timer = setInterval(() => {
                sec--; document.getElementById('timer-text').innerText = sec;
                if(sec <= 0) { clearInterval(timer); window.location.href = "?step=<?= $step + 1 ?>"; }
            }, 1000);
        </script>

    <?php elseif ($step == 2): ?>
        <nav class="px-6 py-4 sticky top-0 z-50 flex justify-between items-center bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 hero-gradient rounded-lg flex items-center justify-center text-white font-bold shadow-sm">I</div>
                <div>
                    <p class="font-bold text-sm text-slate-900 leading-tight">Kognitif & Logika Terapan</p>
                    <p class="text-xs text-slate-500">Tahap I: Kecerdasan Umum</p>
                </div>
            </div>
            <div id="timer-top" class="bg-slate-900 text-white px-5 py-2 rounded-lg font-test text-xl font-bold shadow-sm tracking-tight">60:00</div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-900 leading-tight"><?= htmlspecialchars($username) ?></p>
                    <p class="text-xs text-indigo-600 font-medium">Siswa</p>
                </div>
                <div class="w-10 h-10 accent-gradient rounded-full flex items-center justify-center text-white font-bold shadow-sm"><?= strtoupper(substr($username,0,1)) ?></div>
            </div>
        </nav>

        <div class="flex-grow max-w-7xl w-full mx-auto px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">
                <div class="flex-grow w-full bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm flex flex-col">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
                        <h2 id="soal-title" class="text-lg font-bold text-slate-800">Soal #1</h2>
                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-md text-xs font-semibold">Pilihan Ganda</span>
                    </div>
                    <div id="image-container" class="hidden mb-6 p-4 bg-slate-50 rounded-xl border border-slate-200 flex justify-center">
                        <img id="soal-image" src="" class="max-h-72 w-auto object-contain rounded-lg shadow-sm bg-white p-2">
                    </div>
                    <div id="soal-text" class="text-base sm:text-lg text-slate-800 mb-8 leading-relaxed font-medium break-words">Memuat Pertanyaan...</div>
                    <div id="options-container" class="grid gap-3 mb-8 w-full"></div>
                    <div class="flex justify-between mt-auto pt-6 border-t border-slate-100">
                        <button onclick="nav(-1)" class="px-5 py-2.5 font-semibold text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-lg transition-colors text-sm border border-transparent hover:border-slate-200">Kembali</button>
                        <button onclick="nav(1)" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold shadow-sm text-sm transition-colors">Selanjutnya</button>
                    </div>
                </div>

                <div class="w-full lg:w-80 shrink-0 sticky top-24">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4 text-center">Navigasi Soal</p>
                        <div class="grid grid-cols-5 sm:grid-cols-10 lg:grid-cols-5 gap-2 overflow-y-auto pr-1 custom-scroll mb-6 max-h-[calc(100vh-280px)]">
                            <?php for($i=1; $i<=100; $i++): ?>
                                <button id="nav-<?= $i ?>" onclick="loadSoal(<?= $i ?>)" class="nav-n h-10 w-full rounded-md text-sm font-semibold transition-colors flex items-center justify-center"><?= $i ?></button>
                            <?php endfor; ?>
                        </div>
                        <button onclick="finishKecerdasan(true)" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-semibold text-sm shadow-sm transition-colors mt-auto">Selesai Tahap I</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let cur = 1, ans = new Array(100).fill().map(() => []), time = 3600;
            let kecCache = {};

            async function loadSoal(n) {
                cur = n; 
                document.querySelectorAll('.nav-n').forEach(el => el.classList.remove('active')); 
                document.getElementById(`nav-${n}`).classList.add('active');
                
                let d = kecCache[n];
                if (!d) {
                    const res = await fetch(`?step=2&action=get_soal&nomor=${n}`); 
                    d = await res.json();
                    kecCache[n] = d;
                }
                
                document.getElementById('soal-title').innerText = `Soal #${n}`; 
                document.getElementById('soal-text').innerText = d.q;
                
                const iC = document.getElementById('image-container'); 
                const iE = document.getElementById('soal-image');
                if(d.img && d.img !== "NULL") { 
                    iE.src = "gambar_soal/" + d.img; 
                    iC.classList.remove('hidden'); 
                } else { 
                    iC.classList.add('hidden'); 
                }
                
                const cont = document.getElementById('options-container'); cont.innerHTML = '';
                d.opt.forEach((o, i) => { 
                    if(!o) return; 
                    const c = String.fromCharCode(65+i); const sel = ans[n-1].includes(c);
                    cont.innerHTML += `
                        <div onclick="hit('${c}')" class="group p-4 rounded-xl border transition-all cursor-pointer flex items-center gap-4 ${sel ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-200 bg-white hover:border-indigo-300'}">
                            <div class="w-8 h-8 rounded-md flex shrink-0 items-center justify-center font-bold text-sm transition-colors ${sel ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-indigo-100 group-hover:text-indigo-700'}">${c}</div>
                            <span class="text-sm sm:text-base ${sel ? 'text-indigo-900 font-semibold' : 'text-slate-700 font-medium'} break-words">${o}</span>
                        </div>`;
                });
            }
            function hit(c) { 
                let u = ans[cur-1]; 
                if (u.includes(c)) u.splice(u.indexOf(c),1); 
                else { if (u.length<2) u.push(c); else { u.shift(); u.push(c); } }
                document.getElementById(`nav-${cur}`).className = u.length>0 ? 'nav-n h-10 w-full rounded-md text-sm font-semibold done flex items-center justify-center' : 'nav-n h-10 w-full rounded-md text-sm font-semibold flex items-center justify-center';
                loadSoal(cur); 
            }
            function nav(d) { if(cur+d>=1 && cur+d<=100) loadSoal(cur+d); }
            function finishKecerdasan(f) { 
                if(f && !confirm("Yakin ingin menyelesaikan Tahap I sekarang?")) return; 
                fetch('?step=2&action=submit',{method:'POST', body:JSON.stringify({answers:ans})}).then(()=>window.location.href="?step=3"); 
            }
            setInterval(() => { 
                time--; 
                if(time<=0) finishKecerdasan(false); 
                let m=Math.floor(time/60), s=time%60; 
                document.getElementById('timer-top').innerText=`${m}:${s<10?'0'+s:s}`; 
            }, 1000); 
            window.onload = () => loadSoal(1);
        </script>

    <?php elseif ($step == 4): ?>
        <nav class="px-6 py-4 sticky top-0 z-50 flex justify-between items-center bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 accent-gradient rounded-lg flex items-center justify-center text-white font-bold shadow-sm">II</div>
                <div>
                    <p class="font-bold text-sm text-slate-900 leading-tight">Personality Profile</p>
                    <p class="text-xs text-slate-500">Tahap II: Evaluasi Psikometri</p>
                </div>
            </div>
            <div id="timer-kep" class="bg-slate-900 text-white px-5 py-2 rounded-lg font-test text-xl font-bold shadow-sm tracking-tight">45:00</div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-900 leading-tight"><?= htmlspecialchars($username) ?></p>
                    <p class="text-xs text-indigo-600 font-medium">Siswa</p>
                </div>
                <div class="w-10 h-10 accent-gradient rounded-full flex items-center justify-center text-white font-bold shadow-sm"><?= strtoupper(substr($username,0,1)) ?></div>
            </div>
        </nav>
        
        <div class="flex-grow max-w-7xl w-full mx-auto px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">
                <div class="flex-grow w-full bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm flex flex-col">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
                        <h2 id="kep-progress" class="text-lg font-bold text-slate-800">Soal 1 dari 64</h2>
                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-md text-xs font-semibold">Pilihan Ganda</span>
                    </div>
                    <div id="kep-soal" class="text-base sm:text-lg text-slate-800 mb-8 leading-relaxed font-medium break-words">Memuat pernyataan...</div>
                    <div id="kep-options" class="grid gap-3 mb-8 w-full"></div>
                    <div class="flex justify-between mt-auto pt-6 border-t border-slate-100">
                        <button id="btn-prev-k" onclick="navKep(-1)" class="px-5 py-2.5 font-semibold text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-lg transition-colors text-sm border border-transparent hover:border-slate-200 disabled:opacity-50 disabled:hover:bg-transparent disabled:hover:border-transparent">Kembali</button>
                        <button id="btn-next-k" onclick="navKep(1)" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold shadow-sm text-sm transition-colors">Selanjutnya</button>
                    </div>
                </div>
                
                <div class="w-full lg:w-80 shrink-0 sticky top-24">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4 text-center">Grid Navigasi</p>
                        <div class="grid grid-cols-5 sm:grid-cols-10 lg:grid-cols-5 gap-2 overflow-y-auto pr-1 custom-scroll mb-6 max-h-[calc(100vh-280px)]">
                            <?php for($i=0; $i<64; $i++): ?>
                                <button id="navk-<?= $i ?>" onclick="loadKep(<?= $i ?>)" class="nav-n h-10 w-full rounded-md text-sm font-semibold transition-colors flex items-center justify-center"><?= $i+1 ?></button>
                            <?php endfor; ?>
                        </div>
                        <button onclick="submitKep(true)" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-semibold text-sm shadow-sm transition-colors mt-auto">Selesai Tahap II</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let idxK = 0, ansK = {}, timeK = 2700;
            const optionLetters = ['A', 'B', 'C', 'D', 'E'];
            let kepCache = {};

            async function loadKep(i) {
                idxK = i;
                document.querySelectorAll('[id^="navk-"]').forEach(el => el.classList.remove('active'));
                document.getElementById(`navk-${i}`).classList.add('active');
                document.getElementById('kep-progress').innerText = `Soal ${i+1} dari 64`;
                document.getElementById('btn-prev-k').disabled = i === 0;
                
                let d = kepCache[i];
                if (!d) {
                    const res = await fetch(`?step=4&action=get_soal&index=${i}`);
                    d = await res.json();
                    kepCache[i] = d; 
                }
                
                document.getElementById('kep-soal').innerText = d.q;
                const cont = document.getElementById('kep-options'); cont.innerHTML = '';
                
                d.opt.forEach((o, index) => {
                    const sel = ansK[d.realId] == o.id;
                    const letter = optionLetters[index]; 
                    
                    cont.innerHTML += `
                        <div onclick="hitKep(${d.realId}, ${o.id})" class="group p-4 rounded-xl border transition-all cursor-pointer flex items-center gap-4 ${sel ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-200 bg-white hover:border-indigo-300'}">
                            <div class="w-8 h-8 rounded-md flex shrink-0 items-center justify-center font-bold text-sm transition-colors ${sel ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-indigo-100 group-hover:text-indigo-700'}">${letter}</div>
                            <span class="text-sm sm:text-base ${sel ? 'text-indigo-900 font-semibold' : 'text-slate-700 font-medium'} break-words">${o.text}</span>
                        </div>`;
                });
                document.getElementById('btn-next-k').innerText = i === 63 ? "Selesai" : "Selanjutnya";
            }

            function hitKep(sid, vid) { 
                ansK[sid] = [vid]; 
                document.getElementById(`navk-${idxK}`).classList.add('done');
                loadKep(idxK); 
            }

            function navKep(d) { 
                if(idxK+d >= 0 && idxK+d < 64) loadKep(idxK+d); 
                else if(idxK+d === 64) submitKep(true); 
            }

            function submitKep(cf) {
                if(cf && Object.keys(ansK).length < 64 && !confirm("Beberapa pernyataan belum dipilih. Yakin submit sekarang?")) return;
                fetch('?step=4&action=simpan', {method:'POST', body:JSON.stringify({answers:ansK})}).then(()=>window.location.href="?step=5");
            }

            setInterval(() => { 
                timeK--; 
                if(timeK<=0) submitKep(false); 
                let m=Math.floor(timeK/60), s=timeK%60; 
                document.getElementById('timer-kep').innerText=`${m}:${s<10?'0'+s:s}`; 
            }, 1000);

            window.onload = () => loadKep(0);
        </script>

    <?php elseif ($step == 6): ?>
        <div class="flex-grow flex flex-col items-center justify-center bg-[#F3F6F9] p-4 sm:p-6 tabular-nums w-full">
            <div id="app" class="max-w-[900px] w-full flex flex-col items-center gap-8 mx-auto">
                
                <div class="w-full bg-white p-3 pr-4 rounded-2xl shadow-sm border border-slate-100 flex justify-between items-center transition-all">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 bg-indigo-500 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-sm">
                            <?= strtoupper(substr($username,0,1)) ?>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">SISWA</span>
                            <span class="text-sm font-bold text-slate-800 leading-none"><?= htmlspecialchars($username) ?></span>
                        </div>
                    </div>
                    <span class="text-[16px] font-bold text-slate-800 uppercase tracking-widest mb-3">KOLOM <span id="col-display" class="text-indigo-500">1/10</span></span>
                    <div class="bg-[#0f172a] text-white px-5 py-2.5 rounded-xl shadow-sm flex items-center gap-3">
                        <span class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest hidden sm:block">WAKTU SISA</span>
                        <span id="timer-k" class="text-2xl font-bold font-test leading-none">60</span>
                    </div>
                </div>

                <div id="key-cont" class="w-full grid grid-cols-5 gap-2 sm:gap-4"></div>

                <div class="h-2"></div> <div class="w-full flex flex-col items-start gap-4">
                    <div id="soal-box-k" class="bg-white rounded-2xl py-6 px-10 shadow-sm border border-slate-100 flex flex-col items-center justify-center relative transition-all duration-200 w-full md:w-auto md:min-w-[280px]">
                        <h1 id="soal-k" class="text-5xl font-test font-bold tracking-[0.15em] text-slate-800 uppercase ml-2 transition-colors">-----</h1>
                    </div>

                    <div id="ans-cont" class="w-full grid grid-cols-5 gap-2 sm:gap-4"></div>
                </div>

            </div>
        </div>
        
        <script>
            let pool = "ABCDEFGJKLPQRSTUXYZ".split(""), curCol = 1, kTime = 60, map={}, missing="";
            let lajurData = [];
            let curTerjawab = 0, curBenar = 0;

            function setup() { 
                const keys = [...pool].sort(()=>0.5-Math.random()).slice(0,5); const labels = ['A','B','C','D','E']; 
                document.getElementById('key-cont').innerHTML = ''; document.getElementById('ans-cont').innerHTML = '';
                labels.forEach((l, i) => { 
                    map[l] = keys[i]; 
                    document.getElementById('key-cont').innerHTML += `
                        <div class="bg-white rounded-2xl py-4 sm:py-6 flex flex-col items-center justify-center shadow-sm border border-slate-100">
                            <span class="text-[10px] sm:text-xs font-bold text-slate-400 mb-1">${l}</span>
                            <span class="text-3xl sm:text-4xl font-bold font-test text-indigo-600">${keys[i]}</span>
                        </div>`;
                    document.getElementById('ans-cont').innerHTML += `
                        <button onclick="pressK('${l}')" class="bg-white rounded-2xl py-5 sm:py-6 flex items-center justify-center shadow-sm border border-slate-100 text-3xl sm:text-4xl font-bold font-test text-slate-800 hover:border-indigo-500 hover:text-indigo-600 active:scale-[0.96] active:bg-indigo-50 transition-all outline-none">
                            ${l}
                        </button>`;
                }); 
                genSoalK();
            }

            function genSoalK() { 
                const labels = ['A','B','C','D','E']; 
                missing = labels[Math.floor(Math.random()*5)]; 
                const s = labels.filter(l=>l!==missing).map(l=>map[l]).sort(()=>0.5-Math.random()); 
                document.getElementById('soal-k').innerText = s.join(""); 
            }

            function pressK(c) { 
                const box = document.getElementById('soal-box-k');
                curTerjawab++;

                if(c===missing){ 
                    curBenar++;
                    box.classList.remove('correct-hit', 'wrong-flash');
                    void box.offsetWidth;
                    box.classList.add('correct-hit'); 
                } else { 
                    box.classList.remove('correct-hit', 'wrong-flash');
                    void box.offsetWidth;
                    box.classList.add('wrong-flash'); 
                }
                genSoalK(); 
            }

            setInterval(() => { 
                kTime--; document.getElementById('timer-k').innerText = kTime; 
                if(kTime <= 0) { 
                    lajurData.push({terjawab: curTerjawab, benar: curBenar});
                    curTerjawab = 0; 
                    curBenar = 0;

                    if(curCol < 10) { 
                        curCol++; kTime=60; 
                        document.getElementById('col-display').innerText = curCol + "/10";
                        setup(); 
                    } else { 
                        const jsonData = encodeURIComponent(JSON.stringify(lajurData));
                        window.location.href="?step=7&data_lajur=" + jsonData; 
                    } 
                } 
            }, 1000); 
            
            setup();
        </script>

    <?php elseif ($step == 7): ?>
        <?php
        if (!$hasilId) { echo "<div class='flex-grow flex items-center justify-center p-6'><div class='bg-white p-10 rounded-2xl text-center shadow-sm border border-slate-200'><p class='font-bold text-rose-500 uppercase'>Sesi Tidak Sah</p></div></div>"; exit; }
        
        // --- 1. Fungsi Psikodiagnostik Standar Polri ---
        function hitungSkorKecermatanPolri($data_lajur) {
            $n_lajur = count($data_lajur);
            if ($n_lajur == 0) return ['skor_akhir_desimal' => 0, 'detail' => ['kecepatan'=>['label'=>'-'], 'ketelitian'=>['label'=>'-'], 'keajegan'=>['label'=>'-'], 'ketahanan'=>['label'=>'-']]];
    
            $total_terjawab = 0;
            $total_benar = 0;
            $arr_terjawab = [];
            
            foreach ($data_lajur as $lajur) {
                $total_terjawab += (int)$lajur['terjawab'];
                $total_benar += (int)$lajur['benar'];
                $arr_terjawab[] = (int)$lajur['terjawab'];
            }
    
            // PANKER (Kecepatan 25%)
            $rata_terjawab = $total_terjawab / $n_lajur;
            $panker_score = min(100, ($rata_terjawab / 50) * 100);
            
            // TIANKER (Ketelitian 40%)
            $tianker_score = ($total_terjawab > 0) ? ($total_benar / $total_terjawab) * 100 : 0;
            
            // JANKER (Keajegan 20%)
            $variance = 0;
            foreach ($arr_terjawab as $val) {
                $variance += pow($val - $rata_terjawab, 2);
            }
            $standar_deviasi = sqrt($variance / $n_lajur);
            $janker_score = max(0, 100 - ($standar_deviasi * 8)); 
            
            // HANKER (Ketahanan 15%)
            if ($n_lajur >= 6) {
                $rata_awal = ($arr_terjawab[0] + $arr_terjawab[1] + $arr_terjawab[2]) / 3;
                $rata_akhir = ($arr_terjawab[$n_lajur-3] + $arr_terjawab[$n_lajur-2] + $arr_terjawab[$n_lajur-1]) / 3;
                $selisih = $rata_akhir - $rata_awal;
                $hanker_score = ($selisih >= 0) ? 100 : max(0, 100 - (abs($selisih) * 15)); 
            } else {
                $hanker_score = 100;
            }
    
            $skor_akhir = ($tianker_score * 0.40) + ($panker_score * 0.25) + ($janker_score * 0.20) + ($hanker_score * 0.15);
    
            function getLabelKat($val) {
                if ($val >= 85) return "Sangat Tinggi";
                if ($val >= 70) return "Tinggi";
                if ($val >= 50) return "Sedang";
                if ($val >= 30) return "Rendah";
                return "Sangat Rendah";
            }
    
            return [
                'skor_akhir_desimal' => round($skor_akhir, 2),
                'detail' => [
                    'kecepatan'  => ['label' => getLabelKat($panker_score)],
                    'ketelitian' => ['label' => getLabelKat($tianker_score)],
                    'keajegan'   => ['label' => getLabelKat($janker_score)],
                    'ketahanan'  => ['label' => getLabelKat($hanker_score)]
                ]
            ];
        }

        // --- 2. Proses Data & Update Database ---
        $data_lajur_json = $_GET['data_lajur'] ?? '[]';
        $data_lajur = json_decode($data_lajur_json, true);
        
        $hasil_tes_kcm = hitungSkorKecermatanPolri($data_lajur);
        $sk_kcm = $hasil_tes_kcm['skor_akhir_desimal'];
        
        $sk_kec = $_SESSION['skor_kecerdasan'] ?? 0; 
        $sk_kep = $_SESSION['skor_kepribadian'] ?? 0;
        
        $tot = ($sk_kec + $sk_kep + $sk_kcm) / 3; 
        $isMS = $tot >= 61;
        $status = $isMS ? 'MEMENUHI SYARAT (MS)' : 'TIDAK MEMENUHI SYARAT (TMS)';
        $statusBg = $isMS ? 'bg-emerald-500' : 'bg-rose-500';
        
        // Update hasil akhir (Total Gabungan)
        $conn->query("UPDATE hasil_psikologi SET skor_kecermatan = $sk_kcm, nilai_akhir = $tot, status = '$status' WHERE id_hasil = $hasilId");

        // Simpan Log Kecermatan Spesifik untuk Dashboard
        if (!empty($data_lajur)) {
            $total_benar = 0;
            foreach($data_lajur as $l) $total_benar += $l['benar'];
            
            $kec_lab = $hasil_tes_kcm['detail']['kecepatan']['label'];
            $tel_lab = $hasil_tes_kcm['detail']['ketelitian']['label'];
            $ajg_lab = $hasil_tes_kcm['detail']['keajegan']['label'];
            $tah_lab = $hasil_tes_kcm['detail']['ketahanan']['label'];
            
            $sqlKcr = "INSERT INTO uji_kecermatan (nama_peserta, paket_soal, skor_akhir, total_benar, kecepatan, ketelitian, keajegan, ketahanan, detail_lajur, tanggal) 
                       VALUES ('$username', 'TryOut Kecermatan (Psikologi)', '$sk_kcm', '$total_benar', '$kec_lab', '$tel_lab', '$ajg_lab', '$tah_lab', '$data_lajur_json', NOW())";
            @$conn->query($sqlKcr);
        }
        ?>
        <div class="flex-grow py-10 px-4 sm:px-6 lg:px-8 bg-slate-50">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col sm:flex-row items-center justify-between mb-8 gap-4">
                    <div class="text-center sm:text-left">
                        <h1 class="text-2xl font-bold text-slate-900">Performance Rating</h1>
                        <p class="text-slate-500 font-medium text-sm mt-1">Kandidat: <?= htmlspecialchars($username) ?> &bull; #PS-<?= $hasilId ?></p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-1 hero-gradient rounded-2xl p-8 flex flex-col justify-center items-center text-center text-white shadow-sm relative overflow-hidden">
                        <p class="text-indigo-200 text-sm font-bold uppercase tracking-widest mb-2">Skor Akhir</p>
                        <h1 class="text-6xl font-test font-bold mb-6"><?= number_format($tot, 1) ?></h1>
                        <div class="<?= $statusBg ?> px-4 py-2 rounded-lg font-bold text-sm tracking-wide text-white uppercase shadow-sm">
                            <?= $status ?>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white rounded-2xl p-6 text-center border border-slate-200 shadow-sm flex flex-col items-center justify-center">
                            <p class="text-slate-500 text-xs font-bold uppercase mb-2">Kecerdasan</p>
                            <h2 class="text-3xl font-test font-bold text-slate-800"><?= number_format($sk_kec, 1) ?></h2>
                        </div>
                        <div class="bg-white rounded-2xl p-6 text-center border border-slate-200 shadow-sm flex flex-col items-center justify-center">
                            <p class="text-slate-500 text-xs font-bold uppercase mb-2">Kepribadian</p>
                            <h2 class="text-3xl font-test font-bold text-slate-800"><?= number_format($sk_kep, 1) ?></h2>
                        </div>
                        <div class="bg-white rounded-2xl p-6 text-center border border-slate-200 shadow-sm flex flex-col items-center justify-center">
                            <p class="text-slate-500 text-xs font-bold uppercase mb-2">Kecermatan</p>
                            <h2 class="text-3xl font-test font-bold text-slate-800"><?= number_format($sk_kcm, 2) ?></h2>
                        </div>
                        
                        <div class="sm:col-span-3 bg-white rounded-2xl p-6 shadow-sm border border-slate-200 h-[350px]">
                            <canvas id="resultRadarChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-center mt-8 gap-3 pb-8">
                    <a href="?view=review_all" class="bg-slate-900 text-white px-8 py-3 rounded-lg font-semibold text-sm shadow-sm hover:bg-slate-800 transition-colors text-center">Lihat Analisis</a>
                    <a href="dashboard_casis.php" class="bg-white border border-slate-300 text-slate-700 px-8 py-3 rounded-lg font-semibold text-sm hover:bg-slate-50 transition-colors text-center">Selesai</a>
                </div>
            </div>
        </div>
        <script>
            window.onload = function() {
                new Chart(document.getElementById('resultRadarChart'), {
                    type: 'radar',
                    data: {
                        labels: ['KECERDASAN', 'KEPRIBADIAN', 'KECERMATAN'],
                        datasets: [{ 
                            data: [<?= round($sk_kec,1) ?>, <?= round($sk_kep,1) ?>, <?= round($sk_kcm,1) ?>], 
                            backgroundColor: 'rgba(79, 70, 229, 0.1)', borderColor: '#4F46E5', borderWidth: 2, pointBackgroundColor: '#FFF', pointBorderColor: '#4F46E5', pointBorderWidth: 2, pointRadius: 4, fill: true 
                        }]
                    },
                    options: { 
                        responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, 
                        scales: { r: { suggestedMin: 0, suggestedMax: 100, ticks: { stepSize: 20, display: false }, grid: { color: '#E2E8F0' }, pointLabels: { font: { size: 11, family: "'Inter', sans-serif", weight: '600' }, color: '#64748B' } } } 
                    }
                });
            };
        </script>
    <?php endif; ?>

<?php elseif ($view == 'review_all'): ?>
    <nav class="bg-white px-6 py-4 sticky top-0 z-[100] border-b border-slate-200 shadow-sm flex justify-between items-center">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 hero-gradient rounded-lg flex items-center justify-center text-white text-lg font-bold shadow-sm">A</div>
            <div>
                <h2 class="font-bold text-lg text-slate-900 leading-tight">Comprehensive Analysis</h2>
                <p class="text-xs font-semibold text-slate-500">Integrated Psychological Record</p>
            </div>
        </div>
        <div class="hidden sm:flex gap-2">
            <button onclick="switchTab('kecerdasan')" id="btn-kecerdasan" class="tab-btn active px-4 py-2 rounded-md font-semibold text-sm bg-indigo-50 text-indigo-700 transition-colors">Kecerdasan</button>
            <button onclick="switchTab('kepribadian')" id="btn-kepribadian" class="tab-btn px-4 py-2 rounded-md font-semibold text-sm text-slate-500 hover:bg-slate-50 transition-colors">Kepribadian</button>
        </div>
        <a href="dashboard_casis.php" class="bg-slate-900 text-white px-5 py-2 rounded-lg font-semibold text-sm shadow-sm hover:bg-slate-800 transition-colors">Tutup</a>
    </nav>
    
    <div class="sm:hidden flex justify-center gap-2 p-4 bg-white border-b border-slate-200">
        <button onclick="switchTab('kecerdasan')" id="btn-kecerdasan-mobile" class="tab-btn active px-4 py-2 rounded-md font-semibold text-sm bg-indigo-50 text-indigo-700 w-1/2">Kecerdasan</button>
        <button onclick="switchTab('kepribadian')" id="btn-kepribadian-mobile" class="tab-btn px-4 py-2 rounded-md font-semibold text-sm text-slate-500 hover:bg-slate-50 w-1/2">Kepribadian</button>
    </div>

    <div class="flex-grow max-w-4xl w-full mx-auto p-4 sm:p-6 lg:p-8 mb-10">
        <div id="tab-kecerdasan" class="space-y-6">
            <?php
            $sqlKec = "SELECT s.*, h.jawaban_user, h.is_correct FROM master_soal s LEFT JOIN hasil_detail_jawaban h ON s.id_soal = h.id_soal AND h.id_hasil = $hasilId WHERE s.modul = 'kecerdasan' ORDER BY s.id_soal ASC";
            $qR = $conn->query($sqlKec);
            while($r = $qR->fetch_assoc()): $ok = $r['is_correct'] == 1; ?>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs font-bold text-slate-500">SOAL #<?= $r['id_soal'] ?></span>
                        <span class="px-3 py-1 rounded-md font-bold text-[10px] <?= $ok?'bg-emerald-50 text-emerald-600':'bg-rose-50 text-rose-600' ?>"><?= $ok?'BENAR':'SALAH' ?></span>
                    </div>
                    <?php if($r['soal_gambar']): ?>
                        <div class="flex justify-center mb-4 p-3 bg-slate-50 rounded-lg border border-slate-200">
                            <img src="gambar_soal/<?= $r['soal_gambar'] ?>" class="max-h-40 object-contain rounded-md shadow-sm">
                        </div>
                    <?php endif; ?>
                    <p class="font-medium text-slate-800 text-base mb-6"><?= $r['soal_teks'] ?></p>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <p class="text-[10px] font-bold text-slate-500 uppercase mb-1">Kunci</p>
                            <p class="text-indigo-600 font-bold text-xl font-test"><?= $r['kunci_jawaban'] ?></p>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <p class="text-[10px] font-bold text-slate-500 uppercase mb-1">Jawaban Anda</p>
                            <p class="<?= $ok?'text-emerald-600':'text-rose-600' ?> font-bold text-xl font-test"><?= $r['jawaban_user'] ?: '-' ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div id="tab-kepribadian" class="hidden space-y-6">
            <?php
            $sqlKep = "SELECT s.*, h.jawaban_user, h.poin_didapat FROM master_soal s LEFT JOIN hasil_detail_jawaban h ON s.id_soal = h.id_soal AND h.id_hasil = $hasilId WHERE s.modul = 'kepribadian' ORDER BY s.id_soal ASC";
            $qP = $conn->query($sqlKep);
            while($p = $qP->fetch_assoc()): ?>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs font-bold text-slate-500">SURVEY #<?= $p['id_soal'] ?></span>
                        <span class="text-[10px] font-bold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-md">+ <?= $p['poin_didapat'] ?> POIN</span>
                    </div>
                    <p class="font-medium text-slate-800 text-base mb-5"><?= $p['soal_teks'] ?></p>
                    <div class="grid gap-2">
                        <?php $opts = ['a','b','c','d','e']; foreach($opts as $k => $o): $val = $k + 1; $isU = ($p['jawaban_user'] == $val); ?>
                            <div class="p-3 rounded-xl border flex justify-between items-center <?= $isU?'border-indigo-600 bg-indigo-50/50':'border-slate-200 bg-white' ?>">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-md flex shrink-0 items-center justify-center font-bold text-sm <?= $isU?'bg-indigo-600 text-white':'bg-slate-100 text-slate-500' ?>"><?= strtoupper($o) ?></span>
                                    <span class="<?= $isU?'font-bold text-indigo-900':'text-slate-700 font-medium' ?> text-sm"><?= $p['opsi_'.$o] ?></span>
                                </div>
                                <span class="text-[10px] font-bold text-slate-500 bg-white px-2 py-1 border rounded-md"><?= $p['bobot_'.$o] ?> PTS</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
        function switchTab(m) {
            document.getElementById('tab-kecerdasan').classList.toggle('hidden', m !== 'kecerdasan');
            document.getElementById('tab-kepribadian').classList.toggle('hidden', m !== 'kepribadian');
            
            const btnsKec = [document.getElementById('btn-kecerdasan'), document.getElementById('btn-kecerdasan-mobile')].filter(Boolean);
            const btnsKep = [document.getElementById('btn-kepribadian'), document.getElementById('btn-kepribadian-mobile')].filter(Boolean);

            if (m === 'kecerdasan') {
                btnsKec.forEach(b => b.className = b.className.replace('text-slate-500 hover:bg-slate-50', 'bg-indigo-50 text-indigo-700'));
                btnsKep.forEach(b => b.className = b.className.replace('bg-indigo-50 text-indigo-700', 'text-slate-500 hover:bg-slate-50'));
            } else {
                btnsKep.forEach(b => b.className = b.className.replace('text-slate-500 hover:bg-slate-50', 'bg-indigo-50 text-indigo-700'));
                btnsKec.forEach(b => b.className = b.className.replace('bg-indigo-50 text-indigo-700', 'text-slate-500 hover:bg-slate-50'));
            }
        }
    </script>
<?php endif; ?>

</body>
</html>