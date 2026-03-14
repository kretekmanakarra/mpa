<?php
require_once __DIR__ . "/../koneksi.php"; // Pastikan file koneksi ke database sudah benar

// Fungsi untuk menambah halaman baru
if (isset($_POST['tambah'])) {
    $nama_halaman = $_POST['nama_halaman'];
    $url_halaman = $_POST['url_halaman'];

    $query = "INSERT INTO halaman (nama_halaman, url_halaman) VALUES ('$nama_halaman', '$url_halaman')";
    mysqli_query($conn, $query);
    header("Location: settings.php");
    exit();
}

// Fungsi untuk mengedit halaman
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama_halaman = $_POST['nama_halaman'];
    $url_halaman = $_POST['url_halaman'];

    $query = "UPDATE halaman SET nama_halaman='$nama_halaman', url_halaman='$url_halaman' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: settings.php");
    exit();
}

// Fungsi untuk menghapus halaman
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM halaman WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: settings.php");
    exit();
}

// Ambil data halaman dari database
$query = "SELECT * FROM halaman";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Halaman</title>
    <link rel="stylesheet" href="style.css"> <!-- Tambahkan file CSS jika perlu -->
</head>
<body>
    <h2>Pengaturan Halaman</h2>

    <!-- Form Tambah Halaman -->
    <form action="settings.php" method="POST">
        <input type="text" name="nama_halaman" placeholder="Nama Halaman" required>
        <input type="text" name="url_halaman" placeholder="URL Halaman" required>
        <button type="submit" name="tambah">Tambah Halaman</button>
    </form>

    <hr>

    <!-- Tabel Daftar Halaman -->
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nama Halaman</th>
            <th>URL</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nama_halaman']; ?></td>
            <td><?php echo $row['url_halaman']; ?></td>
            <td>
                <a href="edit_halaman.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="settings.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus halaman ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
