<?php  
// Cek apakah admin sudah login
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../../src/includes/config.php'; // Koneksi ke database

// Proses Tambah Kategori
if (isset($_POST['tambah_kategori'])) {
    $nama = $_POST['nama'];
    $ikon = $_POST['ikon'];
    $warna = $_POST['warna'];
    $link = $_POST['link'];

    $query = "INSERT INTO kategori (nama, ikon, warna, link) VALUES ('$nama', '$ikon', '$warna', '$link')";
    mysqli_query($conn, $query);
    header("Location: manage_categories.php"); // Redirect ke halaman yang sama
}

// Proses Hapus Kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM kategori WHERE id = $id";
    mysqli_query($conn, $query);
    header("Location: manage_categories.php"); // Redirect ke halaman yang sama
}

// Proses Edit Kategori
if (isset($_POST['edit_kategori'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $ikon = $_POST['ikon'];
    $warna = $_POST['warna'];
    $link = $_POST['link'];

    $query = "UPDATE kategori SET nama = '$nama', ikon = '$ikon', warna = '$warna', link = '$link' WHERE id = $id";
    mysqli_query($conn, $query);
    header("Location: manage_categories.php"); // Redirect ke halaman yang sama
}

// Ambil data kategori
$query = "SELECT id, nama, ikon, warna, link FROM kategori";
$result = mysqli_query($conn, $query);
$kategori = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Kelola Kategori</h2>

    <!-- Form Tambah Kategori -->
    <form method="POST" class="mb-4">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Ikon (Font Awesome)</label>
            <input type="text" name="ikon" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Warna</label>
            <input type="text" name="warna" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Link</label>
            <input type="text" name="link" class="form-control" required>
        </div>
        <button type="submit" name="tambah_kategori" class="btn btn-primary">Tambah Kategori</button>
    </form>

    <!-- Tabel Kategori -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Ikon</th>
                <th>Warna</th>
                <th>Link</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kategori as $k): ?>
                <tr>
                    <td><?php echo $k['id']; ?></td>
                    <td><?php echo $k['nama']; ?></td>
                    <td><?php echo $k['ikon']; ?></td>
                    <td><?php echo $k['warna']; ?></td>
                    <td><?php echo $k['link']; ?></td>
                    <td>
                        <a href="manage_categories.php?edit=<?php echo $k['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="manage_categories.php?hapus=<?php echo $k['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Form Edit Kategori (Tampilkan jika ada id kategori yang di-edit) -->
    <?php if (isset($_GET['edit'])): 
        $id = $_GET['edit'];
        $edit_query = "SELECT * FROM kategori WHERE id = $id";
        $edit_result = mysqli_query($conn, $edit_query);
        $edit_data = mysqli_fetch_assoc($edit_result);
    ?>
    <h3>Edit Kategori</h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" value="<?php echo $edit_data['nama']; ?>" required>
        </div>
        <div class="form-group">
            <label>Ikon (Font Awesome)</label>
            <input type="text" name="ikon" class="form-control" value="<?php echo $edit_data['ikon']; ?>" required>
        </div>
        <div class="form-group">
            <label>Warna</label>
            <input type="text" name="warna" class="form-control" value="<?php echo $edit_data['warna']; ?>" required>
        </div>
        <div class="form-group">
            <label>Link</label>
            <input type="text" name="link" class="form-control" value="<?php echo $edit_data['link']; ?>" required>
        </div>
        <button type="submit" name="edit_kategori" class="btn btn-success">Update Kategori</button>
    </form>
    <?php endif; ?>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
