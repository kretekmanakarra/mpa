<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

if (isset($_GET['reset']) && $_GET['reset'] == 1) {
    $conn = new mysqli('localhost', 'root', '', 'cat_simulation');
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    $stmt = $conn->prepare("DELETE FROM hasil_passhand WHERE id_user = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header('Location: halaman_passhand.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'cat_simulation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM hasil_passhand WHERE id_user = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$hasil = [];
$totalBobot = 0;
$totalBenar = 0;
$totalSalah = 0;

while ($row = $result->fetch_assoc()) {
    $hasil[] = $row;
    $bobot = $row['bobot_nilai'];
    $totalBobot += $bobot;

    if ($bobot >= 3) {
        $totalBenar++;
    } else {
        $totalSalah++;
    }
}

$stmt->close();
$conn->close();

$totalSoal = count($hasil);
$totalSkor = ($totalSoal > 0) ? $totalBobot / $totalSoal : 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Passhand</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,rgb(255, 255, 255),rgb(255, 255, 255));
            color: #ffffff;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            max-width: 500px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
        }
        h1 {
            color:rgb(0, 0, 0);
            font-size: 26px;
            margin-bottom: 20px;
        }
        h2 {
            color: #f39c12;
            font-size: 26px;
            margin-bottom: 20px;
        }
        .card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 20px;
            margin: 10px 0;
            box-shadow: inset 3px 3px 8px rgba(255, 255, 255, 0.2), inset -3px -3px 8px rgba(0, 0, 0, 0.1);
        }
        .icon {
            font-size: 50px;
            margin-bottom: 10px;
            color: #f1c40f;
        }
        .score {
            font-size: 3.8em;
            font-weight: bold;
            color: #f1c40f;
        }
        .buttons {
            margin-top: 20px;
        }
        .btn {
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 24px;
            border-radius: 25px;
            transition: 0.3s ease;
            display: inline-block;
            margin: 10px;
        }
        .btn-home {
            background: #16a085;
            color: #ffffff;
            box-shadow: 0px 5px 10px rgba(22, 160, 133, 0.5);
        }
        .btn-reset {
            background: #e74c3c;
            color: #ffffff;
            box-shadow: 0px 5px 10px rgba(231, 76, 60, 0.5);
        }
        .btn:hover {
            transform: translateY(-3px);
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hasil Jawaban passhand</h1>
        <div class="card">
            <div class="icon"><i class="fas fa-trophy"></i></div>
            <h2>Total Skor</h2>
            <p class="score"><?php echo number_format($totalSkor, 2); ?></p>
        </div>
        <div class="buttons">
            <a href="dashboard_casis.php" class="btn btn-home">Kembali ke Beranda</a>
            <a href="?reset=1" class="btn btn-reset">Ulangi Tes</a>
        </div>
    </div>
</body>
</html>
