<?php
require_once __DIR__ . "/../config.php";

// 1. Parameter & Table Name Setup
$allowed_kategori = ['pengetahuan_umum', 'wawasan_kebangsaan', 'matematika', 'bahasa_inggris', 'kecerdasan', 'kepribadian'];
$kategori = isset($_GET['kategori']) && in_array($_GET['kategori'], $allowed_kategori) ? $_GET['kategori'] : 'pengetahuan_umum';

$paket = isset($_GET['paket']) ? (int)$_GET['paket'] : 1;
if ($paket < 1) $paket = 1;

// Construct table name
$table_name = "soal_" . $kategori;
if ($paket > 1) {
    // Handle special cases if necessary, otherwise append package number
    $table_name .= "_paket" . $paket;
}

// Construct page title
$page_title = "Modul " . ucwords(str_replace('_', ' ', $kategori));
if (isset($_GET['paket'])) {
    $page_title .= " - Paket " . $paket;
} else {
    $page_title .= " - Paket Utama";
}


// Construct base URL for links, preserving existing query parameters
$query_params = $_GET;
$base_url = basename(__FILE__) . '?' . http_build_query($query_params);


// 2. Konfigurasi Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 3. Logika Hapus Soal
if (isset($_GET['delete'])) {
    $id_del = (int)$_GET['delete'];
    
    // Use prepared statement to prevent SQL injection
    $stmt_delete = $conn->prepare("DELETE FROM `{$table_name}` WHERE id = ?");
    if ($stmt_delete) {
        $stmt_delete->bind_param("i", $id_del);
        $stmt_delete->execute();
        $stmt_delete->close();
    }
    
    // Redirect to the same page without the 'delete' parameter
    unset($query_params['delete']);
    header("Location: " . basename(__FILE__) . '?' . http_build_query($query_params));
    exit();
}

// 4. Ambil Total Data untuk Pagination
$total_soal = 0;
$total_soal_sql = "SELECT COUNT(*) as total FROM `{$table_name}`";
if ($total_soal_result = $conn->query($total_soal_sql)) {
    $total_soal = $total_soal_result->fetch_assoc()['total'];
}
$total_pages = $total_soal > 0 ? ceil($total_soal / $limit) : 0;


