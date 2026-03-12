<?php
require_once __DIR__ . "/../config.php";

// Set jumlah soal per halaman
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Logika Hapus
if (isset($_GET['delete'])) {
    $id_hapus = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM soal_wawasan_kebangsaan_baru_paket4 WHERE id = ?");
    $stmt->bind_param("i", $id_hapus);
    $stmt->execute();
    header("Location: manage_soal_wawasan_kebangsaan_paket4.php?page=$page");
    exit;
}

// Fitur Pencarian Sederhana
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_query = $search ? "WHERE soal LIKE '%$search%'" : "";

// Mengambil jumlah total soal dengan filter search
$total_soal_sql = "SELECT COUNT(*) as total FROM soal_wawasan_kebangsaan_baru_paket4 $search_query";
$total_soal_result = $conn->query($total_soal_sql);
$total_soal = $total_soal_result->fetch_assoc()['total'];
$total_pages = ceil($total_soal / $limit);

// Mengambil soal dengan filter search
$sql = "SELECT * FROM soal_wawasan_kebangsaan_baru_paket4 $search_query LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Management Sistem</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --primary-accent: #0f172a;
            --soft-blue: #f8fafc;
            --border-color: #e2e8f0;
        }

        body { 
            background-color: var(--soft-blue); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
        }

        .navbar-top {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 2rem;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            background: #f1f5f9;
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
        }

        .table td {
            padding: 1.25rem 1rem;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.925rem;
            line-height: 1.6;
        }

        .soal-container {
            font-weight: 500;
            color: #1e293b;
            word-wrap: break-word;
            min-width: 300px;
        }

        .option-box {
            font-size: 0.85rem;
            color: #64748b;
            display: block;
            margin-top: 4px;
        }

        .badge-kunci {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            font-weight: 700;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.2s;
        }

        .search-input {
            border-radius: 10px 0 0 10px;
            border-right: none;
            background: #f8fafc;
        }

        .search-btn {
            border-radius: 0 10px 10px 0;
            background: #f8fafc;
            border-left: none;
            color: #94a3b8;
        }

        /* Pagination Style */
        .pagination .page-link {
            border: 1px solid var(--border-color);
            color: #475569;
            margin: 0 2px;
            border-radius: 6px;
        }
        
        .pagination .active .page-link {
            background-color: var(--primary-accent);
            border-color: var(--primary-accent);
        }
    </style>
</head>
<body>

    <nav class="navbar-top mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark fs-5">Manakarra Police Academy <span class="text-muted fw-light">| Admin</span></span>
            <div class="d-flex align-items-center gap-3">
                <small class="text-muted"><?= date('l, d F Y'); ?></small>
                <div class="vr"></div>
                <i class="bi bi-person-circle fs-5"></i>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row mb-4">
            <div class="col">
                <h4 class="fw-bold m-0">Wawasan Kebangsaan (Paket 4)</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="atur_soal_wk.php" class="text-decoration-none">Bank Soal</a></li>
                        <li class="breadcrumb-item active">Management</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto d-flex gap-2">
                <form class="d-flex me-2" method="GET">
                    <input class="form-control search-input" type="text" name="search" placeholder="Cari soal..." value="<?= htmlspecialchars($search); ?>">
                    <button class="btn btn-outline-secondary search-btn" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="master_control_tryout.php?type=akademik&subject=wk" class="btn btn-light border px-3" style="border-radius: 12px;">
                    <i class="bi bi-chevron-left me-1"></i> Kembali
                <a href="tambah_soal_wawasan_kebangsaan4.php" class="btn btn-dark px-4 shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Data
                </a>
            </div>
        </div>

        <div class="content-card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-header">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Konten Pertanyaan</th>
                            <th>Pilihan Jawaban</th>
                            <th class="text-center">Kunci</th>
                            <th class="text-end pe-4">Kontrol</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = $offset + 1;
                        while ($row = $result->fetch_assoc()): 
                        ?>
                            <tr>
                                <td class="ps-4 text-muted fw-bold"><?= $no++; ?></td>
                                <td>
                                    <div class="soal-container">
                                        <?= nl2br(htmlspecialchars($row['soal'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="option-box"><strong>A.</strong> <?= htmlspecialchars($row['opsi_a']); ?></span>
                                    <span class="option-box"><strong>B.</strong> <?= htmlspecialchars($row['opsi_b']); ?></span>
                                    <span class="option-box"><strong>C.</strong> <?= htmlspecialchars($row['opsi_c']); ?></span>
                                    <span class="option-box"><strong>D.</strong> <?= htmlspecialchars($row['opsi_d']); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge-kunci"><?= $row['jawaban']; ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="edit_soal_wawasan_kebangsaan_paket4.php?id=<?= $row['id']; ?>" class="btn btn-light action-btn border" title="Edit">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                        </a>
                                        <button class="btn btn-light action-btn border" onclick="confirmDelete(<?= $row['id']; ?>)" title="Hapus">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-top bg-light d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Menampilkan <strong><?= $result->num_rows; ?></strong> dari <strong><?= $total_soal; ?></strong> total soal
                </div>
                <nav>
                    <ul class="pagination mb-0">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link shadow-none" href="?page=<?= $i; ?>&search=<?= $search; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>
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
                title: 'Hapus Data?',
                text: "Data yang dihapus tidak dapat dipulihkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1e293b',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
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