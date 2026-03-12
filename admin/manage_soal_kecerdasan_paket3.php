<?php
require_once __DIR__ . "/../config.php";

// Set jumlah soal per halaman
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Mengambil jumlah total soal
$total_soal_sql = "SELECT COUNT(*) as total FROM soal_kecerdasan_paket3";
$total_soal_result = $conn->query($total_soal_sql);
$total_soal = $total_soal_result->fetch_assoc()['total'];
$total_pages = ceil($total_soal / $limit);

// Mengambil soal
$sql = "SELECT * FROM soal_kecerdasan_paket3 LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Soal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .table-hover tbody tr:hover { background-color: #e9ecef; }
        .btn-action { margin-right: 5px; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Manage Soal Kecerdasan</h2>
        <a href="download_soal_kecerdasan_paket3.php" class="btn btn-success mb-3">
    <i class="bi bi-file-earmark-excel"></i> Download Excel
</a>
<a href="tambah_soal_kecerdasan3.php" class="btn btn-primary mb-3">Tambah Soal</a>
        <a href="atur_soal_kecerdasan.php" class="btn btn-secondary mb-3">&laquo; Kembali</a>
        <table class="table table-bordered table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Soal</th>
                    <th>A</th>
                    <th>B</th>
                    <th>C</th>
                    <th>D</th>
                    <th>E</th>
                    <th>Jawaban</th>
                    
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['soal']; ?></td>
                        <td><?= $row['opsi_a']; ?></td>
                        <td><?= $row['opsi_b']; ?></td>
                        <td><?= $row['opsi_c']; ?></td>
                        <td><?= $row['opsi_d']; ?></td>
                        <td><?= $row['opsi_e']; ?></td>
                        <td><strong><?= $row['jawaban']; ?></strong></td>
                        
                        <td>
                            <a href="edit_soal_kecerdasan_paket3.php?id=<?= $row['id']; ?>" 
                               class="btn btn-warning btn-sm btn-action" 
                               title="Edit Soal" 
                               data-bs-toggle="tooltip" 
                               data-bs-placement="top">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <button class="btn btn-danger btn-sm btn-action" 
                                    onclick="confirmDelete(<?= $row['id']; ?>, '<?= htmlspecialchars($row['soal'], ENT_QUOTES); ?>')" 
                                    title="Hapus Soal" 
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page - 1; ?>">&laquo; Prev</a>
                    </li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?= $i; ?>"> <?= $i; ?> </a>
                    </li>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page + 1; ?>">Next &raquo;</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <!-- Bootstrap Icons & Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(id, soal) {
            if (confirm('Yakin ingin menghapus soal berikut?\n\n"' + soal + '"')) {
                window.location.href = '?delete=' + id;
            }
        }

        // Aktifkan tooltip Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
