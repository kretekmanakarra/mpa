<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['answers']) || !is_array($data['answers'])) {
        echo json_encode(['status' => 'error', 'message' => 'Data jawaban tidak valid']);
        exit;
    }

    $answers = array_filter($data['answers'], fn($value) => is_numeric($value));

    if (empty($answers)) {
        echo json_encode(['status' => 'error', 'message' => 'Tidak ada jawaban yang dikirim']);
        exit;
    }

    // Koneksi ke database
    $conn = new mysqli('localhost', 'root', '', 'cat_simulation');
    if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal']);
        exit;
    }

    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'User tidak login']);
        exit;
    }
    $userId = intval($_SESSION['user_id']);

    // Persiapkan query untuk menyimpan jawaban ke dalam tabel hasil_kepribadian
    $stmt = $conn->prepare("INSERT INTO tryout_kepribadian (id_user, id_soal, bobot_nilai) VALUES (?, ?, ?) 
        ON DUPLICATE KEY UPDATE bobot_nilai = VALUES(bobot_nilai)");

    foreach ($answers as $nomor => $jawaban) {
        // Karena array JavaScript mulai dari 0, tambahkan 1 untuk id_soal yang benar
        $nomor = intval($nomor) + 1;
        $jawaban = intval($jawaban);

        // Validasi jawaban (pastikan nilainya antara 1 sampai 5)
        if ($jawaban < 1 || $jawaban > 5) {
            echo json_encode(['status' => 'error', 'message' => 'Jawaban tidak valid']);
            exit;
        }

        // Ambil bobot nilai berdasarkan jawaban
        $bobotNilai = getBobotNilai($jawaban);

        // Simpan ke database
        $stmt->bind_param("iii", $userId, $nomor, $bobotNilai);
        $stmt->execute();
    }
    $stmt->close();

    // Hitung total skor berdasarkan bobot nilai
    $totalBobot = 0;
    foreach ($answers as $jawaban) {
        $totalBobot += getBobotNilai(intval($jawaban));
    }
    $totalSkor = count($answers) > 0 ? $totalBobot / count($answers) : 0;

    echo json_encode([
        'status' => 'success',
        'message' => 'Jawaban berhasil disimpan',
        'redirect' => 'tryout_angka_hilang/hilang.php' // Redirect ke halaman hasil keseluruhan
    ]);
    exit;
}

/**
 * Fungsi untuk mendapatkan bobot nilai berdasarkan jawaban.
 */
