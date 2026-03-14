<?php  
// Koneksi ke database
require_once __DIR__ . "/../config.php"; // Pastikan file ini berisi koneksi ke database

// Mulai session
session_start();

// Ambil ID pengguna dari session jika ada
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Pastikan koneksi ke database berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil skor dari database jika user_id ada
$query = "SELECT * FROM skor WHERE user_id = ?"; // Ganti dengan nama tabel yang sesuai
$stmt = $conn->prepare($query);

// Cek apakah statement berhasil disiapkan
if ($stmt === false) {
    die("Kesalahan dalam menyiapkan query: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Cek jika query berhasil
if (!$result) {
    die("Query gagal: " . $stmt->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pengguna</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 800px;
            margin-top: 50px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Skor Saya</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Skor</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td><?php echo $row['skor']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Belum ada skor yang dicatat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>

</body>

</html>

<?php
// Menutup koneksi database
$stmt->close(); // Menutup statement
$conn->close(); // Menutup koneksi
?>
