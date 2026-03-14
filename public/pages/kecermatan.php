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
    echo "<script>\n        alert('Mohon maaf, akses modul ini telah dinonaktifkan oleh Admin.');\n        window.location.href = 'dashboard_casis.php'; \n    </script>";
    exit();
}

// Proteksi Halaman
if (!isset($_SESSION['username'])) {
    header("Location: login_user.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    die("<script>alert('Sesi User ID tidak ditemukan! Silahkan login ulang.'); window.location='login_user.php';</script>");
}

$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : $_SESSION['username'];
$inisial = strtoupper(substr($nama_user, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kecermatan Premium | MPA Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@700;800&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #F3F6F9; }
        .font-test { font-family: 'JetBrains Mono', monospace; }
        
        .hero-gradient { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.8); }
        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Animasi Feedback Interaktif */
        .correct-hit { animation: pulseGreen 0.25s ease; border-color: #10b981 !important; background-color: #ecfdf5; color: #10b981; }
        @keyframes pulseGreen { 50% { transform: scale(1.02); } }
        
        .wrong-flash { animation: flashRed 0.3s ease-in-out; border-color: #ef4444 !important; background-color: #fee2e2; color: #ef4444; }
        @keyframes flashRed { 25% { transform: translateX(5px); } 50% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
    </style>
</head>
<body class="text-slate-900 min-h-screen flex items-center justify-center p-4 select-none overflow-x-hidden bg-[#F3F6F9]">

    <div id="app" class="max-w-[900px] w-full hidden fade-in flex-col items-center gap-8 mx-auto tabular-nums">
        
        <div class="w-full bg-white p-3 pr-4 rounded-2xl shadow-sm border border-slate-100 flex justify-between items-center transition-all">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 bg-indigo-500 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-sm">
                    <?php echo $inisial; ?>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">SISWA</span>
                    <span class="text-sm font-bold text-slate-800 leading-none"><?php echo htmlspecialchars($nama_user); ?></span>
                </div>
            </div>
            <span class="text-[16px] font-bold text-slate-800 uppercase tracking-widest mb-3">KOLOM <span id="col-display" class="text-indigo-500">1/10</span></span>
            <div class="bg-[#0f172a] text-white px-5 py-2.5 rounded-xl shadow-sm flex items-center gap-3">
                <span class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest hidden sm:block">WAKTU SISA</span>
                <span id="timer" class="text-2xl font-bold font-test leading-none">60</span>
            </div>
        </div>

        <div id="key-container" class="w-full grid grid-cols-5 gap-2 sm:gap-4"></div>

        <div class="h-2"></div> <div class="w-full flex flex-col items-start gap-4">
            <div id="soal-box" class="bg-white rounded-2xl py-6 px-10 shadow-sm border border-slate-100 flex flex-col items-center justify-center relative transition-all duration-200 w-full md:w-auto md:min-w-[280px]">
                <h1 id="soal-display" class="text-5xl font-test font-bold tracking-[0.15em] text-slate-800 uppercase ml-2 transition-colors">AJPK</h1>
            </div>

            <div id="input-container" class="w-full grid grid-cols-5 gap-2 sm:gap-4"></div>
        </div>
    </div>

    <div id="overlay" class="fixed inset-0 bg-[#F3F6F9] flex items-center justify-center z-[150] p-6 fade-in">
        <a href="dashboard_casis.php" class="absolute top-8 left-8 flex items-center gap-2 group transition-all">
            <div class="h-10 w-10 rounded-full bg-white shadow-sm border border-slate-200 flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest text-slate-400 group-hover:text-slate-900">Kembali</span>
        </a>

        <div id="menu-area" class="relative z-10 w-full max-w-md">
            <div class="text-center mb-12">
                <div class="inline-flex h-20 w-20 bg-indigo-600 rounded-[2rem] shadow-xl shadow-indigo-200 items-center justify-center text-white text-4xl font-black italic mb-6">M</div>
                <h2 class="text-4xl font-extrabold mb-2 text-slate-900 tracking-tight uppercase">Tes Kecermatan</h2>
                <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-[0.4em] italic">Manakarra Police Academy</p>
            </div>
            
            <div class="space-y-4">
                <button onclick="startSession(1)" class="group w-full bg-white p-5 rounded-[2rem] text-left hover:-translate-y-1 transition-all flex justify-between items-center shadow-sm border border-slate-100 hover:border-indigo-300">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-extrabold group-hover:bg-indigo-600 group-hover:text-white transition-all">01</div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-sm tracking-tight uppercase">Huruf Kontras</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Level Standard</p>
                        </div>
                    </div>
                </button>

                <button onclick="startSession(2)" class="group w-full bg-white p-5 rounded-[2rem] text-left hover:-translate-y-1 transition-all flex justify-between items-center shadow-sm border border-slate-100 hover:border-purple-300">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 font-extrabold group-hover:bg-purple-600 group-hover:text-white transition-all">02</div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-sm tracking-tight uppercase">Huruf Acak</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Level Medium</p>
                        </div>
                    </div>
                </button>

                <button onclick="startSession(3)" class="group w-full bg-white p-5 rounded-[2rem] text-left hover:-translate-y-1 transition-all flex justify-between items-center shadow-sm border border-slate-100 hover:border-rose-300">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600 font-extrabold group-hover:bg-rose-600 group-hover:text-white transition-all">03</div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-sm tracking-tight uppercase">Visual Mirip</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Level Hardcore</p>
                        </div>
                    </div>
                </button>
            </div>
        </div>

        <div id="transition-screen" class="hidden text-center relative z-[200]">
            <p id="countdown-text" class="text-[12rem] font-test font-black leading-none text-indigo-600 drop-shadow-xl">3</p>
            <p class="text-slate-500 font-bold uppercase tracking-[0.5em] -mt-6 italic">Mempersiapkan Kolom...</p>
        </div>
    </div>

    <div id="result-screen" class="fixed inset-0 bg-[#FBFBFE] hidden overflow-y-auto z-[100] p-6 md:p-12 fade-in">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-10">
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tighter italic uppercase">Evaluation Report</h1>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-[10px] mt-2">Casis: <?php echo htmlspecialchars($nama_user); ?></p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-5 hero-gradient rounded-[3rem] p-10 flex flex-col justify-center items-center text-center text-white shadow-2xl relative overflow-hidden">
                    <p class="text-indigo-100 text-[10px] font-bold uppercase tracking-[0.4em] mb-4 relative z-10">Final T-Score</p>
                    <p id="res-final-score" class="text-7xl font-test font-black leading-none mb-6 relative z-10">0.00</p>
                    <div id="res-status-msg" class="bg-white/20 backdrop-blur-md px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest relative z-10">0 / 500 BENAR</div>
                </div>

                <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="glass-card rounded-[2.5rem] p-6 text-center border-blue-100/30">
                        <p class="text-blue-600 text-[9px] font-bold uppercase mb-1">Kecepatan</p>
                        <p id="res-spd" class="text-3xl font-test font-bold text-blue-700">0</p>
                        <p id="grade-spd-mini" class="text-[8px] font-bold text-blue-400 uppercase mt-1">-</p>
                    </div>
                    <div class="glass-card rounded-[2.5rem] p-6 text-center border-emerald-100/30">
                        <p class="text-emerald-600 text-[9px] font-bold uppercase mb-1">Ketelitian</p>
                        <p id="res-acc" class="text-3xl font-test font-bold text-emerald-600">0%</p>
                        <p id="grade-acc-mini" class="text-[8px] font-bold text-emerald-400 uppercase mt-1">-</p>
                    </div>
                    <div class="glass-card rounded-[2.5rem] p-6 text-center border-purple-100/30">
                        <p class="text-purple-600 text-[9px] font-bold uppercase mb-1">Keajegan</p>
                        <p id="res-sta" class="text-3xl font-test font-bold text-purple-700">0</p>
                        <p id="grade-sta-mini" class="text-[8px] font-bold text-purple-400 uppercase mt-1">-</p>
                    </div>
                </div>

                <div class="md:col-span-12 glass-card rounded-[2.5rem] p-8 mt-4 border-slate-100 shadow-sm">
                    <h3 class="text-sm font-extrabold text-slate-900 mb-6 uppercase tracking-widest">RINCIAN TES, DESKRIPSI DAN SARAN :</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b border-slate-100">
                                <tr>
                                    <th class="pb-4 font-bold text-slate-400 uppercase text-[10px] tracking-widest">Indikator</th>
                                    <th class="pb-4 font-bold text-slate-400 uppercase text-[10px] tracking-widest text-right">Kategori</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr>
                                    <td class="py-4 text-sm font-bold text-slate-700">Kecepatan Kerja</td>
                                    <td id="desc-spd" class="py-4 text-sm font-extrabold text-blue-600 uppercase text-right">-</td>
                                </tr>
                                <tr>
                                    <td class="py-4 text-sm font-bold text-slate-700">Ketelitian Kerja</td>
                                    <td id="desc-acc" class="py-4 text-sm font-extrabold text-emerald-600 uppercase text-right">-</td>
                                </tr>
                                <tr>
                                    <td class="py-4 text-sm font-bold text-slate-700">Keajegan Kerja</td>
                                    <td id="desc-ajg" class="py-4 text-sm font-extrabold text-orange-500 uppercase text-right">-</td>
                                </tr>
                                <tr>
                                    <td class="py-4 text-sm font-bold text-slate-700">Ketahanan Kerja</td>
                                    <td id="desc-sta" class="py-4 text-sm font-extrabold text-purple-600 uppercase text-right">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="md:col-span-12 bg-white rounded-[3rem] p-8 sm:p-10 h-[500px] border border-slate-100 shadow-sm">
                    <canvas id="finalChart"></canvas>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-center mt-12 mb-20 gap-4">
                <button onclick="location.reload()" class="bg-indigo-600 text-white px-12 py-4 rounded-xl font-bold uppercase tracking-widest shadow-md hover:bg-slate-900 transition-all">Ulangi Tes</button>
                <a href="dashboard_casis.php" class="bg-white border border-slate-200 text-slate-700 px-12 py-4 rounded-xl font-bold uppercase tracking-widest text-center hover:bg-slate-50 transition-all">Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        let charPool = [], colResults = [], currentColumn = 0, totalCorrect = 0, totalAnswered = 0, totalWrong = 0;
        let timeLeft = 60, timerId = null, mapping = {}, missingLabel = "";
        let correctThisCol = 0, wrongThisCol = 0, selectedModule = 1;
        const targetPerKolom = 50;
        const maxColumns = 10;

        function startSession(p) {
            selectedModule = p;
            const sets = { 
                1: "ABCDEFGJKLPQRSTUXYZ".split(""), 
                2: "ABCDEFGHJKLMNPQRSTUVWXYZ".split(""), 
                3: "EFHTILMNWVXY".split("") 
            };
            charPool = sets[p];
            document.getElementById('menu-area').classList.add('hidden');
            startColumn();
        }

        function startColumn() {
            currentColumn++;
            if (currentColumn > 10) return finish();
            
            document.getElementById('overlay').classList.add('hidden');
            document.getElementById('transition-screen').classList.add('hidden');
            document.getElementById('app').classList.remove('hidden');
            document.getElementById('app').classList.add('flex'); // Enable flex layout
            
            correctThisCol = 0; wrongThisCol = 0; timeLeft = 60;

            document.getElementById('col-display').innerText = `${currentColumn}/10`;
            document.getElementById('timer').innerText = timeLeft;
            
            setupKeysAndInput();
            generateSoal();

            timerId = setInterval(() => {
                timeLeft--;
                document.getElementById('timer').innerText = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timerId);
                    colResults.push({ c: correctThisCol, w: wrongThisCol });
                    if(currentColumn < 10) runTransition(); else finish();
                }
            }, 1000);
        }

        function setupKeysAndInput() {
            const kCont = document.getElementById('key-container'), iCont = document.getElementById('input-container');
            kCont.innerHTML = ''; iCont.innerHTML = '';
            let shuffled = [...charPool].sort(() => 0.5 - Math.random()), selected = shuffled.slice(0, 5), labels = ['A','B','C','D','E'];
            
            labels.forEach((l, i) => {
                mapping[l] = selected[i];
                
                // UI Key Container Premium
                kCont.innerHTML += `
                    <div class="bg-white rounded-2xl py-4 sm:py-6 flex flex-col items-center justify-center shadow-sm border border-slate-100">\n                        <span class="text-[10px] sm:text-xs font-bold text-slate-400 mb-1">${l}</span>\n                        <span class="text-3xl sm:text-4xl font-bold font-test text-indigo-600">${selected[i]}</span>\n                    </div>`;
                
                // UI Input Container Premium
                iCont.innerHTML += `
                    <button onclick="press('${l}')" class="bg-white rounded-2xl py-5 sm:py-6 flex items-center justify-center shadow-sm border border-slate-100 text-3xl sm:text-4xl font-bold font-test text-slate-800 hover:border-indigo-500 hover:text-indigo-600 active:scale-[0.96] active:bg-indigo-50 transition-all outline-none">\n                        ${l}\n                    </button>`;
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
            const sBox = document.getElementById('soal-box');
            const sText = document.getElementById('soal-display');

            if (choice === missingLabel) {
                correctThisCol++; totalCorrect++;
                sBox.classList.remove('correct-hit', 'wrong-flash');
                void sBox.offsetWidth; // Trigger reflow
                sBox.classList.add('correct-hit');
            } else {
                wrongThisCol++; totalWrong++;
                sBox.classList.remove('correct-hit', 'wrong-flash');
                void sBox.offsetWidth;
                sBox.classList.add('wrong-flash');
            }
            generateSoal();
        }

        function runTransition() {
            document.getElementById('app').classList.add('hidden');
            document.getElementById('app').classList.remove('flex');
            document.getElementById('overlay').classList.remove('hidden');
            document.getElementById('transition-screen').classList.remove('hidden');
            
            let c = 3; document.getElementById('countdown-text').innerText = c;
            let inter = setInterval(() => {
                c--; document.getElementById('countdown-text').innerText = c;
                if (c <= 0) { clearInterval(inter); startColumn(); }
            }, 1000);
        }

        // ==============================================================
        // LOGIKA PENILAIAN PSIKODIAGNOSTIK (POLRI STANDARD) YANG DIPERBARUI
        // ==============================================================
        function finish() {
            document.getElementById('app').classList.add('hidden');
            document.getElementById('overlay').classList.add('hidden');
            document.getElementById('result-screen').classList.remove('hidden');

            const n_lajur = colResults.length;
            let arr_terjawab = [];
            let t_terjawab = 0;
            let t_benar = 0;

            colResults.forEach(l => {
                let terj = l.c + l.w;
                t_terjawab += terj;
                t_benar += l.c;
                arr_terjawab.push(terj);
            });

            // 1. KETEPATAN (Accuracy) 40%
            let tianker_score = (t_terjawab > 0) ? (t_benar / t_terjawab) * 100 : 0;

            // 2. KECEPATAN (Speed) 25%
            let targetTotal = n_lajur * targetPerKolom;
            let panker_score = (t_terjawab > 0) ? (t_terjawab / targetTotal) * 100 : 0;
            if (panker_score > 100) panker_score = 100;

            // 3. KEAJEGAN (Consistency / Kestabilan) 20%
            // (Tertinggi - Terendah) x 2.5
            let janker_score = 100;
            if (arr_terjawab.length > 1) {
                let maxAns = Math.max(...arr_terjawab);
                let minAns = Math.min(...arr_terjawab);
                let range = maxAns - minAns;
                janker_score = Math.max(0, 100 - (range * 2.5));
            }

            // 4. KETAHANAN (Endurance) 15%
            // Membandingkan performa Kolom Awal vs Kolom Terakhir
            let hanker_score = 100;
            if (arr_terjawab.length >= 2) {
                let startAns = arr_terjawab[0];
                let lastAns = arr_terjawab[arr_terjawab.length - 1];
                if (lastAns < startAns) {
                    hanker_score = Math.max(0, 100 - ((startAns - lastAns) * 3));
                }
            }

            // TOTAL KOMPOSIT 
            let final_komposit = (tianker_score * 0.40) + (panker_score * 0.25) + (janker_score * 0.20) + (hanker_score * 0.15);

            const getCat = (val) => {
                if(val >= 85) return "Sangat Tinggi";
                if(val >= 70) return "Tinggi";
                if(val >= 50) return "Sedang";
                if(val >= 30) return "Rendah";
                return "Sangat Rendah";
            };

            let gSpd = getCat(panker_score);
            let gAcc = getCat(tianker_score);
            let gAjg = getCat(janker_score);
            let gSta = getCat(hanker_score);

            // UPDATE UI HASIL
            document.getElementById('res-final-score').innerText = final_komposit.toFixed(2);
            document.getElementById('res-status-msg').innerText = t_benar + " / " + targetTotal + " BENAR";
            
            document.getElementById('res-spd').innerText = panker_score.toFixed(1);
            document.getElementById('grade-spd-mini').innerText = gSpd;
            
            document.getElementById('res-acc').innerText = tianker_score.toFixed(1) + "%";
            document.getElementById('grade-acc-mini').innerText = gAcc;
            
            document.getElementById('res-sta').innerText = janker_score.toFixed(1);
            document.getElementById('grade-sta-mini').innerText = gAjg;
            
            document.getElementById('desc-spd').innerText = gSpd;
            document.getElementById('desc-acc').innerText = gAcc;
            document.getElementById('desc-ajg').innerText = gAjg;
            document.getElementById('desc-sta').innerText = gSta;

            // PREPARE DATA FOR BACKEND
            let json_detail_lajur = [];
            colResults.forEach(l => { json_detail_lajur.push({terjawab: l.c + l.w, benar: l.c}); });

            const dataKirim = new URLSearchParams();
            dataKirim.append('total_benar', t_benar);
            dataKirim.append('ketelitian', gAcc);
            dataKirim.append('kecepatan', gSpd);
            dataKirim.append('keajegan', gAjg);
            dataKirim.append('ketahanan', gSta);
            dataKirim.append('skor_akhir', final_komposit.toFixed(2));
            dataKirim.append('detail_lajur', JSON.stringify(json_detail_lajur)); 
            dataKirim.append('paket', "Kecermatan - Modul " + selectedModule);
            
            fetch('simpan_hasil.php', { method: 'POST', body: dataKirim });

            renderChart(colResults);
        }

        // ==============================================================
        // GRAFIK PREMIUM (CROSSHAIR STYLE DARI DASHBOARD)
        // ==============================================================
        function renderChart(pts) {
            const dataTerjawab = pts.map(item => item.c + item.w);
            const dataBenar = pts.map(item => item.c);
            const dataSalah = pts.map(item => item.w);

            const ctx = document.getElementById('finalChart').getContext('2d');
            
            const crosshairPlugin = {
                id: 'crosshair',
                afterDraw: chart => {
                    if (chart.tooltip?._active && chart.tooltip._active.length) {
                        const activePoint = chart.tooltip._active[0];
                        const ctx = chart.ctx;
                        const x = activePoint.element.x;
                        const topY = chart.scales.y.top;
                        const bottomY = chart.scales.y.bottom;

                        ctx.save();
                        ctx.beginPath();
                        ctx.moveTo(x, topY);
                        ctx.lineTo(x, bottomY);
                        ctx.lineWidth = 1;
                        ctx.strokeStyle = '#94a3b8';
                        ctx.setLineDash([4, 4]);
                        ctx.stroke();
                        
                        const label = chart.data.labels[activePoint.index];
                        ctx.fillStyle = '#f8fafc';
                        ctx.fillRect(x - 12, bottomY, 24, 24);
                        ctx.strokeStyle = '#cbd5e1';
                        ctx.setLineDash([]);
                        ctx.strokeRect(x - 12, bottomY, 24, 24);
                        
                        ctx.fillStyle = '#475569';
                        ctx.font = 'bold 11px "Inter"';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(label, x, bottomY + 12);
                        ctx.restore();
                    }
                }
            };

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10'],
                    datasets: [
                        { label: 'Terjawab', data: dataTerjawab, borderColor: '#0ea5e9', backgroundColor: '#0ea5e9', borderWidth: 3, pointBackgroundColor: '#0ea5e9', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 8, tension: 0, fill: false },
                        { label: 'Benar', data: dataBenar, borderColor: '#10b981', backgroundColor: '#10b981', borderWidth: 3, pointBackgroundColor: '#10b981', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 8, tension: 0, fill: false },
                        { label: 'Salah', data: dataSalah, borderColor: '#f59e0b', backgroundColor: '#f59e0b', borderWidth: 3, pointBackgroundColor: '#f59e0b', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 8, tension: 0, fill: false }
                    ]
                },
                plugins: [crosshairPlugin],
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8, font: { family: "'Inter', sans-serif", size: 12, weight: '600' } } },
                        tooltip: { backgroundColor: '#ffffff', titleColor: '#0f172a', bodyColor: '#475569', borderColor: '#e2e8f0', borderWidth: 1, titleFont: { size: 14, weight: 'bold' }, bodyFont: { size: 13, weight: '600' }, padding: 12, cornerRadius: 8, displayColors: true, callbacks: { title: (ctx) => ctx[0].label } }
                    },
                    scales: { y: { beginAtZero: true, suggestedMax: 50, grid: { color: '#f1f5f9', borderDash: [5, 5] } }, x: { grid: { display: false } } }
                }
            });
        }
    </script>
</body>
</html>