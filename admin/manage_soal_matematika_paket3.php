<?php
require_once __DIR__ . "/../config.php";

// 1. Konfigurasi Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 2. Logika Hapus Soal
if (isset($_GET['delete'])) {
    $id_del = (int)$_GET['delete'];
    $conn->query("DELETE FROM soal_matematika_baru_paket3 WHERE id = $id_del");
    header("Location: manage_soal_matematika_paket3.php?page=" . $page);
    exit();
}

// 3. Ambil Total Data untuk Menghitung Halaman
$total_soal_sql = "SELECT COUNT(*) as total FROM soal_matematika_baru_paket3";
$total_soal_result = $conn->query($total_soal_sql);
$total_soal = $total_soal_result->fetch_assoc()['total'];
$total_pages = ceil($total_soal / $limit);

// 4. Ambil Data Soal dengan Limit & Offset
$sql = "SELECT * FROM soal_matematika_baru_paket3 LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Soal Matematika P3 | Manakarra Police Academy</title>
    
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

        /* Top Navigation Bar */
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

        /* Card Container Styling */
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

        /* Table Aesthetics */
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

        /* Badge for Answer Key */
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

        /* Action Buttons */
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
            text-decoration: none;
        }

        .btn-view:hover { background: #eff6ff; border-color: #2563eb; color: #2563eb; }
        .btn-edit:hover { background: #fffbeb; border-color: #d97706; color: #d97706; }
        .btn-delete:hover { background: #fef2f2; border-color: #dc2626; color: #dc2626; }

        /* Pagination Styles */
        .pagination .page-link { border: none; background: transparent; color: var(--brand-navy); font-weight: 700; border-radius: 8px; margin: 0 3px; }
        .pagination .page-item.active .page-link { background: var(--brand-navy); color: white; }

        /* Modal Quick View Styles */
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
            <h1 class="fw-800 h3 mb-1">Manajemen Soal Matematika</h1>
            <p class="text-muted small mb-0">Modul Akademik - Paket 3</p>
        </div>
        <div class="d-flex gap-2">
            <a href="download_soal_matematika3.php" class="btn btn-outline-success fw-bold px-3 d-flex align-items-center gap-2" style="border-radius:12px">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <a href="master_control_tryout.php?type=akademik&subject=mtk" class="btn btn-light border fw-bold px-3" style="border-radius:12px">Kembali</a>
            <a href="tambah_soal_matematika_paket3.php" class="btn btn-dark fw-bold px-4" style="border-radius:12px; background: var(--brand-navy)">Tambah Soal</a>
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
                                <td class="text-center"><span class="badge-ans"><?= $row['jawaban']; ?></span></td>
                                <td><div class="truncate-text text-muted small" title="<?= htmlspecialchars($row['keterangan'] ?? ''); ?>"><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></div></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn-action-pro btn-view" onclick='openView(<?= json_encode($row); ?>)' title="Pratinjau Soal">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>
                                        <a href="edit_soal_matematika_paket3.php?id=<?= $row['id']; ?>" class="btn-action-pro btn-edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button class="btn-action-pro btn-delete" onclick="confirmDelete(<?= $row['id']; ?>, '<?= htmlspecialchars(addslashes($row['soal'])); ?>')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data soal pada modul matematika ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page - 1; ?>"><i class="bi bi-chevron-left"></i></a>
                </li>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page + 1; ?>"><i class="bi bi-chevron-right"></i></a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="modalView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header px-4 border-0">
                <h5 class="fw-800 mb-0">Pratinjau Soal Matematika #<span id="v-id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <div class="view-label">Pertanyaan</div>
                        <div class="view-box fw-semibold" id="v-soal" style="white-space: pre-wrap;"></div>
                        
                        <div class="view-label">Pilihan Jawaban</div>
                        <div class="opt-item" id="opt-A"><div class="opt-tag">A</div><span id="v-a"></span></div>
                        <div class="opt-item" id="opt-B"><div class="opt-tag">B</div><span id="v-b"></span></div>
                        <div class="opt-item" id="opt-C"><div class="opt-tag">C</div><span id="v-c"></span></div>
                        <div class="opt-item" id="opt-D"><div class="opt-tag">D</div><span id="v-d"></span></div>
                    </div>
                    <div class="col-md-5">
                        <div class="view-label">Jawaban Benar</div>
                        <div class="p-3 bg-success bg-opacity-10 text-success fw-bold rounded-3 border border-success border-opacity-25 text-center mb-4" id="v-kunci"></div>

                        <div class="view-label">Penjelasan / Pembahasan</div>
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
        document.getElementById('v-a').innerText = data.opsi_a;
        document.getElementById('v-b').innerText = data.opsi_b;
        document.getElementById('v-c').innerText = data.opsi_c;
        document.getElementById('v-d').innerText = data.opsi_d;
        document.getElementById('v-kunci').innerText = 'KUNCI: ' + data.jawaban;
        document.getElementById('v-ket').innerText = data.keterangan || 'Tidak ada pembahasan tersedia.';

        // Highlight the correct answer item
        document.querySelectorAll('.opt-item').forEach(el => el.classList.remove('correct'));
        const correctBox = document.getElementById('opt-' + data.jawaban);
        if(correctBox) correctBox.classList.add('correct');

        modalView.show();
    }

    function confirmDelete(id, soal) {
        if(confirm('Hapus soal matematika ini secara permanen dari database?')) {
            window.location.href = '?delete=' + id + '&page=<?= $page ?>';
        }
    }
</script>

</body>
</html>
<?php $conn->close(); ?>