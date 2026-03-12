<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem CAT Premium - Pass Hand</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            --success-color: #00b894;
            --danger-color: #ff7675;
            --warning-color: #fdcb6e;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f3f7;
            margin: 0;
            color: #2d3436;
            overflow: hidden;
        }

        /* Header */
        .header {
            background: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .timer-box {
            background: var(--danger-color);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(255, 118, 117, 0.3);
        }

        /* Layout */
        .main-wrapper {
            display: grid;
            grid-template-columns: 1fr 350px;
            height: calc(100vh - 75px);
        }

        .content-area {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card-soal {
            background: white;
            width: 100%;
            max-width: 800px;
            padding: 60px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            text-align: center;
        }

        #question-text {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 50px;
            color: #2d3436;
        }

        .answer-group {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn-ans {
            flex: 1;
            max-width: 250px;
            padding: 20px;
            font-size: 1.3rem;
            font-weight: 700;
            border: 2px solid #dfe6e9;
            border-radius: 16px;
            background: white;
            cursor: pointer;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-ans:hover { transform: translateY(-5px); border-color: #2a5298; color: #2a5298; }
        .btn-ans.selected { background: var(--primary-gradient); color: white; border-color: transparent; box-shadow: 0 10px 20px rgba(42, 82, 152, 0.3); }

        /* Sidebar Navigation */
        .sidebar { background: white; border-left: 1px solid #f1f2f6; padding: 30px; }
        .grid-container { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; overflow-y: auto; height: 60vh; padding: 10px; }
        .box-num { aspect-ratio: 1/1; display: flex; align-items: center; justify-content: center; border: 1px solid #f1f2f6; border-radius: 10px; font-weight: 600; cursor: pointer; transition: 0.2s; background: #f9f9f9; }
        .box-num.active { background: #2a5298; color: white; transform: scale(1.1); }
        .box-num.done { background: var(--success-color); color: white; border-color: transparent; }

        /* PREMIUM RESULT MODAL */
        #resultModal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0; top: 0; width: 100%; height: 100%;
            background: rgba(45, 52, 54, 0.9);
            backdrop-filter: blur(10px);
            align-items: center; justify-content: center;
            animation: fadeIn 0.5s ease;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 500px;
            padding: 50px;
            border-radius: 35px;
            text-align: center;
            position: relative;
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        }

        .score-display {
            position: relative;
            display: inline-block;
            margin-bottom: 30px;
        }

        /* SVG Circle Progress */
        .circle-svg { width: 180px; height: 180px; transform: rotate(-90deg); }
        .circle-bg { fill: none; stroke: #eee; stroke-width: 12; }
        .circle-progress { fill: none; stroke: #2a5298; stroke-width: 12; stroke-linecap: round; stroke-dasharray: 502; stroke-dashoffset: 502; transition: stroke-dashoffset 2s ease-out; }

        .score-text {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem; font-weight: 800; color: #2d3436;
        }

        .stat-grid-premium {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 30px 0;
        }

        .stat-card {
            padding: 15px;
            border-radius: 20px;
            background: #f8f9fa;
            border: 1px solid #eee;
        }

        .stat-card.correct { border-bottom: 5px solid var(--success-color); }
        .stat-card.wrong { border-bottom: 5px solid var(--danger-color); }
        .stat-card.unanswered { border-bottom: 5px solid var(--warning-color); }

        .btn-premium {
            padding: 18px 30px;
            border-radius: 50px;
            border: none;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }

        .btn-retry { background: var(--primary-gradient); color: white; margin-bottom: 10px; box-shadow: 0 10px 20px rgba(42, 82, 152, 0.3); }
        .btn-exit { background: transparent; color: #636e72; text-decoration: underline; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

<div class="header">
    <div style="font-weight: 800; font-size: 1.5rem; color: #2a5298;">CAT <span style="font-weight:300">PREMIUM</span></div>
    <div class="timer-box" id="timerDisplay">60:00</div>
</div>

<div class="main-wrapper">
    <div class="content-area">
        <div class="card-soal">
            <span style="color: #a4b0be; letter-spacing: 2px; font-weight: 700;" id="qLabel">SOAL NO. 1</span>
            <div id="question-text">Memuat pertanyaan...</div>
            <div class="answer-group">
                <button class="btn-ans" onclick="inputJawaban(1)" id="btn-ya">YA</button>
                <button class="btn-ans" onclick="inputJawaban(2)" id="btn-tidak">TIDAK</button>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <h3 style="margin-top:0">Navigasi</h3>
        <div class="grid-container" id="numGrid"></div>
        <button class="btn-finish" style="width:100%; border-radius:15px; background:var(--primary-gradient)" onclick="confirmFinish()">SELESAI UJIAN</button>
    </div>
</div>

<div id="resultModal">
    <div class="modal-content">
        <h2 style="margin-bottom: 10px;">Analisis Hasil</h2>
        <p style="color: #636e72; margin-bottom: 30px;">Berikut adalah rangkuman performa ujian Anda</p>
        
        <div class="score-display">
            <svg class="circle-svg">
                <circle class="circle-bg" cx="90" cy="90" r="80"></circle>
                <circle class="circle-progress" id="progressCircle" cx="90" cy="90" r="80"></circle>
            </svg>
            <div class="score-text" id="res-skor">0</div>
        </div>

        <div class="stat-grid-premium">
            <div class="stat-card correct">
                <div style="font-size: 0.8rem; color: #636e72;">BENAR</div>
                <div id="res-benar" style="font-size: 1.4rem; font-weight: 700; color: var(--success-color);">0</div>
            </div>
            <div class="stat-card wrong">
                <div style="font-size: 0.8rem; color: #636e72;">SALAH</div>
                <div id="res-salah" style="font-size: 1.4rem; font-weight: 700; color: var(--danger-color);">0</div>
            </div>
            <div class="stat-card unanswered">
                <div style="font-size: 0.8rem; color: #636e72;">KOSONG</div>
                <div id="res-kosong" style="font-size: 1.4rem; font-weight: 700; color: var(--warning-color);">0</div>
            </div>
        </div>

        <button class="btn-premium btn-retry" onclick="ulangiTes()">ULANGI TES SEKARANG</button>
        <button onclick="location.href='kategori_polri.php'" 
                    class="btn-premium btn-retry">
                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali
            </button>
    </div>
</div>



<script>
    const TOTAL_SOAL = 60;
    let currentIdx = 1;
    let listJawaban = Array(TOTAL_SOAL).fill(null);
    let kunciJawaban = Array(TOTAL_SOAL).fill(1); 
    let sisaWaktu = 3600;
    let timerInterval;

    function buildGrid() {
        const grid = document.getElementById('numGrid');
        grid.innerHTML = '';
        for (let i = 1; i <= TOTAL_SOAL; i++) {
            const el = document.createElement('div');
            el.className = 'box-num';
            el.id = `nav-${i}`;
            el.textContent = i;
            el.onclick = () => loadSoal(i);
            grid.appendChild(el);
        }
    }

    function loadSoal(n) {
        currentIdx = n;
        document.getElementById('qLabel').textContent = `SOAL NO. ${n}`;
        document.querySelectorAll('.box-num').forEach(b => b.classList.remove('active'));
        document.getElementById(`nav-${n}`).classList.add('active');
        document.querySelectorAll('.btn-ans').forEach(b => b.classList.remove('selected'));

        fetch(`ambil_soal_psikologi_passhand.php?nomor=${n}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('question-text').textContent = data.question || "Apakah Anda merasa percaya diri hari ini?";
                if(data.key) kunciJawaban[n-1] = parseInt(data.key);
                if (listJawaban[n-1]) {
                    const btnId = listJawaban[n-1] === 1 ? 'btn-ya' : 'btn-tidak';
                    document.getElementById(btnId).classList.add('selected');
                }
            }).catch(() => {
                document.getElementById('question-text').textContent = "Pertanyaan contoh: Apakah Anda orang yang disiplin?";
            });
    }

    function inputJawaban(val) {
        if(document.getElementById('resultModal').style.display === 'flex') return;
        listJawaban[currentIdx-1] = val;
        document.getElementById(`nav-${currentIdx}`).classList.add('done');
        document.querySelectorAll('.btn-ans').forEach(b => b.classList.remove('selected'));
        const btnId = val === 1 ? 'btn-ya' : 'btn-tidak';
        document.getElementById(btnId).classList.add('selected');
        setTimeout(() => { if (currentIdx < TOTAL_SOAL) loadSoal(currentIdx + 1); }, 200);
    }

    function confirmFinish() {
        if(confirm("Selesaikan ujian secara permanen?")) hitungSkor();
    }

    function hitungSkor() {
        clearInterval(timerInterval);
        let benar = 0, salah = 0, kosong = 0;
        listJawaban.forEach((ans, idx) => {
            if (ans === null) kosong++;
            else if (ans === kunciJawaban[idx]) benar++;
            else salah++;
        });

        let skorAkhir = Math.round((benar / TOTAL_SOAL) * 200);

        // UI Updates
        document.getElementById('res-benar').textContent = benar;
        document.getElementById('res-salah').textContent = salah;
        document.getElementById('res-kosong').textContent = kosong;
        
        // Modal & Animasi Lingkaran
        document.getElementById('resultModal').style.display = 'flex';
        
        // Animasi angka skor
        let startVal = 0;
        let speed = 2000 / skorAkhir;
        let counter = setInterval(() => {
            if(startVal >= skorAkhir) clearInterval(counter);
            document.getElementById('res-skor').textContent = startVal;
            if(skorAkhir > 0) startVal++;
        }, speed);

        // Animasi lingkaran progres (stroke-dashoffset 502 adalah keliling lingkaran r=80)
        const offset = 502 - (502 * skorAkhir / 100);
        setTimeout(() => {
            document.getElementById('progressCircle').style.strokeDashoffset = offset;
        }, 100);
    }

    function ulangiTes() {
        listJawaban = Array(TOTAL_SOAL).fill(null);
        sisaWaktu = 3600;
        document.getElementById('resultModal').style.display = 'none';
        document.getElementById('progressCircle').style.strokeDashoffset = 502;
        buildGrid();
        loadSoal(1);
        startTimer();
    }

    function startTimer() {
        timerInterval = setInterval(() => {
            sisaWaktu--;
            let m = Math.floor(sisaWaktu / 60), s = sisaWaktu % 60;
            document.getElementById('timerDisplay').textContent = `${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
            if(sisaWaktu <= 0) { clearInterval(timerInterval); hitungSkor(); }
        }, 1000);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === "ArrowLeft") inputJawaban(1);
        if (e.key === "ArrowRight") inputJawaban(2);
    });

    buildGrid(); loadSoal(1); startTimer();
</script>
</body>
</html>