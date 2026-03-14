<?php
require_once __DIR__ . "/../config.php"; // Pastikan koneksi database tersedia

// Handle Tambah Paket
if (isset($_POST['tambah'])) {
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $query = "INSERT INTO paket (nama_paket, deskripsi) VALUES ('$nama_paket', '$deskripsi')";
    mysqli_query($conn, $query);
    header("Location: kontrol_paket.php");
}

// Handle Hapus Paket
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM paket WHERE id=$id");
    header("Location: kontrol_paket.php");
}

// Handle Edit Paket
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $query = "UPDATE paket SET nama_paket='$nama_paket', deskripsi='$deskripsi' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: kontrol_paket.php");
}

// Ambil data paket
$data_paket = mysqli_query($conn, "SELECT * FROM paket");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrol Paket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="container mx-auto">
        <h1 class="text-3xl font-bold text-center mb-6">Kelola Paket</h1>
        
        <form method="POST" class="mb-6">
            <input type="text" name="nama_paket" placeholder="Nama Paket" class="p-2 border rounded">
            <input type="text" name="deskripsi" placeholder="Deskripsi" class="p-2 border rounded">
            <button type="submit" name="tambah" class="bg-green-500 text-white px-4 py-2 rounded">Tambah Paket</button>
        </form>
        
        <table class="w-full bg-white shadow-md rounded">
            <thead>
                <tr>
                    <th class="p-2">Nama Paket</th>
                    <th class="p-2">Deskripsi</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($data_paket)) : ?>
                <tr>
                    <td class="p-2"><?php echo $row['nama_paket']; ?></td>
                    <td class="p-2"><?php echo $row['deskripsi']; ?></td>
                    <td class="p-2">
                        <a href="kontrol_paket.php?hapus=<?php echo $row['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded">Hapus</a>
                        <a href="edit_paket.php?id=<?php echo $row['id']; ?>" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
