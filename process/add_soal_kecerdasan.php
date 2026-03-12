<?php
// Koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $soal = $_POST['soal'];
    $opsi_a = $_POST['opsi_a'];
    $opsi_b = $_POST['opsi_b'];
    $opsi_c = $_POST['opsi_c'];
    $opsi_d = $_POST['opsi_d'];
    $opsi_e = $_POST['opsi_e'];
    $jawaban = $_POST['jawaban'];

    // Simpan data ke database
    $sql = "INSERT INTO soal_kecerdasan (soal, opsi_a, opsi_b, opsi_c, opsi_d, opsi_e, jawaban) 
            VALUES ('$soal', '$opsi_a', '$opsi_b', '$opsi_c', '$opsi_d', '$opsi_e', '$jawaban')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Soal berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Soal Kecerdasan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Tambah Soal Kecerdasan</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="soal">Soal</label>
                <textarea class="form-control" id="soal" name="soal" required></textarea>
            </div>
            <div class="form-group">
                <label for="opsi_a">Opsi A</label>
                <input type="text" class="form-control" id="opsi_a" name="opsi_a" required>
            </div>
            <div class="form-group">
                <label for="opsi_b">Opsi B</label>
                <input type="text" class="form-control" id="opsi_b" name="opsi_b" required>
            </div>
            <div class="form-group">
                <label for="opsi_c">Opsi C</label>
                <input type="text" class="form-control" id="opsi_c" name="opsi_c" required>
            </div>
            <div class="form-group">
                <label for="opsi_d">Opsi D</label>
                <input type="text" class="form-control" id="opsi_d" name="opsi_d" required>
            </div>
            <div class="form-group">
                <label for="opsi_e">Opsi E</label>
                <input type="text" class="form-control" id="opsi_e" name="opsi_e" required>
            </div>
            <div class="form-group">
                <label for="jawaban">Jawaban Benar (A/B/C/D/E)</label>
                <input type="text" class="form-control" id="jawaban" name="jawaban" required maxlength="1">
            </div>
            <button type="submit" class="btn btn-primary">Tambah Soal</button>
            <a href="manage_soal_kecerdasan.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>