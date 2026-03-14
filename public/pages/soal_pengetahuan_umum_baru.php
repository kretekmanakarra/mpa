<?php
require_once __DIR__ . "/../config.php";

// Set jumlah soal per halaman
$limit = 10;

// Mengambil nomor halaman dari URL, jika tidak ada default ke halaman 1
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Menghitung offset (berapa data yang dilewati)
$offset = ($page - 1) * $limit;

// Mengambil jumlah total soal
$total_soal_sql = "SELECT COUNT(*) as total FROM soal_pengetahuan_umum_baru";
$total_soal_result = $conn->query($total_soal_sql);
$total_soal = $total_soal_result->fetch_assoc()['total'];

// Menghitung jumlah halaman
$total_pages = ceil($total_soal / $limit);

// Mengambil soal yang sesuai dengan halaman saat ini
$sql = "SELECT * FROM soal_pengetahuan_umum_baru LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Soal Pengetahuan Umum</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2>Soal Mode Belajar Pengetahuan Umum</h2>

        <!-- Tabel untuk menampilkan soal -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Soal</th>
                    <th>Jawaban A</th>
                    <th>Jawaban B</th>
                    <th>Jawaban C</th>
                    <th>Jawaban D</th>
                    <th>Jawaban Benar</th>
                    <th>Penjelasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['soal']; ?></td>
                            <td><?php echo $row['jawaban_a']; ?></td>
                            <td><?php echo $row['jawaban_b']; ?></td>
                            <td><?php echo $row['jawaban_c']; ?></td>
                            <td><?php echo $row['jawaban_d']; ?></td>
                            <td><?php echo $row['jawaban_benar']; ?></td>
                            <td><?php echo $row['pembahasan']; ?></td>
                            <td>
                                <a href="edit_mode_belajar_pu.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus soal ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada soal ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<?php $conn->close(); ?>
