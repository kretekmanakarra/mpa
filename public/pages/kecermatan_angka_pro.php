<?php
session_start();
require_once 'config.php'; 

// ==========================================
// LOGIKA PROTEKSI ADMIN
// ==========================================
$current_file = basename($_SERVER['PHP_SELF']); 
$query_status = mysqli_query($conn, "SELECT is_active FROM modul_settings WHERE file_name = '$current_file'");
$status_data = mysqli_fetch_assoc($query_status);

if ($status_data && $status_data['is_active'] == 0) {
    echo "<script>\n        alert('Mohon maaf, akses modul Angka Hilang sedang dinonaktifkan oleh Admin.');\n        window.location.href = 'dashboard_casis.php'; \n    </script>";
    exit();
}

// Proteksi Halaman
if (!isset($_SESSION['username'])) {
    header("Location: login_user.php");
    exit();
}

$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : $_SESSION['username'];
$inisial = strtoupper(substr($nama_user, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kecermatan Angka Pro | MPA Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBFBFE; }
        .font-test { font-family: 'JetBrains Mono', monospace; }
        .bento-card { background: #ffffff; border: 1px solid #F1F5F9; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02); }
        .hero-gradient { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
        .wrong-flash { animation: flashRed 0.2s ease-in-out; }
        @keyframes flashRed { 50% { background-color: #fee2e2; border-color: #ef4444; } }
        .fade-in { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .correct-hit { animation: pulseGreen 0.3s ease; }
        @keyframes pulseGreen { 50% { background-color: #ecfdf5; } }
    </style>
</head>
<body class="text-slate-900 min-h-screen flex items-center justify-center p-4 select-none overflow-x-hidden">

    <div id="app" class="max-w-2xl w-full hidden fade-in">
        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 hero-gradient rounded-2xl flex items-center justify-center text-white font-black shadow-lg shadow-indigo-200 text-xl">
                    <?php echo $inisial; ?>
                </div>
                <div>
                    <p class="text-sm font-extrabold text-slate-900 leading-none mb-1"><?php echo htmlspecialchars($nama_user); ?></p>
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest italic"><span id="level-display">Angka</span> • Kolom <span id="col-display">1/10</span></p>
                </div>
            </div>
            <div class="text-center">
                <p id="timer" class="text-4xl font-test font-extrabold text-slate-800 tracking-tighter leading-none">60</p>
                <div class="h-1 w-12 bg-indigo-100 mx-auto mt-2 rounded-full overflow-hidden">
                    <div id="timer-bar" class="h-full bg-indigo-600 w-full transition-all duration-1000"></div>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Skor Live</p>
                <p id="score-display" class="text-2xl font-test font-bold text-indigo-600">0</p>
            </div>
        </div>

        <div id="key-container" class="grid grid-cols-5 gap-4 mb-8"></div>
        <div id="soal-box" class="bg-white rounded-[3rem] py-14 border-2 border-slate-50 text-center mb-10 shadow-sm relative overflow-hidden transition-all duration-150">
            <div id="soal-display" class="text-8xl font-test font-extrabold tracking-[0.15em] text-indigo-600 relative z-10 uppercase">-----</div>
        </div>
        <div id="input-container" class="grid grid-cols-5 gap-4"></div>
    </div>

    <div id="overlay" class="fixed inset-0 bg-[#FBFBFE] flex items-center justify-center z-[150] p-6 fade-in">
        <div id="menu-area" class="text-center w-full max-w-sm">
            <div class="mb-6 inline-flex h-20 w-20 hero-gradient rounded-[2.5rem] shadow-2xl items-center justify-center text-white text-4xl font-black italic shadow-indigo-100">123</div>
            <h2 class="text-2xl font-extrabold mb-1 text-slate-900 tracking-tighter uppercase">Angka Hilang</h2>
            <p class="text-xs font-bold text-indigo-600 mb-8 uppercase tracking-widest italic tracking-[0.3em]">Pilih Tingkat Kesulitan</p>
            
            <div class="grid gap-3">
                <button onclick="startSession(1)" class="w-full bg-white border border-slate-200 p-5 rounded-2xl text-left hover:border-indigo-500 transition-all flex justify-between items-center group shadow-sm">\n                    <div>\n                        <span class="text-indigo-600 font-bold uppercase text-[10px] tracking-widest">Level 01</span>\n                        <p class="text-slate-800 font-bold">Angka Standard</p>\n                    </div>\n                    <span class="text-indigo-500 font-black">→</span>\n                </button>\n
                <button onclick="startSession(2)" class="w-full bg-white border border-slate-200 p-5 rounded-2xl text-left hover:border-emerald-500 transition-all flex justify-between items-center group shadow-sm">\n                    <div>\n                        <span class="text-emerald-600 font-bold uppercase text-[10px] tracking-widest">Level 02</span>\n                        <p class="text-slate-800 font-bold">Angka Acak Kompleks</p>\n                    </div>\n                    <span class="text-emerald-500 font-black">→</span>\n                </button>\n
                <button onclick="startSession(3)" class="w-full bg-white border border-slate-200 p-5 rounded-2xl text-left hover:border-rose-500 transition-all flex justify-between items-center group shadow-sm">\n                    <div>\n                        <span class="text-rose-600 font-bold uppercase text-[10px] tracking-widest">Level 03</span>\n                        <p class="text-slate-800 font-bold">Angka Visual Mirip</p>\n                    </div>\n                    <span class="text-rose-500 font-black">→</span>\n                </button>\n            </div>
            <a href="dashboard_casis.php" class="block mt-8 text-[10px] font-bold text-slate-400 uppercase tracking-widest hover:text-indigo-600 transition-all">Kembali ke Dashboard</a>
        </div>
        <div id="transition-screen" class="hidden text-center">
            <p id="countdown-text" class="text-[15rem] font-test font-black leading-none hero-gradient bg-clip-text text-transparent">3</p>
        </div>
    </div>

    <div id="result-screen" class="fixed inset-0 bg-[#FBFBFE] hidden overflow-y-auto z-[100] p-6 md:p-12 fade-in">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-black text-slate-900 mb-10 uppercase tracking-tighter italic">Laporan Hasil Tes</h2>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 text-left">
                <div class="md:col-span-5 bento-card rounded-[3rem] p-10 flex flex-col justify-center items-center text-center hero-gradient text-white shadow-2xl">\n                    <p class="text-indigo-100 text-xs font-bold uppercase tracking-[0.3em] mb-4">Skor Akhir</p>\n                    <p id="res-final-score" class="text-8xl font-test font-black leading-none mb-6">0%</p>\n                    <div id="res-status-msg" class="bg-white/20 backdrop-blur-md px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest">0 POIN</div>\n                </div>
                <div class="md:col-span-7 grid grid-cols-2 gap-4">
                    <div class="bento-card rounded-[2rem] p-8 text-center"><p class="text-slate-400 text-[10px] font-bold uppercase">Total Benar</p><p id="res-total" class="text-3xl font-test font-bold">0</p></div>
                    <div class="bento-card rounded-[2rem] p-8 text-center"><p class="text-emerald-600 text-[10px] font-bold uppercase">Ketelitian</p><p id="res-acc" class="text-3xl font-test font-bold">0%</p></div>
                    <div class="bento-card rounded-[2rem] p-8 text-center"><p class="text-slate-400 text-[10px] font-bold uppercase">Kecepatan</p><p id="res-spd" class="text-3xl font-test font-bold">0</p></div>
                    <div class="bento-card rounded-[2rem] p-8 text-center"><p class="text-rose-500 text-[10px] font-bold uppercase">Total Salah</p><p id="res-wrong" class="text-3xl font-test font-bold">0</p></div>
                </div>
                <div class="md:col-span-12 bento-card rounded-[3.5rem] p-10 h-[400px]"><canvas id="finalChart"></canvas></div>
            </div>
            <div class="flex justify-center mt-12 mb-20 gap-4">
                <button onclick="location.reload()" class="bg-indigo-600 text-white px-12 py-5 rounded-2xl font-bold uppercase shadow-xl hover:scale-105 transition-all">Ulangi</button>
                <a href="dashboard_casis.php" class="bg-slate-900 text-white px-12 py-5 rounded-2xl font-bold uppercase text-center shadow-lg">Selesai</a>
            </div>
        </div>
    </div>

    <script>
        let colResults = [], currentColumn = 0, totalCorrect = 0, totalAnswered = 0, totalWrong = 0;
        let timeLeft = 60, timerId = null, mapping = {}, missingLabel = "";
        let correctThisCol = 0, selectedPool = [], currentLevelName = "";

        function startSession(p) {
            // Pengaturan Pool Angka berdasarkan Tingkat Kesulitan
            const levels = {
                1: { name: "Standard", pool: "0123456789".split("") },
                2: { name: "Medium", pool: "0123456789".split("") }, // Pool sama, tapi acakan lebih sering
                3: { name: "Hardcore", pool: "0368917425".split("") } // Fokus pada angka dengan kemiripan visual (0,3,6,8,9)
            };

            selectedPool = levels[p].pool;
            currentLevelName = levels[p].name;
            document.getElementById('level-display').innerText = "Angka " + currentLevelName;
            
            document.getElementById('menu-area').classList.add('hidden');
            document.getElementById('app').classList.remove('hidden');
            startColumn();
        }

        function startColumn() {
            currentColumn++;
            if (currentColumn > 10) return finish();
            document.getElementById('overlay').classList.add('hidden');
            document.getElementById('transition-screen').classList.add('hidden');
            correctThisCol = 0; timeLeft = 60;
            document.getElementById('col-display').innerText = `${currentColumn}/10`;
            setupKeysAndInput();
            generateSoal();
            timerId = setInterval(() => {
                timeLeft--;
                document.getElementById('timer').innerText = timeLeft;
                document.getElementById('timer-bar').style.width = (timeLeft/60*100) + "%";
                if (timeLeft <= 0) {
                    clearInterval(timerId);
                    colResults.push(correctThisCol);
                    if(currentColumn < 10) runTransition(); else finish();
                }
            }, 1000);
        }

        function setupKeysAndInput() {
            const kCont = document.getElementById('key-container'), iCont = document.getElementById('input-container');
            kCont.innerHTML = ''; iCont.innerHTML = '';
            let selected = [...selectedPool].sort(() => 0.5 - Math.random()).slice(0, 5);
            let labels = ['A','B','C','D','E'];
            labels.forEach((l, i) => {
                mapping[l] = selected[i];
                kCont.innerHTML += `<div class="bg-white border-2 border-slate-200 rounded-[2.5rem] py-8 text-center shadow-md"><p class="text-slate-400 text-sm font-bold uppercase">${l}</p><p class="text-6xl font-test font-black text-indigo-600">${selected[i]}</p></div>`;
                iCont.innerHTML += `<button onclick="press('${l}')" class="bg-white border-2 border-slate-100 py-6 rounded-[2rem] text-3xl font-test font-black text-slate-700 hover:border-indigo-400 active:scale-95 transition-all shadow-sm">${l}</button>`;
            });
        }

        function generateSoal() {
            let labels = ['A','B','C','D','E'];
            missingLabel = labels[Math.floor(Math.random() * 5)];
            let soal = labels.filter(l => l !== missingLabel).map(l => mapping[l]).sort(() => 0.5 - Math.random());
            document.getElementById('soal-display').innerText = soal.join("");
        }

        function press(choice) {
            if (timeLeft <= 0) return;
            totalAnswered++;
            if (choice === missingLabel) {
                correctThisCol++; totalCorrect++;
                document.getElementById('score-display').innerText = totalCorrect;
                document.getElementById('soal-box').classList.add('correct-hit');
                setTimeout(() => document.getElementById('soal-box').classList.remove('correct-hit'), 200);
            } else {
                totalWrong++;
                document.getElementById('soal-box').classList.add('wrong-flash');
                setTimeout(() => document.getElementById('soal-box').classList.remove('wrong-flash'), 200);
            }
            generateSoal();
        }

        function runTransition() {
            document.getElementById('overlay').classList.remove('hidden');
            document.getElementById('transition-screen').classList.remove('hidden');
            let c = 3; document.getElementById('countdown-text').innerText = c;
            let inter = setInterval(() => {
                c--; document.getElementById('countdown-text').innerText = c;
                if (c <= 0) { clearInterval(inter); startColumn(); }
            }, 1000);
        }

        function finish() {
            document.getElementById('app').classList.add('hidden');
            document.getElementById('overlay').classList.add('hidden');
            document.getElementById('result-screen').classList.remove('hidden');

            const acc = (totalAnswered > 0 ? Math.round((totalCorrect/totalAnswered)*100) : 0);
            const speed = (totalCorrect / 10).toFixed(1);
            const totalPoin = totalCorrect * 50;
            const percentTarget = ((totalCorrect / 500) * 100).toFixed(1);

            document.getElementById('res-total').innerText = totalCorrect;
            document.getElementById('res-acc').innerText = acc + "%";
            document.getElementById('res-spd').innerText = speed;
            document.getElementById('res-wrong').innerText = totalWrong;
            document.getElementById('res-final-score').innerText = percentTarget + "%";
            document.getElementById('res-status-msg').innerText = totalPoin.toLocaleString() + " TOTAL POIN";

            const dataKirim = new URLSearchParams();
            dataKirim.append('total_benar', totalCorrect);
            dataKirim.append('ketelitian', acc);
            dataKirim.append('kecepatan', speed);
            dataKirim.append('skor_akhir', totalPoin);
            dataKirim.append('paket', "Angka Hilang - " + currentLevelName + " (" + percentTarget + "%)");

            fetch('simpan_hasil.php', { method: 'POST', body: dataKirim });
            renderChart(colResults);
        }

        function renderChart(pts) {
            new Chart(document.getElementById('finalChart'), {
                type: 'line',
                data: {
                    labels: ['K1','K2','K3','K4','K5','K6','K7','K8','K9','K10'],
                    datasets: [{ 
                        label: 'Skor Kolom', 
                        data: pts, 
                        borderColor: '#6366f1', 
                        borderWidth: 6, 
                        tension: 0.4, 
                        fill: true,
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        pointRadius: 5
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    </script>
</body>
</html>