<!DOCTYPE html>
<html lang="in">
<head>
    <meta charset="UTF-8">
    <title>PSIKOLOGI KECERDASAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="tmlibrary/css/bootstrap/bootstrap.min.css">
    <link rel="icon" href="tmdesign/webicon.png">
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Arial', sans-serif;
            color: #333;
            transition: background-color 0.5s;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 2.5rem;
            color: #007bff;
            text-shadow: 1px 1px 3px rgba(0, 123, 255, 0.3);
        }
        .question-box {
            background-color: #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .question-box:hover {
            transform: scale(1.02);
        }
        .option {
            background-color: #007bff;
            color: #ffffff;
            border-radius: 8px;
            padding: 15px;
            margin: 10px 0;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }
        .option:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        .selected {
            background-color: #0056b3;
        }
        .btn-custom {
            background-color: #28a745;
            color: #ffffff;
            border-radius: 20px;
            padding: 10px 20px;
            transition: background-color 0.3s, transform 0.3s;
            margin: 5px;
        }
        .btn-custom:hover {
            background-color: #218838;
            transform: scale(1.05);
        }
        .result-box {
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            display: none;
            margin-top: 20px;
        }
        .back-button {
            position: absolute;
            top: 120px;
            left: 10px;
            padding: 10px 20px;
            background-color: #008000;
            color: white;
            text-decoration: none;
            font-size: 16px;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #ff382e;
        }
        @media (max-width: 576px) {
            .header h1 {
                font-size: 1.8rem;
            }
            .question-box, .option {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PSIKOLOGI KECERDASAN</h1>
            <!-- Tombol Kembali -->
        <a href="pilih_mode_belajar.php" class="back-button">Kembali</a>
        </div>

        <?php
        // Koneksi ke database
        $conn = new mysqli("localhost", "root", "", "cat_simulation");

        // Memeriksa koneksi
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        // Mengambil semua soal dari tabel soal_psikologi_kecerdasan_baru
        $sql = "SELECT * FROM soal_psikologi_kecerdasan_baru";
        $result = $conn->query($sql);

        // Menginisialisasi variabel untuk menyimpan soal yang ditampilkan
        $current_question_index = isset($_GET['index']) ? (int)$_GET['index'] : 0;
        $total_questions = $result->num_rows;

        if ($total_questions > 0) {
            // Mengambil semua soal dan menyimpannya dalam array
            $questions = [];
            while ($row = $result->fetch_assoc()) {
                $questions[] = $row;
            }

            // Mengambil soal berdasarkan index saat ini
            if ($current_question_index < $total_questions) {
                $soal = $questions[$current_question_index];
            } else {
                echo "<p>Soal tidak ditemukan.</p>";
                exit;
            }
        ?>

        <div class="question-box">
            <strong>Soal Nomor <?php echo $current_question_index + 1; ?>/<?php echo $total_questions; ?>.</strong>
            <p><?php echo htmlentities($soal['soal'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php if (!empty($soal['gambar'])): ?>
                <img src="<?php echo htmlentities($soal['gambar'], ENT_QUOTES, 'UTF-8'); ?>" alt="Gambar Soal" style="max-width: 100%; height: auto; border-radius: 10px;">
            <?php endif; ?>
        </div>
        
        <div>
            <em>Pilih jawaban berikut :</em>
            <?php
            $options = [
                "A" => htmlentities($soal['jawaban_a'], ENT_QUOTES, 'UTF-8'),
                "B" => htmlentities($soal['jawaban_b'], ENT_QUOTES, 'UTF-8'),
                "C" => htmlentities($soal['jawaban_c'], ENT_QUOTES, 'UTF-8'),
                "D" => htmlentities($soal['jawaban_d'], ENT_QUOTES, 'UTF-8')
            ];

            foreach ($options as $key => $value) {
                echo '<div class="option" onclick="selectOption(\'' . $key . '\', this)">';
                echo '<strong>' . $key . ':</strong> ' . $value . '</div>';
            }
            ?>
        </div>

        <div class="text-center mt-3">
            <button id="submitAnswer" class="btn btn-custom" onclick="showAnswer('<?php echo $soal['jawaban_benar']; ?>', '<?php echo htmlentities($soal['penjelasan'], ENT_QUOTES, 'UTF-8'); ?>')">Simpan Jawaban</button>
            <?php if ($current_question_index < $total_questions - 1): ?>
                <a href="?index=<?php echo $current_question_index + 1; ?>" class="btn btn-custom">Soal Selanjutnya</a>
            <?php else: ?>
                <button class="btn btn-custom" disabled>Soal Selanjutnya</button>
            <?php endif; ?>
        </div>

        <div class="result-box" id="resultBox">
            <strong>Hasil Jawaban:</strong> <span id="result"></span>
            <p id="explanation"></p>
        </div>

        <?php
        } else {
            echo "<p>Tidak ada soal yang tersedia.</p>";
        }
        $conn->close();
        ?>
    </div>

    <script src="tmlibrary/js/bootstrap/bootstrap.bundle.min.js"></script>
    <script>
        let selectedOption = null;

        function selectOption(optionKey, element) {
            const options = document.querySelectorAll('.option');
            options.forEach(opt => {
                opt.classList.remove('selected');
            });
            element.classList.add('selected');
            selectedOption = optionKey;
        }

        function showAnswer(correctAnswer, explanation) {
            const resultBox = document.getElementById('resultBox');
            const resultText = document.getElementById('result');
            const explanationText = document.getElementById('explanation');

            if (selectedOption) {
                resultText.innerHTML = selectedOption === correctAnswer ? 'Jawaban Anda Benar!' : 'Jawaban Anda Salah!';
                explanationText.innerHTML = explanation;
                resultBox.style.display = 'block';
                document.querySelectorAll('.option').forEach(opt => {
                    opt.onclick = null; // Disable further clicks
                });
                document.getElementById('submitAnswer').disabled = true; // Disable the submit button
            } else {
                alert("Silakan pilih jawaban terlebih dahulu.");
            }
        }
    </script>
</body>
</html>
