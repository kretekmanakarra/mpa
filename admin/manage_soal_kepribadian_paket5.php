<?php
require_once __DIR__ . "/../config.php"; // Koneksi ke database

// Tentukan jumlah soal per halaman
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil data soal dari database
$query = "SELECT * FROM soal_kepribadian_paket5 LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Hitung total soal di database
$total_query = "SELECT COUNT(*) as total FROM soal_kepribadian_paket5";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_soal = $total_row['total'];
$total_pages = ceil($total_soal / $limit);

// Hapus soal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'delete') {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM soal_kepribadian_paket5 WHERE id='$id'");
    header("Location: manage_soal_kepribadian_paket5.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Soal Kepribadian</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        .btn-custom {
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Manage Soal Kepribadian Paket 5</h2>
    
    <!-- Tombol Tambah Soal Baru -->
    <div class="text-right mb-4">
        <a href="tambah_soal_kepribadian.php" class="btn btn-primary btn-custom">Tambah Soal Baru</a>
        <a href="atur_soal_kepribadian.php" class="btn btn-secondary btn-custom">Kembali</a> <!-- Tombol Kembali -->
    </div>

    <!-- Daftar Soal -->
    <div class="card p-4">
        <table class="table table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Soal</th>
                    <th>Opsi A (Bobot)</th>
                    <th>Opsi B (Bobot)</th>
                    <th>Opsi C (Bobot)</th>
                    <th>Opsi D (Bobot)</th>
                    <th>Opsi E (Bobot)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['kategori']; ?></td>
                    <td><?php echo $row['soal']; ?></td>
                    <td><?php echo $row['opsi_a'] . " (" . $row['bobot_a'] . ")"; ?></td>
                    <td><?php echo $row['opsi_b'] . " (" . $row['bobot_b'] . ")"; ?></td>
                    <td><?php echo $row['opsi_c'] . " (" . $row['bobot_c'] . ")"; ?></td>
                    <td><?php echo $row['opsi_d'] . " (" . $row['bobot_d'] . ")"; ?></td>
                    <td><?php echo $row['opsi_e'] . " (" . $row['bobot_e'] . ")"; ?></td>
                    <td>
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-custom">Hapus</button>
                        </form>
                        <a href="edit_soal_kepribadian_paket5.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-custom">Edit</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>
</body>
</html>