function getBobotNilai($jawaban) {
    $bobot = [
        1 => 5, // Jawaban 1 bobotnya 5
        2 => 4, // Jawaban 2 bobotnya 4
        3 => 3, // Jawaban 3 bobotnya 3
        4 => 2, // Jawaban 4 bobotnya 2
        5 => 1  // Jawaban 5 bobotnya 1
    ];
    return $bobot[$jawaban] ?? 0;
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Kecerdasan</title>
    <style>
        /* Reset & Basic Styling */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background-color: #e9e9e9; padding: 20px; }
        /* Navbar dengan flex container */
        .navbar {
            background-color: #fff;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .navbar .title { font-size: 1.5em; font-weight: bold; }
        .navbar .user-info { font-size: 2em; color: #333; }
        .back-button {
            text-decoration: none;
            color: #fff;
            background-color: #008000;
            padding: 10px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: inline-block;
        }
        /* Countdown Timer */
        #countdown { font-size: 4em; text-align: center; margin-bottom: 20px; }
        /* Kontainer Utama */
        .container-main {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 7px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            max-width: 700px;
            margin: 0 auto 40px auto;
        }
        #question-display { font-size: 2em; margin-bottom: 15px; }
        #option-display { margin-bottom: 40px; }
        .option { 
            display: block;
            width: 100%;
            margin: 8px 0;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: left;
            font-size: 1.2em;
        }
        .option:hover { background-color: #e0e0e0; }
        .selected-option { background-color: #008000; color: #fff; }
        .nav-buttons { display: flex; justify-content: space-between; }
        .nav-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #008000;
            color: #fff;
            transition: background-color 0.3s;
        }
        .nav-buttons button:disabled { background-color: #aaa; cursor: not-allowed; }
        /* Panel Nomor Soal */
        .container-right {
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: fixed;
            position: fixed;
            top: 100px;
            right: 20px;
        }
        .container-right h2 { text-align: center; margin-bottom: 10px; }
        .button-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 5px;
            margin-bottom: 15px;
        }
        .button-grid button {
            padding: 10px;
            background-color: #ffa500;
            border: none;
            border-radius: 5px;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .button-grid button:hover { background-color: #008000; }
        .footer-buttons {
            display: flex;
            justify-content: space-between;
        }
        .footer-buttons button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s;
        }
        #submit-button { background-color: gray; cursor: not-allowed; }
        #reset-button { background-color: orange; }
        /* Responsif untuk layar kecil */
    @media (max-width: 1200px) {
        body {
            padding: 10px;
        }

        .navbar {
            flex-direction: column;
            text-align: center;
            padding: 10px;
            gap: 10px;
        }

        .navbar .title {
            font-size: 1.2em;
        }

        .navbar .user-info {
            font-size: 1.5em;
        }

        .container-main {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
        }

        #countdown {
            font-size: 2em;
            margin-bottom: 15px;
        }

        #question-display {
            font-size: 1.5em;
        }

        .option {
            font-size: 1em;
            padding: 8px;
        }

        .container-right {
            position: static;
            max-width: 100%;
            margin: 20px auto;
        }

        .button-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .nav-buttons button {
            padding: 8px 15px;
            font-size: 0.9em;
        }
    }

    /* Responsif untuk layar sangat kecil (HP) */
    @media (max-width: 480px) {
        .button-grid {
            grid-template-columns: repeat(6, 1fr);
        }

        #question-display {
            font-size: 1.3em;
        }

        .option {
            font-size: 0.9em;
        }

        .footer-buttons button {
            padding: 8px 12px;
            font-size: 0.8em;
        }

        .back-button {
            padding: 8px 15px;
            font-size: 0.9em;
        }

        #countdown {
            font-size: 1.5em;
        }

        .nav-buttons {
            flex-direction: column;
            gap: 10px;
        }

        .nav-buttons button {
            width: 100%;
        }
    }

    /* Untuk layar ultra kecil (contoh: iPhone 5/SE) */
    @media (max-width: 320px) {
        .button-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        #question-display {
            font-size: 1.1em;
        }

        .option {
            font-size: 0.8em;
            padding: 6px;
        }
    }
