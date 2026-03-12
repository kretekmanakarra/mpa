<?php
session_start();

// 1. PROTEKSI HALAMAN & KONEKSI
if (!isset($_SESSION['user_id'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['action'])) {
        echo json_encode(['status' => 'error', 'message' => 'Sesi habis.']);
        exit;
    }
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'] ?? 'Peserta';
$userId   = $_SESSION['user_id'];
require_once 'config.php'; // Pastikan koneksi DB ada di sini atau gunakan mysqli di bawah

// Mengambil 50 soal secara acak
$query = mysqli_query($conn, "SELECT * FROM pengetahuan_kepolisian2 ORDER BY RAND() LIMIT 50");
$list_soal = [];

while ($row = mysqli_fetch_assoc($query)) {
    $soal_id = $row['id'];
    $query_opsi = mysqli_query($conn, "SELECT * FROM opsi_kepolisian2 WHERE soal_id = '$soal_id' ORDER BY RAND()");
    $options = [];
    while ($opsi = mysqli_fetch_assoc($query_opsi)) {
        $options[] = [
            "text" => $opsi['teks_opsi'],
            "is_correct" => (bool)$opsi['is_correct'],
            "rationale" => ($opsi['is_correct'] == 1) ? $row['penjelasan_benar'] : $row['penjelasan_salah']
        ];
    }
    $list_soal[] = [
        "pertanyaan" => $row['pertanyaan'],
        "petunjuk" => $row['petunjuk'],
        "options" => $options
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT Online | Manakarra Police Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #1e40af;
            --brand-dark: #0f172a;
            --brand-accent: #3b82f6;
            --success: #10b981;
            --danger: #ef4444;
            --bg-soft: #f8fafc;
        }

        body { 
            background-color: var(--bg-soft); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #334155;
            padding-top: 90px;
        }

        /* Navbar Profesional */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
        }
        .navbar-brand { font-weight: 800; color: var(--brand-primary); }
        .user-profile { display: flex; align-items: center; gap: 12px; padding: 5px 15px; background: #f1f5f9; border-radius: 50px; }
        .user-avatar { width: 32px; height: 32px; background: var(--brand-primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.75rem; }

        /* Quiz UI */
        .quiz-card { border: none; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); background: #fff; }
        .progress-container { height: 7px; background: #f1f5f9; border-radius: 10px; margin-bottom: 30px; overflow: hidden; }
        .progress-bar { background: linear-gradient(90deg, var(--brand-accent), var(--brand-primary)); transition: width 0.5s ease; }

        .option-box { 
            border: 2px solid #f1f5f9; 
            border-radius: 16px; 
            padding: 18px 22px; 
            margin-bottom: 12px; 
            cursor: pointer; 
            transition: all 0.2s ease;
            display: flex;
            align-items: flex-start;
        }
        .option-box:hover:not(.disabled) { border-color: var(--brand-accent); background: #fcfdfe; transform: translateX(4px); }
        .option-box.correct { border-color: var(--success) !important; background-color: #f0fdf4 !important; }
        .option-box.wrong { border-color: var(--danger) !important; background-color: #fef2f2 !important; }

        .nav-item { aspect-ratio: 1/1; border-radius: 12px; border: 2px solid #f1f5f9; display: flex; align-items: center; justify-content: center; font-weight: 700; cursor: pointer; transition: 0.2s; font-size: 0.85rem; background: white; }
        .nav-item.active { background: var(--brand-primary); color: white; border-color: var(--brand-primary); }
        .nav-item.answered { background: var(--success); color: white; border-color: var(--success); }

        #result-screen { display: none; animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

<nav class="navbar fixed-top">
    <div class="container d-flex justify-content-between">
        <a class="navbar-brand" href="#">🛡️ MANAKARRA <span class="text-dark">ACADEMY</span></a>
        <div class="user-profile">
            <div class="text-end">
                <div class="fw-bold" style="font-size: 0.85rem;"><?php echo htmlspecialchars($username); ?></div>
                <div class="text-muted" style="font-size: 0.65rem;">ID: <?php echo $userId; ?></div>
            </div>
            <div class="user-avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
        </div>
    </div>
</nav>

<div class="container quiz-container">
    <div id="quiz-interface" class="row g-4">
        <div class="col-lg-8">
            <div class="card quiz-card">
                <div class="card-body p-4 p-md-5">
                    <div class="progress-container"><div id="progress-bar" class="progress-bar" style="width: 0%;"></div></div>
                    
                    <div class="d-flex justify-content-between mb-4">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold">SOAL <span id="curr-num">1</span> / 50</span>
                        <div class="fw-bold text-muted small">⏱️ <span id="clock">00:00</span></div>
                    </div>

                    <h5 id="q-text" class="fw-bold mb-4" style="line-height: 1.6; font-size: 1.25rem;">Memuat...</h5>
                    <div id="options-list"></div>

                    <div class="mt-5 pt-4 border-top d-flex justify-content-between">
                        <button class="btn btn-light rounded-pill px-4 fw-bold" onclick="toggleHint()">💡 PETUNJUK</button>
                        <button id="btn-next" class="btn btn-primary rounded-pill px-5 py-2 fw-bold d-none" onclick="nextQuestion()">LANJUTKAN</button>
                    </div>
                    <div id="hint-box" class="alert alert-info border-0 mt-3 d-none"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card quiz-card p-4">
                <h6 class="fw-bold mb-3 text-muted small">NAVIGASI SOAL</h6>
                <div id="nav-grid" class="nav-grid d-grid" style="grid-template-columns: repeat(5, 1fr); gap: 8px;"></div>
                <hr>
                <div class="small fw-bold text-muted mb-2">PROGRES: <span id="perc-complete">0%</span></div>
            </div>
        </div>
    </div>

    <div id="result-screen" class="max-width-700 mx-auto">
        <div class="card quiz-card overflow-hidden">
            <div class="bg-primary p-5 text-center text-white">
                <h2 class="fw-800 mb-0"><?php echo htmlspecialchars($username); ?></h2>
                <p class="opacity-75 mb-0">Hasil Evaluasi CAT Kepolisian</p>
            </div>
            <div class="card-body p-5 text-center">
                <h1 class="display-1 fw-800 text-primary mb-0" id="final-score">0</h1>
                <p class="text-muted fw-bold mb-5">SKOR AKHIR</p>
                
                <div class="row mb-5">
                    <div class="col-4">
                        <h4 class="fw-bold text-success mb-0" id="stat-correct">0</h4>
                        <small class="text-muted fw-bold">BENAR</small>
                    </div>
                    <div class="col-4">
                        <h4 class="fw-bold text-danger mb-0" id="stat-wrong">0</h4>
                        <small class="text-muted fw-bold">SALAH</small>
                    </div>
                    <div class="col-4">
                        <h4 class="fw-bold text-dark mb-0" id="stat-time">00:00</h4>
                        <small class="text-muted fw-bold">DURASI</small>
                    </div>
                </div>

                <div id="result-msg" class="alert rounded-4 p-4 fw-bold mb-4"></div>
                <button class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow" onclick="location.reload()">ULANGI UJIAN</button>
            </div>
        </div>
    </div>
</div>

<script>
    const allQuestions = <?php echo json_encode($list_soal); ?>;
    let currentIdx = 0, score = 0, seconds = 0, timerInterval;
    let answeredQuestions = new Array(allQuestions.length).fill(false);

    function startTimer() {
        timerInterval = setInterval(() => {
            seconds++;
            let m = Math.floor(seconds / 60), s = seconds % 60;
            document.getElementById('clock').innerText = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        }, 1000);
    }

    function initNav() {
        const grid = document.getElementById('nav-grid');
        allQuestions.forEach((_, i) => {
            const item = document.createElement('div');
            item.className = 'nav-item';
            item.id = `nav-${i}`;
            item.innerText = i + 1;
            item.onclick = () => { if(answeredQuestions[i]) jumpToQuestion(i); };
            grid.appendChild(item);
        });
        updateNav();
    }

    function updateNav() {
        allQuestions.forEach((_, i) => {
            const item = document.getElementById(`nav-${i}`);
            item.classList.toggle('active', i === currentIdx);
            item.classList.toggle('answered', answeredQuestions[i]);
        });
        const completed = answeredQuestions.filter(x => x).length;
        document.getElementById('perc-complete').innerText = Math.round((completed/allQuestions.length)*100) + "%";
    }

    function loadQuestion() {
        const q = allQuestions[currentIdx];
        document.getElementById('curr-num').innerText = currentIdx + 1;
        document.getElementById('q-text').innerText = q.pertanyaan;
        document.getElementById('hint-box').innerText = q.petunjuk;
        document.getElementById('hint-box').classList.add('d-none');
        document.getElementById('btn-next').classList.add('d-none');
        document.getElementById('progress-bar').style.width = ((currentIdx + 1) / allQuestions.length * 100) + "%";

        const list = document.getElementById('options-list');
        list.innerHTML = '';

        q.options.forEach((opt, index) => {
            const div = document.createElement('div');
            div.className = 'option-box';
            div.innerHTML = `
                <span class="me-3 fw-bold text-primary">${String.fromCharCode(65 + index)}.</span>
                <div class="flex-grow-1">
                    <div class="status-label fw-800 small" style="display:none"></div>
                    <div class="fw-semibold">${opt.text}</div>
                    <div class="rationale-text small text-muted mt-2 border-top pt-2" style="display:none">${opt.rationale}</div>
                </div>`;
            div.onclick = () => handleAnswer(div, opt.is_correct);
            list.appendChild(div);
        });
        updateNav();
    }

    function handleAnswer(element, isCorrect) {
        if(answeredQuestions[currentIdx]) return;
        document.querySelectorAll('.option-box').forEach(opt => opt.classList.add('disabled'));

        const label = element.querySelector('.status-label');
        label.style.display = 'block';

        if (isCorrect) {
            element.classList.add('correct');
            label.innerText = "✓ BENAR";
            label.classList.add('text-success');
            score++;
        } else {
            element.classList.add('wrong');
            label.innerText = "✕ SALAH";
            label.classList.add('text-danger');
            document.querySelectorAll('.option-box').forEach((opt, idx) => {
                if (allQuestions[currentIdx].options[idx].is_correct) {
                    opt.classList.add('correct');
                    const lbl = opt.querySelector('.status-label');
                    lbl.innerText = "✓ JAWABAN SEHARUSNYA";
                    lbl.style.display = 'block';
                    lbl.classList.add('text-success');
                }
            });
        }
        
        element.querySelector('.rationale-text').style.display = 'block';
        answeredQuestions[currentIdx] = true;
        updateNav();
        document.getElementById('btn-next').classList.remove('d-none');
        if(currentIdx === allQuestions.length - 1) document.getElementById('btn-next').innerText = "LIHAT HASIL";
    }

    function nextQuestion() {
        if (currentIdx < allQuestions.length - 1) {
            currentIdx++;
            loadQuestion();
        } else {
            showResult();
        }
    }

    function showResult() {
        clearInterval(timerInterval);
        document.getElementById('quiz-interface').classList.add('d-none');
        document.getElementById('result-screen').style.display = 'block';

        const finalScoreVal = Math.round((score / allQuestions.length) * 100);
        document.getElementById('final-score').innerText = finalScoreVal;
        document.getElementById('stat-correct').innerText = score;
        document.getElementById('stat-wrong').innerText = allQuestions.length - score;
        document.getElementById('stat-time').innerText = document.getElementById('clock').innerText;

        const msgBox = document.getElementById('result-msg');
        if(finalScoreVal >= 75) {
            msgBox.className = "alert alert-success p-4 rounded-4 mb-4 fw-bold";
            msgBox.innerText = "SELAMAT! Anda memenuhi syarat ambang batas kelulusan.";
        } else {
            msgBox.className = "alert alert-danger p-4 rounded-4 mb-4 fw-bold";
            msgBox.innerText = "MAAF, Skor Anda masih di bawah ambang batas (75).";
        }
    }

    function jumpToQuestion(i) { currentIdx = i; loadQuestion(); }
    function toggleHint() { document.getElementById('hint-box').classList.toggle('d-none'); }

    window.onload = () => {
        initNav();
        loadQuestion();
        startTimer();
    };
</script>
</body>
</html>