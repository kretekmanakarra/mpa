<?php
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk melihat hasil jawaban.");
}

$userId = $_SESSION['user_id'];

// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'cat_simulation');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil semua soal dari tabel soal_pengetahuan_umum
$sqlSoal = "SELECT id, soal, opsi_a, opsi_b, opsi_c, opsi_d, jawaban, pembahasan FROM soal_bahasa_indonesia ORDER BY id ASC";
$resultSoal = $conn->query($sqlSoal);
if (!$resultSoal) {
    die("Query soal gagal: " . $conn->error);
}
$soalList = [];
if ($resultSoal->num_rows > 0) {
    while ($row = $resultSoal->fetch_assoc()) {
        $soalList[$row['id']] = $row;
    }
}

// Ambil hasil jawaban pengguna dari tabel hasil_pengetahuan_umum
$sqlJawaban = "SELECT id_soal, jawaban_user FROM hasil_bahasa_indonesia WHERE id_user = ?";
$stmt = $conn->prepare($sqlJawaban);
if (!$stmt) {
    die("Prepare statement gagal: " . $conn->error);
}
$stmt->bind_param("i", $userId);
$stmt->execute();
$resultJawaban = $stmt->get_result();
$userJawaban = [];
if ($resultJawaban->num_rows > 0) {
    while ($row = $resultJawaban->fetch_assoc()) {
        $userJawaban[$row['id_soal']] = $row['jawaban_user'];
    }
}
$stmt->close();
$conn->close();

// Pagination: Menampilkan 10 soal per halaman
$perPage = 5;
$totalSoal = count($soalList);
$totalPages = ceil($totalSoal / $perPage);
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) { $page = 1; }
if ($page > $totalPages) { $page = $totalPages; }
$start = ($page - 1) * $perPage;

// Mengambil soal untuk halaman saat ini
$soalPage = array_slice($soalList, $start, $perPage, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Jawaban</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 {
            color: #4b0082;
            font-size: 26px;
            margin-bottom: 20px;
        }
        .question-card {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }
        .question-card:hover {
            transform: scale(1.02);
        }
        .question-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .options div {
            padding: 10px;
            border-radius: 5px;
            margin: 5px 0;
            text-align: left;
            background: #eaeaea;
        }
        .benar-jawaban {
            background: #c3e6cb !important;
            font-weight: bold;
        }
        .status {
            margin-top: 10px;
            font-weight: bold;
            padding: 8px;
            border-radius: 5px;
            color: white;
        }
        .benar {
            background: #28a745;
        }
        .salah {
            background: #dc3545;
        }
        .pagination {
            margin-top: 20px;
        }
        .pagination a {
            display: inline-block;
            padding: 8px 12px;
            margin: 5px;
            text-decoration: none;
            background: #4b0082;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }
        .pagination a:hover {
            background: #3a0066;
        }
        .back-button {
            display: inline-block;
            padding: 10px 15px;
            background: #ff4b5c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }
        .back-button:hover {
            background: #c4002b;
        }
    </style>
</head>
<body>
<div class="container">
    <a href="hasil_jawaban_bahasa_indonesia.php" class="back-button"><i class="fas fa-arrow-left"></i> Kembali</a>

    <h1>Review Jawaban</h1>
    <?php foreach ($soalPage as $id => $soal): ?>
        <div class="question-card">
    <div class="question-title">Soal <?= $id; ?>: <?= htmlspecialchars($soal['soal']); ?></div>
    <div class="options">
        <?php 
        $opsi = ['A' => $soal['opsi_a'], 'B' => $soal['opsi_b'], 'C' => $soal['opsi_c'], 'D' => $soal['opsi_d']];
        foreach ($opsi as $key => $value): ?>
            <div class="<?= ($key == $soal['jawaban']) ? 'benar-jawaban' : ''; ?>">
                <?= $key; ?>. <?= htmlspecialchars($value); ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div><strong>Jawaban Anda:</strong> <?= isset($userJawaban[$id]) ? $userJawaban[$id] : '<em>Belum dijawab</em>'; ?></div>
    <div class="status <?= (isset($userJawaban[$id]) && strtoupper($userJawaban[$id]) == strtoupper($soal['jawaban'])) ? 'benar' : 'salah'; ?>">
        <?= isset($userJawaban[$id]) ? ((strtoupper($userJawaban[$id]) == strtoupper($soal['jawaban'])) ? 'Benar' : 'Salah') : 'Belum dijawab'; ?>
    </div>
    <!-- Menambahkan Pembahasan -->
    <div class="pembahasan" style="margin-top: 20px;">
        <strong>Pembahasan:</strong>
        <p><?= nl2br(htmlspecialchars($soal['pembahasan'])); ?></p>
    </div>
</div>

    <?php endforeach; ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i; ?>" class="<?= ($i == $page) ? 'active' : ''; ?>"> <?= $i; ?> </a>
        <?php endfor; ?>
    </div>
    
</div>
</body>
</html>