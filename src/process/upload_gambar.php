<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login_user.php");
    exit();
}

// Koneksi ke database
$host = "localhost";
$user = "root";
$password = "";
$database = "cat_simulation";
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data gambar
$query = "SELECT * FROM images";
$result = $conn->query($query);
$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row;
}

// Proses upload gambar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    
    $sql = "INSERT INTO images (category, image_path) VALUES ('" . $_POST['category'] . "', '" . $target_file . "')";
    $conn->query($sql);
    header("Location: upload_gambar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Upload Gambar</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="category" class="form-label">Kategori:</label>
                <input type="text" class="form-control" name="category" required>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Pilih Gambar:</label>
                <input type="file" class="form-control" name="image" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>

        <div class="mt-5">
            <h4>Gambar yang Telah Diupload</h4>
            <div class="row">
                <?php foreach ($images as $image): ?>
                    <div class="col-md-4">
                        <div class="card">
                            <img class="card-img-top" src="<?php echo $image['image_path']; ?>" alt="<?php echo $image['category']; ?>">
                            <div class="card-body">
                                <p class="card-text">Kategori: <?php echo $image['category']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
