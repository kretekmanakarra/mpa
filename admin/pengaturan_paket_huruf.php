<?php // Koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';
$koneksi = new mysqli($host, $user, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Tambah Paket
if (isset($_POST['add'])) {
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['halaman'];

    $query = "INSERT INTO huruf(nama_paket, deskripsi, link) VALUES ('$nama_paket', '$deskripsi', '$link')";
    if ($koneksi->query($query) === TRUE) {
        echo "Paket berhasil ditambahkan!";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}

// Edit Paket
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['halaman'];

    $query = "UPDATE huruf SET nama_paket='$nama_paket', deskripsi='$deskripsi', link='$link' WHERE id=$id";
    if ($koneksi->query($query) === TRUE) {
        echo "Paket berhasil diupdate!";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}

// Hapus Paket
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM huruf WHERE id=$id";
    if ($koneksi->query($query)) {
        echo "Paket berhasil dihapus!";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}

// Ambil data paket dari database
$query = "SELECT * FROM huruf";
$result = $koneksi->query($query);
$packages = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $packages[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Paket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="container mx-auto">
        <button onclick="location.href='paket_kecermatan.php'"
                class="bg-blue-600 text-white py-2 px-6 rounded-lg shadow-md hover:bg-blue-800 transition duration-300">
                &#8592; Kembali
        </button>

        <creattie-embed
 src="https://d1jj76g3lut4fe.cloudfront.net/saved_colors/114483/mUmdooWoDwQk1cRs.json"
 delay="1"
 speed="100"
 frame_rate="30"
 trigger="loop"
 style="width:200px;background-color: ">
</creattie-embed>
<script src="https://creattie.com/js/embed.js?id=3f6954fde297cd31b441" defer></script>


        <h1 class="text-3xl font-bold text-center mb-6">Pengaturan Paket Huruf Hilang</h1>

        <!-- Form Tambah/Edit Paket -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
            <h2 class="text-2xl font-semibold mb-4">Tambah/Edit Paket</h2>
            <form method="POST" action="">
                <input type="hidden" name="id" id="packageId">
                <div class="mb-4">
                    <label for="nama_paket" class="block text-gray-700">Nama Paket</label>
                    <input type="text" name="nama_paket" id="nama_paket" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label for="deskripsi" class="block text-gray-700">Deskripsi Paket</label>
                    <textarea name="deskripsi" id="deskripsi" class="w-full px-4 py-2 border rounded-lg"></textarea>
                </div>
                <div class="mb-4">
                    <label for="halaman" class="block text-gray-700">Pilih Halaman</label>
                    <select name="halaman" id="halaman" class="w-full px-4 py-2 border rounded-lg">
                        <option value="mulai_huruf_hilang_paket.php">PAKET 1</option>
                        <option value="mulai_huruf_hilang_paket2.php">PAKET 2</option>
                        <option value="mulai_huruf_hilang_paket3.php">PAKET 3</option>
                        <option value="mulai_huruf_hilang_paket4.php">PAKET 4</option>
                        <option value="mulai_huruf_hilang_paket5.php">PAKET 5</option>
                    </select>
                </div>
                <button type="submit" name="add" id="saveButton" class="bg-green-500 text-white px-4 py-2 rounded-lg">Simpan Paket</button>
                <button type="submit" name="update" id="updateButton" class="bg-yellow-500 text-white px-4 py-2 rounded-lg" style="display: none;">Update Paket</button>
            </form>
        </div>

        <!-- Daftar Paket -->
        <div id="packageList" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($packages as $package): ?>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center mb-4">
                    <h2 class="text-2xl font-semibold mb-2"><?= $package['nama_paket'] ?></h2>
                    <p class="text-gray-600 mb-4"><?= $package['deskripsi'] ?></p>
                    <p class="text-gray-600 mb-4">Halaman: <?= $package['link'] ?></p>
                    <button onclick="editPackage(<?= $package['id'] ?>, '<?= $package['nama_paket'] ?>', '<?= $package['deskripsi'] ?>', '<?= $package['link'] ?>')" class="bg-yellow-500 text-white px-4 py-2 rounded-lg mr-2">Edit</button>
                    <a href="?delete=<?= $package['id'] ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg">Hapus</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function editPackage(id, nama, deskripsi, link) {
            document.getElementById('packageId').value = id;
            document.getElementById('nama_paket').value = nama;
            document.getElementById('deskripsi').value = deskripsi;
            document.getElementById('halaman').value = link;

            document.getElementById('saveButton').style.display = 'none';
            document.getElementById('updateButton').style.display = 'inline-block';
        }
    </script>
</body>
</html>
