<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cat_simulation";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Menangani pengeditan soal
$soal = null;  // Inisialisasi variabel soal
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM soal_huruf_hilang WHERE id_soal = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $soal = $result->fetch_assoc();
    $stmt->close();
}

// Menangani penyimpanan perubahan soal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id_soal = $_POST['id_soal'];  // Ambil ID dari form input
    $soal_text = $_POST['soal'];
    $jawaban_a = $_POST['jawaban_a'];
    $jawaban_b = $_POST['jawaban_b'];
    $jawaban_c = $_POST['jawaban_c'];
    $jawaban_d = $_POST['jawaban_d'];
    $jawaban_e = $_POST['jawaban_e'];
    $jawaban_benar = $_POST['jawaban_benar'];
    $kelompok = $_POST['kelompok'];

    if (isset($_GET['edit'])) {
        $id = intval($_GET['edit']);
        // Menggunakan ID yang diedit untuk memperbarui soal
        $stmt = $conn->prepare("UPDATE soal_huruf_hilang SET id_soal = ?, soal = ?, jawaban_a = ?, jawaban_b = ?, jawaban_c = ?, jawaban_d = ?, jawaban_e = ?, jawaban_benar = ?, kelompok = ? WHERE id_soal = ?");
        $stmt->bind_param("issssssiii", $id_soal, $soal_text, $jawaban_a, $jawaban_b, $jawaban_c, $jawaban_d, $jawaban_e, $jawaban_benar, $kelompok, $id);
        $stmt->execute();
        $stmt->close();

        // Redirect setelah mengedit soal
        header('Location: manage_soal_huruf_hilang.php'); // Ganti dengan halaman yang sesuai setelah pengeditan
        exit;
    }
}

// Menutup koneksi
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah/Edit Soal Huruf Hilang</title>
</head>
<body>
    <h2>Tambah/Edit Soal Huruf Hilang</h2>

    <form action="tambah_edit_soal.php<?php echo isset($_GET['edit']) ? '?edit=' . $_GET['edit'] : ''; ?>" method="post">
        <label for="id_soal">ID Soal:</label><br>
        <input type="number" name="id_soal" value="<?php echo isset($soal) ? $soal['id_soal'] : ''; ?>" required><br>

        <label for="soal">Soal:</label><br>
        <input type="text" name="soal" value="<?php echo isset($soal) ? $soal['soal'] : ''; ?>" required><br>

        <label for="jawaban_a">Jawaban A:</label><br>
        <input type="text" name="jawaban_a" value="<?php echo isset($soal) ? $soal['jawaban_a'] : ''; ?>" required><br>

        <label for="jawaban_b">Jawaban B:</label><br>
        <input type="text" name="jawaban_b" value="<?php echo isset($soal) ? $soal['jawaban_b'] : ''; ?>" required><br>

        <label for="jawaban_c">Jawaban C:</label><br>
        <input type="text" name="jawaban_c" value="<?php echo isset($soal) ? $soal['jawaban_c'] : ''; ?>" required><br>

        <label for="jawaban_d">Jawaban D:</label><br>
        <input type="text" name="jawaban_d" value="<?php echo isset($soal) ? $soal['jawaban_d'] : ''; ?>" required><br>

        <label for="jawaban_e">Jawaban E:</label><br>
        <input type="text" name="jawaban_e" value="<?php echo isset($soal) ? $soal['jawaban_e'] : ''; ?>" required><br>

        <label for="jawaban_benar">Jawaban Benar:</label><br>
        <input type="text" name="jawaban_benar" value="<?php echo isset($soal) ? $soal['jawaban_benar'] : ''; ?>" required><br>

        <label for="kelompok">Kelompok:</label><br>
        <input type="number" name="kelompok" value="<?php echo isset($soal) ? $soal['kelompok'] : ''; ?>" required><br><br>

        <button type="submit" name="update">Kirim</button>
    </form>
</body>
</html>
