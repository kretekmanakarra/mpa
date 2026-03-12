<?php
require_once __DIR__ . "/../config.php";

// Proses hapus soal jika ada parameter 'delete'
if (isset($_GET['delete'])) {
    $idToDelete = intval($_GET['delete']);
    $conn->query("DELETE FROM soal_tryout_kecerdasan WHERE id = $idToDelete");
    header("Location: manage_soal_kecerdasan.php?page=1");
    exit;
}

// Set jumlah soal per halaman
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Mengambil jumlah total soal
$total_sql = "SELECT COUNT(*) as total FROM soal_tryout_kecerdasan";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_soal = $total_row ? $total_row['total'] : 0;
$total_pages = ceil($total_soal / $limit);

// Mengambil soal berdasarkan pagination
$sql = "SELECT * FROM soal_tryout_kecerdasan ORDER BY id ASC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!-- Bagian atas tetap sama sampai PHP pagination -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Soal Kecerdasan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            min-height: 100vh;
        }
        .card-container {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .table td {
            vertical-align: middle;
        }
        .btn-action i {
            font-size: 1rem;
        }
        .img-preview {
            max-height: 60px;
        }
        .truncate-text {
            max-width: 200px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card-container">
            <h3 class="mb-4 text-center fw-bold text-primary">Manajemen Soal Tryout Kecerdasan</h3>

            <div class="d-flex justify-content-between mb-3">
                <div>
                    <a href="tambah_soal_kecerdasan.php" class="btn btn-outline-primary me-2">
                        <i class="bi bi-plus-circle"></i> Tambah Soal
                    </a>
                    <a href="download_soal_tryout.php" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel"></i> Download Excel
                    </a>
                </div>
                <a href="atur_soal_kecerdasan.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Soal</th>
                            <th>A</th>
                            <th>B</th>
                            <th>C</th>
                            <th>D</th>
                            <th>E</th>
                            <th>Jawaban</th>
                            <th>Penjelasan</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td class="text-start truncate-text"><?= htmlspecialchars($row['soal']); ?></td>
                                    <td><?= htmlspecialchars($row['opsi_a']); ?></td>
                                    <td><?= htmlspecialchars($row['opsi_b']); ?></td>
                                    <td><?= htmlspecialchars($row['opsi_c']); ?></td>
                                    <td><?= htmlspecialchars($row['opsi_d']); ?></td>
                                    <td><?= htmlspecialchars($row['opsi_e']); ?></td>
                                    <td><span class="badge bg-success"><?= $row['jawaban']; ?></span></td>
                                    <td class="text-start truncate-text"><?= htmlspecialchars($row['penjelasan']); ?></td>
                                    <td>
                                        <?php if (!empty($row['gambar'])): ?>
                                            <img src="gambar_soal/<?= $row['gambar']; ?>" class="img-preview">
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_soal_tryout.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning btn-action">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger btn-action"
                                            onclick="confirmDelete(<?= $row['id']; ?>, '<?= htmlspecialchars(addslashes($row['soal'])); ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="11" class="text-muted">Belum ada soal yang tersedia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $page - 1; ?>">&laquo;</a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $page + 1; ?>">&raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(id, soal) {
            if (confirm('Yakin ingin menghapus soal berikut?\n\n"' + soal + '"')) {
                window.location.href = '?delete=' + id;
            }
        }

        // Aktifkan tooltip jika butuh
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
    </script>
</body>
</html>

<?php $conn->close(); ?>