// 5. Ambil Data Soal dengan Limit & Offset
$sql = "SELECT * FROM `{$table_name}` LIMIT ? OFFSET ?";
$stmt_select = $conn->prepare($sql);
$result = null;
if ($stmt_select) {
    $stmt_select->bind_param("ii", $limit, $offset);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Soal | Manakarra Police Academy</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --brand-navy: #0f172a;
            --brand-gold: #c5a059;
            --bg-soft: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-main);
            margin: 0;
        }

        .top-nav {
            background: var(--brand-navy);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .container-main {
            max-width: 1500px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .pro-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02);
        }

        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 35px;
        }

        .table-responsive {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .table thead { background: #f1f5f9; }
        .table thead th {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            padding: 18px 15px;
            color: #475569;
            border: none;
        }

        .truncate-text {
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge-ans {
            background: var(--brand-navy);
            color: white;
            font-weight: 800;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .btn-action-pro {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: white;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-view:hover { background: #eff6ff; border-color: #2563eb; color: #2563eb; }
        .btn-edit:hover { background: #fffbeb; border-color: #d97706; color: #d97706; }
        .btn-delete:hover { background: #fef2f2; border-color: #dc2626; color: #dc2626; }

        .pagination .page-link { border: none; background: transparent; color: var(--brand-navy); font-weight: 700; border-radius: 8px; margin: 0 3px; }
        .pagination .page-item.active .page-link { background: var(--brand-navy); color: white; }

        .modal-content { border-radius: 28px; border: none; }
        .view-label { font-size: 0.7rem; font-weight: 800; color: var(--brand-gold); text-transform: uppercase; margin-bottom: 6px; }
        .view-box { background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 20px; }
        .opt-item { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 10px; border: 1px solid var(--border); margin-bottom: 8px; font-size: 0.9rem; }
        .opt-item.correct { background: #ecfdf5; border-color: #10b981; font-weight: 700; color: #065f46; }
        .opt-tag { background: white; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 6px; border: 1px solid var(--border); font-weight: 800; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div class="d-flex align-items-center gap-2">
        <i class="fas fa-shield-halved fa-lg"></i>
        <span class="fw-800">MANAKARRA POLICE <span style="color: var(--brand-gold)">PRO</span></span>
    </div>
</nav>

<div class="container-main">
    <div class="header-box">
        <div>
            <h1 class="fw-800 h3 mb-1">Manajemen Soal</h1>
            <p class="text-muted small mb-0"><?= htmlspecialchars($page_title) ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="master_control_tryout.php" class="btn btn-light border fw-bold px-3" style="border-radius:12px">Kembali</a>
            <a href="edit_soal.php?kategori=<?= urlencode($kategori) ?>&paket=<?= urlencode($paket) ?>" class="btn btn-dark fw-bold px-4" style="border-radius:12px; background: var(--brand-navy)">Tambah Soal</a>
        </div>
    </div>

    <div class="pro-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Konten Soal</th>
                        <th class="text-center">Kunci</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?= $row['id']; ?></td>
                                <td><div class="truncate-text fw-semibold" title="<?= htmlspecialchars($row['soal']); ?>"><?= htmlspecialchars($row['soal']); ?></div></td>
                                <td class="text-center"><span class="badge-ans"><?= htmlspecialchars($row['jawaban']); ?></span></td>
                                <td><div class="truncate-text text-muted small" title="<?= htmlspecialchars($row['keterangan'] ?? ''); ?>"><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></div></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn-action-pro btn-view" onclick='openView(<?= json_encode($row); ?>)' title="Lihat Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>
                                        <a href="edit_soal.php?kategori=<?= urlencode($kategori) ?>&paket=<?= urlencode($paket) ?>&id=<?= $row['id']; ?>" class="btn-action-pro btn-edit text-decoration-none">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button class="btn-action-pro btn-delete" onclick="confirmDelete(<?= $row['id']; ?>)">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data soal pada modul ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php
                $pagination_params = ['kategori' => $kategori, 'paket' => $paket];
                if ($page > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?' . http_build_query(array_merge($pagination_params, ['page' => $page - 1])) . '"><i class="bi bi-chevron-left"></i></a></li>';
                } else {
                    echo '<li class="page-item disabled"><a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a></li>';
                }

                for ($i = 1; $i <= $total_pages; $i++) {
                    $active_class = ($i == $page) ? 'active' : '';
                    echo '<li class="page-item ' . $active_class . '"><a class="page-link" href="?' . http_build_query(array_merge($pagination_params, ['page' => $i])) . '">' . $i . '</a></li>';
                }

                if ($page < $total_pages) {
                    echo '<li class="page-item"><a class="page-link" href="?' . http_build_query(array_merge($pagination_params, ['page' => $page + 1])) . '"><i class="bi bi-chevron-right"></i></a></li>';
                } else {
                    echo '<li class="page-item disabled"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a></li>';
                }
                ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="modalView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header px-4 border-0">
                <h5 class="fw-800 mb-0">Pratinjau Soal #<span id="v-id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <div class="view-label">Pertanyaan</div>
                        <div class="view-box fw-semibold" id="v-soal"></div>
                        
                        <div class="view-label">Pilihan Jawaban</div>
                        <div class="opt-item" id="opt-A"><div class="opt-tag">A</div><span id="v-a"></span></div>
                        <div class="opt-item" id="opt-B"><div class="opt-tag">B</div><span id="v-b"></span></div>
                        <div class="opt-item" id="opt-C"><div class="opt-tag">C</div><span id="v-c"></span></div>
                        <div class="opt-item" id="opt-D"><div class="opt-tag">D</div><span id="v-d"></span></div>
                    </div>
                    <div class="col-md-5">
                        <div class="view-label">Jawaban Benar</div>
                        <div class="p-3 bg-success bg-opacity-10 text-success fw-bold rounded-3 border border-success border-opacity-25 text-center mb-4" id="v-kunci"></div>

                        <div class="view-label">Penjelasan</div>
                        <div class="view-box text-muted small" id="v-ket"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const modalView = new bootstrap.Modal(document.getElementById('modalView'));

    function openView(data) {
        document.getElementById('v-id').innerText = data.id;
        document.getElementById('v-soal').innerText = data.soal;
        document.getElementById('v-a').innerText = data.opsi_a || '-';
        document.getElementById('v-b').innerText = data.opsi_b || '-';
        document.getElementById('v-c').innerText = data.opsi_c || '-';
        document.getElementById('v-d').innerText = data.opsi_d || '-';
        document.getElementById('v-kunci').innerText = 'KUNCI: ' + data.jawaban;
        document.getElementById('v-ket').innerText = data.keterangan || 'Tidak ada penjelasan.';

        document.querySelectorAll('.opt-item').forEach(el => el.classList.remove('correct'));
        const correctBox = document.getElementById('opt-' + data.jawaban);
        if(correctBox) correctBox.classList.add('correct');

        modalView.show();
    }

    function confirmDelete(id) {
        if(confirm('Apakah Anda yakin ingin menghapus soal ini secara permanen?')) {
            const url = new URL(window.location);
            url.searchParams.set('delete', id);
            window.location.href = url.toString();
        }
    }
</script>

</body>
</html>
<?php 
if (isset($stmt_select)) $stmt_select->close();
$conn->close(); 
?>