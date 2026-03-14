<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect ke halaman login jika user belum login
    exit;
}

$userId = intval($_SESSION['user_id']);

// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'cat_simulation');
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

// Fungsi untuk menghitung total skor dengan validasi kolom
function hitungTotalSkor($results, $kolom) {
    $total = 0;
    while ($row = $results->fetch_assoc()) {
        if (isset($row[$kolom])) { 
            $total += intval($row[$kolom]);
        }
    }
    return $total;
}

// Ambil hasil Passhand
$passhandResults = $conn->query("SELECT bobot_nilai FROM tryout_passhand WHERE id_user = $userId");
$totalPasshand = hitungTotalSkor($passhandResults, 'bobot_nilai');

// Ambil hasil Kecerdasan
$kecerdasanResults = $conn->query("SELECT bobot_nilai FROM tryout_kecerdasan WHERE id_user = $userId");
$totalKecerdasan = hitungTotalSkor($kecerdasanResults, 'bobot_nilai');

// Ambil hasil Kepribadian
$kepribadianResults = $conn->query("SELECT bobot_nilai FROM tryout_kepribadian WHERE id_user = $userId");
$totalKepribadian = hitungTotalSkor($kepribadianResults, 'bobot_nilai');

// Ambil hasil Huruf Hilang (Gunakan 'skor' bukan 'bobot_nilai')
$hurufHilangResults = $conn->query("SELECT skor FROM tryout_huruf_hilang WHERE id_user = $userId");
$totalHurufHilang = hitungTotalSkor($hurufHilangResults, 'skor');

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Keseluruhan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        table {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #008000;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .total-row {
            font-weight: bold;
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h1>Hasil Keseluruhan</h1>

    <table>
        <thead>
            <tr>
                <th>Jenis Tes</th>
                <th>Total Skor</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Passhand</td>
                <td><?= $totalPasshand ?></td>
            </tr>
            <tr>
                <td>Kecerdasan</td>
                <td><?= $totalKecerdasan ?></td>
            </tr>
            <tr>
                <td>Kepribadian</td>
                <td><?= $totalKepribadian ?></td>
            </tr>
            <tr>
                <td>Huruf Hilang</td>
                <td><?= $totalHurufHilang ?></td>
            </tr>
            <tr class="total-row">
                <td>Total Keseluruhan</td>
                <td><?= $totalPasshand + $totalKecerdasan + $totalKepribadian + $totalHurufHilang ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