</style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <h1>TRY OUT KEPRIBADIAN</h1>
        
    </div>

    <!-- Tombol Kembali -->
    <a href="tes_lainnya.php" class="back-button">Kembali</a>

    <!-- Countdown Timer -->
    <div class="countdown" id="countdown">60:00</div>

    <!-- Kontainer untuk Menampilkan Soal dan Opsi Jawaban -->
    <div class="container">
        <div class="container-main">
        <div id="kategori-display"></div>
            <p id="question-display">Pilih nomor untuk menampilkan soal</p>
            <div id="option-display">Opsi jawaban akan muncul di sini</div>

            <div class="nav-buttons">
                <button id="prev-button" onclick="soalSebelumnya()" disabled>Sebelumnya</button>
                <button id="next-button" onclick="soalSelanjutnya()" disabled>Selanjutnya</button>
            </div>
        </div>

        <!-- Kontainer Kanan (berisi tombol nomor 1-120) -->
        <div class="container-right">
            <h2>Tabel Nomor</h2>
            <div class="button-grid">
                <?php
                // Menampilkan tombol untuk nomor 1 - 120
                for ($i = 1; $i <= 120; $i++) {
                    echo "<button id='btn-$i' onclick=\"tampilkanSoal($i)\">$i</button>";
                }
                ?>
            </div>
            <div class="footer-buttons">
                <button id="submit-button" style="background-color: gray; cursor: not-allowed;" onclick="kirimJawaban()" disabled>Kirim Jawaban</button>
                <button id="reset-button" style="background-color: orange;" onclick="resetJawaban()">Reset Jawaban</button>
            </div>
        </div>
    </div>

    <script>
        // Array untuk menyimpan jawaban, indeks 0-119 untuk soal 1-120
        let selectedAnswers = new Array(120).fill(null);
        let totalTime = 60 * 60; // 60 menit dalam detik
        let currentQuestion = 1;
        // Label default, tidak lagi digunakan untuk menandai opsi karena urutan akan diacak
        const defaultLabels = ['A', 'B', 'C', 'D', 'E'];

        function updateSubmitButton() {
            const submitButton = document.getElementById('submit-button');
            if (selectedAnswers.some(answer => answer !== null)) {
                submitButton.style.backgroundColor = 'green';
                submitButton.style.cursor = 'pointer';
                submitButton.disabled = false;
            } else {
                submitButton.style.backgroundColor = 'gray';
                submitButton.style.cursor = 'not-allowed';
                submitButton.disabled = true;
            }
        }

        // Fungsi untuk mengacak array menggunakan algoritma Fisher-Yates
        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }

        function startCountdown() {
            const countdownElement = document.getElementById('countdown');
            const interval = setInterval(() => {
                let minutes = Math.floor(totalTime / 60);
                let seconds = totalTime % 60;
                countdownElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
                totalTime--;

                if (totalTime < 0) {
                    clearInterval(interval);
                    alert('Waktu habis! Jawaban Anda akan dikirim.');
                    kirimJawaban(); // Kirim jawaban otomatis jika waktu habis
                }
            }, 1000);
        }

        function tampilkanSoal(nomor) {
    fetch(`ambil_soal_psikologi_kepribadian_paket5.php?nomor=${nomor}`)
        .then(response => response.json())
        .then(data => {
            if (!data.error) {
                currentQuestion = nomor;

                // Tampilkan kategori soal
                document.getElementById('kategori-display').textContent = ` ${data.kategori}`;

                // Tampilkan pertanyaan
                document.getElementById('question-display').textContent = data.question;

                const optionsDisplay = document.getElementById('option-display');
                optionsDisplay.innerHTML = '';

                // Buat array objek opsi: { text, value }
                let opsi = data.options.map((option, index) => ({
                    text: option,
                    // Nilai yang tersimpan tetap berdasarkan posisi semula (index+1)
                    value: index + 1
                }));
                // Acak urutan opsi
                opsi = shuffleArray(opsi);

                // Tampilkan opsi yang sudah diacak
                opsi.forEach((opsiObj, index) => {
                    const optionElement = document.createElement('div');
                    optionElement.classList.add('option');
                    // Gunakan label default jika diinginkan, bisa juga dihilangkan
                    optionElement.textContent = `${defaultLabels[index]}. ${opsiObj.text}`;

                    // Tandai opsi jika sebelumnya sudah dipilih untuk soal ini
                    if (selectedAnswers[nomor - 1] === opsiObj.value) {
                        optionElement.style.backgroundColor = 'green';
                        optionElement.style.color = 'white';
                    } else {
                        optionElement.style.backgroundColor = '';
                        optionElement.style.color = '';
                    }

                    optionElement.onclick = () => {
                        // Hapus tanda warna pada semua opsi yang ditampilkan
                        const siblingOptions = optionElement.parentElement.children;
                        for (let i = 0; i < siblingOptions.length; i++) {
                            siblingOptions[i].style.backgroundColor = '';
                            siblingOptions[i].style.color = '';
                        }
                        // Tandai opsi yang diklik
                        optionElement.style.backgroundColor = 'green';
                        optionElement.style.color = 'white';
                        // Simpan jawaban berdasarkan nilai aslinya
                        pilihJawaban(nomor, opsiObj.value);
                    };

                    optionsDisplay.appendChild(optionElement);
                });

                // Atur status tombol navigasi
                document.getElementById('next-button').disabled = (nomor === 120);
                document.getElementById('prev-button').disabled = (nomor === 1);
            } else {
                // Tampilkan pesan error jika soal tidak ditemukan
                document.getElementById('kategori-display').textContent = '';
                document.getElementById('question-display').textContent = 'Soal tidak ditemukan.';
                document.getElementById('option-display').innerHTML = '';
            }
        });
}

        function soalSelanjutnya() {
            if (currentQuestion < 120) {
                tampilkanSoal(currentQuestion + 1);
            }
        }

        function soalSebelumnya() {
            if (currentQuestion > 1) {
                tampilkanSoal(currentQuestion - 1);
            }
        }

        function pilihJawaban(nomor, jawaban) {
            selectedAnswers[nomor - 1] = jawaban;
            document.getElementById(`btn-${nomor}`).style.backgroundColor = 'green';
            updateSubmitButton();
        }

        function kirimJawaban() {
            fetch('tryout_kepribadian.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ answers: selectedAnswers })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    
                    window.location.href = data.redirect; // Redirect ke halaman kepribadian
                } else {
                    alert('Gagal menyimpan jawaban: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function resetJawaban() {
            selectedAnswers.fill(null);
            for (let i = 1; i <= 120; i++) {
                document.getElementById(`btn-${i}`).style.backgroundColor = '';
            }
            updateSubmitButton();
        }

        startCountdown();
    </script>
</body>
</html>
