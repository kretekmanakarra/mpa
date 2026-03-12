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

// Mengambil data kategori dari database
$sql = "SELECT * FROM kategori";
$result = $conn->query($sql);

// Proses untuk menambahkan kategori baru
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori_baru = $_POST['kategori_baru'];
    if (!empty($kategori_baru)) {
        $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $kategori_baru);
        $stmt->execute();
        $stmt->close();
        header("Location: manage_kategori.php");
        exit();
    }
}

// Proses untuk menghapus kategori
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM kategori WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_kategori.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Kategori</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
    <h2>Manage Kategori</h2>

    <!-- Form untuk menambah kategori baru -->
    <form method="POST" class="mb-3">
        <div class="input-group">
            <input type="text" name="kategori_baru" class="form-control" placeholder="Kategori baru" required>
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Tambah Kategori</button>
            </div>
        </div>
    </form>

    <!-- Daftar kategori -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nama_kategori']; ?></td>
                    <td>
                        <a href="manage_kategori.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>

</html>

<?php
$conn->close();
?>
