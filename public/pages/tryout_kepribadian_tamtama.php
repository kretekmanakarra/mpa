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

    <script src="../../js/tryout_kepribadian_tamtama.js"></script>
</body>
</html>
