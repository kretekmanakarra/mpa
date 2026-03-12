<?php
require_once __DIR__ . "/../config.php";

// Set jumlah soal per halaman
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Logika Hapus dengan Prepared Statement (Lebih Aman/Profesional)
if (isset($_GET['delete'])) {
    $id_hapus = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM soal_wawasan_kebangsaan_baru_paket5 WHERE id = ?");
    $stmt->bind_param("i", $id_hapus);
    if ($stmt->execute()) {
        header("Location: manage_soal_wawasan_kebangsaan_paket5.php?page=$page&status=deleted");
    }
    exit;
}

// Fitur Pencarian
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$search_query = $search ? "WHERE soal LIKE '%$search%'" : "";

// Mengambil jumlah total soal
$total_soal_sql = "SELECT COUNT(*) as total FROM soal_wawasan_kebangsaan_baru_paket5 $search_query";
$total_soal_result = $conn->query($total_soal_sql);
$total_soal = $total_soal_result->fetch_assoc()['total'];
$total_pages = ceil($total_soal / $limit);

// Mengambil soal
$sql = "SELECT * FROM soal_wawasan_kebangsaan_baru_paket5 $search_query LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Kelola Soal Paket 5</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-navy: #0f172a;
            --accent-blue: #3b82f6;
            --bg-light: #f8fafc;
            --border-soft: #e2e8f0;
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
        }

        /* Top Navigation Bar */
        .navbar-top {
            background: white;
            border-bottom: 1px solid var(--border-soft);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Professional Cards */
        .content-card {
            background: white;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        /* Table Styling */
        .table-header {
            background: #f1f5f9;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
        }

        .table td {
            padding: 1.5rem 1rem;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .soal-text {
            font-weight: 500;
            color: var(--primary-navy);
            word-wrap: break-word;
            min-width: 350px; /* Menjamin ruang untuk teks soal */
        }

        .option-item {
            font-size: 0.85rem;
            color: #64748b;
            display: flex;
            gap: 8px;
            margin-top: 6px;
        }

        .badge-kunci {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            font-weight: 700;
        }

        /* Action Buttons */
        .btn-action {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: white;
            border: 1px solid var(--border-soft);
            transition: all 0.2s;
        }
        .btn-action:hover {
            background: #f8fafc;
            transform: translateY(-2px);
        }

        /* Search & Navigation Control */
        .search-container {
            position: relative;
            max-width: 300px;
        }
        .search-input {
            border-radius: 12px;
            padding-left: 40px;
            background: #f1f5f9;
            border: 1px solid transparent;
        }
        .search-input:focus {
            background: white;
            border-color: var(--accent-blue);
            box-shadow: none;
        }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <nav class="navbar-top mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div>
                <span class="fw-bold text-dark fs-5">Manakarra Police Academy </span>
                <span class="badge bg-light text-muted border ms-2 fw-normal">Admin System</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-block"><?= date('l, d F Y'); ?></span>
                <div class="vr mx-2"></div>
                <div class="d-flex align-items-center gap-2">
                    <div class="text-end">
                        <div class="fw-bold small">Administrator</div>
                        <div class="text-muted" style="font-size: 10px;">System Manager</div>
                    </div>
                    <i class="bi bi-person-circle fs-3 text-secondary"></i>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h3 class="fw-bold mb-1">Manajemen Soal (Paket 5)</h3>
                <p class="text-muted small mb-0">Kelola database pertanyaan Wawasan Kebangsaan</p>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end gap-2 mt-3 mt-md-0">
                <form class="search-container" method="GET">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" name="search" class="form-control search-input" placeholder="Cari isi soal..." value="<?= htmlspecialchars($search); ?>">
                </form>
                <a href="master_control_tryout.php?type=akademik&subject=wk" class="btn btn-light border px-3" style="border-radius: 12px;">
                    <i class="bi bi-chevron-left me-1"></i> Kembali
                </a>
                <a href="download_soal_wawasan_kebangsaan_paket5.php" class="btn btn-outline-success px-3" style="border-radius: 12px;">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export
                </a>
                <a href="tambah_soal_wawasan_kebangsaan5.php" class="btn btn-dark px-4" style="border-radius: 12px; background: var(--primary-navy);">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Soal
                </a>
            </div>
        </div>

        <div class="content-card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-header">
                        <tr>
                            <th class="ps-4" width="60">ID</th>
                            <th width="45%">Detail Pertanyaan</th>
                            <th width="35%">Opsi Jawaban</th>
                            <th class="text-center">Kunci</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold">#<?= $row['id']; ?></td>
                                    <td>
                                        <div class="soal-text">
                                            <?= nl2br(htmlspecialchars($row['soal'])); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="option-item"><strong>A.</strong> <span><?= htmlspecialchars($row['opsi_a']); ?></span></div>
                                        <div class="option-item"><strong>B.</strong> <span><?= htmlspecialchars($row['opsi_b']); ?></span></div>
                                        <div class="option-item"><strong>C.</strong> <span><?= htmlspecialchars($row['opsi_c']); ?></span></div>
                                        <div class="option-item"><strong>D.</strong> <span><?= htmlspecialchars($row['opsi_d']); ?></span></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-kunci"><?= $row['jawaban']; ?></span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="edit_soal_wawasan_kebangsaan_paket5.php?id=<?= $row['id']; ?>" class="btn-action shadow-sm" title="Edit Data">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>
                                            <button onclick="confirmDelete(<?= $row['id']; ?>)" class="btn-action shadow-sm" title="Hapus Data">
                                                <i class="bi bi-trash3 text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Data soal tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-light border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="small text-muted">
                    Menampilkan <span class="text-dark fw-bold"><?= $result->num_rows; ?></span> dari total <span class="text-dark fw-bold"><?= $total_soal; ?></span> soal
                </div>
                <nav>
                    <ul class="pagination mb-0">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link border-0 shadow-none bg-transparent" href="?page=<?= $page - 1; ?>&search=<?= $search; ?>"><i class="bi bi-chevron-left"></i></a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link border-0 mx-1 rounded-3 <?= ($i == $page) ? 'shadow-sm' : 'bg-transparent text-muted'; ?>" href="?page=<?= $i; ?>&search=<?= $search; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link border-0 shadow-none bg-transparent" href="?page=<?= $page + 1; ?>&search=<?= $search; ?>"><i class="bi bi-chevron-right"></i></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Soal #'+id+'?',
                text: "Tindakan ini akan menghapus data secara permanen dari sistem.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Hapus Sekarang',
                cancelButtonText: 'Batalkan',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?delete=' + id + '&page=<?= $page ?>';
                }
            })
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>