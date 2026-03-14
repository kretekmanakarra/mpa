<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Premium CAT - Wawasan Kebangsaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="tmlibrary/css/bootstrap/bootstrap.min.css">
    <link rel="icon" href="tmdesign/webicon.png">
    
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #7c3aed;
            --bg-body: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass: rgba(255, 255, 255, 0.95);
            --shadow-light: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-heavy: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            background: var(--bg-body);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .premium-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
            position: relative;
        }

        .premium-container::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
        }

        .premium-container::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
        }

        .main-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 32px;
            box-shadow: var(--shadow-heavy);
            padding: 50px;
            position: relative;
            overflow: hidden;
        }

        .main-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
        }

        .badge-step {
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: var(--primary-color);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-light);
        }

        .question-text {
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.4;
            margin-bottom: 40px;
            color: var(--text-main);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .options-grid {
            display: grid;
            gap: 20px;
        }

        .opt-item {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px 28px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: var(--shadow-light);
        }

        .opt-item:hover {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
            transform: translateY(-4px) scale(1.02);
            box-shadow: var(--shadow-medium);
        }

        .opt-item.selected {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-color: var(--primary-color);
            color: white;
            box-shadow: 0 15px 25px -5px rgba(79, 70, 229, 0.4);
            transform: translateY(-2px);
        }

        .opt-letter {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            color: var(--text-muted);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-weight: 800;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .selected .opt-letter {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-action {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 16px 36px;
            border-radius: 18px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-medium);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-action:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: var(--shadow-heavy);
            color: white;
        }

        .btn-action:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            box-shadow: none;
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .result-panel {
            margin-top: 40px;
            border-radius: 24px;
            padding: 30px;
            display: none;
            animation: slideUp 0.5s ease-out;
            box-shadow: var(--shadow-medium);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .back-btn {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            padding: 10px 16px;
            border-radius: 12px;
        }

        .back-btn:hover {
            color: var(--primary-color);
            background: rgba(79, 70, 229, 0.1);
            text-decoration: none;
            transform: translateX(-2px);
        }

        .progress-bar {
            height: 6px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 3px;
            margin-bottom: 20px;
        }

        .progress-container {
            width: 100%;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .premium-container {
                margin: 20px auto;
                padding: 0 15px;
            }
            .main-card {
                padding: 30px 20px;
            }
            .question-text {
                font-size: 1.3rem;
            }
            .opt-item {
                padding: 16px 20px;
            }
            .btn-action {
                padding: 12px 24px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div class="premium-container">
    <div class="header-section">
        <a href="pilih_mode_belajar.php" class="back-btn">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Dashboard
        </a>
        <h4 class="mb-0" style="font-weight: 800; letter-spacing: -1px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">CAT <span style="color: var(--primary-color);">MPA</span></h4>
    </div>

    <?php
    $conn = new mysqli("localhost", "root", "", "cat_simulation");
    if ($conn->connect_error) die("Connection failed");

    $sql = "SELECT * FROM soal_wawasan_kebangsaan_baru";
    $result = $conn->query($sql);
    $idx = isset($_GET['index']) ? (int)$_GET['index'] : 0;
    $total = $result->num_rows;

    if ($total > 0) {
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $row = $data[$idx];
        
        // Pemetaan kolom sesuai database Anda
        $soal = $row['soal'];
        $opsi = ["A" => $row['opsi_a'], "B" => $row['opsi_b'], "C" => $row['opsi_c'], "D" => $row['opsi_d']];
        $kunci = $row['jawaban'];
        $bahas = $row['pembahasan'];
    ?>

    <div class="main-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="badge-step">SOAL <?php echo $idx + 1; ?> / <?php echo $total; ?></span>
            <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Wawasan Kebangsaan</div>
        </div>

        <div class="progress-container mb-4">
            <div class="progress-bar" style="width: <?php echo (($idx + 1) / $total) * 100; ?>%;"></div>
        </div>

        <h2 class="question-text"><?php echo htmlentities($soal, ENT_QUOTES, 'UTF-8'); ?></h2>

        <div class="options-grid">
            <?php foreach ($opsi as $key => $val): ?>
            <div class="opt-item" onclick="selectMe('<?php echo $key; ?>', this)">
                <div class="opt-letter"><?php echo $key; ?></div>
                <span><?php echo htmlentities($val, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-5">
            <button id="checkBtn" class="btn btn-action" onclick="submitAns('<?php echo addslashes($kunci); ?>', '<?php echo htmlspecialchars(addslashes($bahas)); ?>')">
                Verifikasi Jawaban
            </button>
            
            <?php if ($idx < $total - 1): ?>
                <a href="?index=<?php echo $idx + 1; ?>" class="btn btn-action btn-outline">Selanjutnya</a>
            <?php else: ?>
                <a href="pilih_mode_belajar.php" class="btn btn-dark btn-action">Selesai</a>
            <?php endif; ?>
        </div>

        <div id="resPanel" class="result-panel">
            <h5 id="resStatus" class="font-weight-bold mb-3"></h5>
            <div id="resInfo" style="line-height: 1.7; font-size: 1rem;"></div>
        </div>
    </div>

    <?php 
    } else { echo "<div class='text-center p-5'>Belum ada data soal.</div>"; }
    $conn->close(); 
    ?>
</div>

<script>
    let picked = null;

    function selectMe(k, el) {
        document.querySelectorAll('.opt-item').forEach(i => i.classList.remove('selected'));
        el.classList.add('selected');
        picked = k;
    }

    function submitAns(kunci, info) {
        if (!picked) { alert("Pilih jawaban Anda lebih dulu!"); return; }

        const panel = document.getElementById('resPanel');
        const status = document.getElementById('resStatus');
        const detail = document.getElementById('resInfo');

        panel.style.display = 'block';
        if (picked.toLowerCase() === kunci.toLowerCase()) {
            status.innerHTML = "✨ Luar Biasa, Jawaban Benar!";
            panel.style.background = "linear-gradient(135deg, #f0fdf4, #dcfce7)";
            panel.style.color = "#166534";
            panel.style.border = "1px solid #bbf7d0";
        } else {
            status.innerHTML = "☝️ Kurang Tepat (Kunci: " + kunci.toUpperCase() + ")";
            panel.style.background = "linear-gradient(135deg, #fef2f2, #fee2e2)";
            panel.style.color = "#991b1b";
            panel.style.border = "1px solid #fecaca";
        }

        detail.innerHTML = "<strong>Pembahasan:</strong><br>" + info;
        document.querySelectorAll('.opt-item').forEach(i => i.onclick = null);
        document.getElementById('checkBtn').disabled = true;
    }
</script>

</body>
</html>