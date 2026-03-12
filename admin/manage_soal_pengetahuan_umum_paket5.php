<?php
require_once __DIR__ . "/../config.php";

// 1. Set jumlah soal per halaman
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1; // Proteksi jika page < 1
$offset = ($page - 1) * $limit;

// 2. Logika Hapus Soal
if (isset($_GET['delete'])) {
    $id_del = (int)$_GET['delete'];
    $conn->query("DELETE FROM soal_pengetahuan_umum_paket5 WHERE id = $id_del");
    header("Location: manage_soal_pengetahuan_umum_paket5.php?page=" . $page);
    exit();
}

// 3. Mengambil jumlah TOTAL soal untuk menghitung total halaman
$total_soal_sql = "SELECT COUNT(*) as total FROM soal_pengetahuan_umum_paket5";
$total_soal_result = $conn->query($total_soal_sql);
$total_soal = $total_soal_result->fetch_assoc()['total'];
$total_pages = ceil($total_soal / $limit); // Contoh: 15 soal / 10 limit = 2 halaman

// 4. Mengambil soal dengan LIMIT dan OFFSET
$sql = "SELECT * FROM soal_pengetahuan_umum_paket5 LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Soal | Manakarra Police Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        :root { --navy: #0f172a; --gold: #c5a059; --light: #f8fafc; --border: #e2e8f0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--light); color: #1e293b; }
        .top-nav { background: var(--navy); padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; color: white; }
        .container-main { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .pro-card { background: white; border: 1px solid var(--border); border-radius: 24px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .table-responsive { border-radius: 16px; overflow: hidden; border: 1px solid var(--border); }
        .table thead { background: #f1f5f9; }
        .table thead th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; padding: 15px; color: #475569; border: none; }
        .truncate-text { max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .btn-action { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; border: 1px solid var(--border); background: white; transition: 0.2s; text-decoration: none; padding: 0; cursor: pointer; }
        .btn-view:hover { background: #eff6ff; color: #2563eb; border-color: #2563eb; }
        .btn-edit:hover { background: #fffbeb; color: #d97706; border-color: #d97706; }
        .btn-delete:hover { background: #fef2f2; color: #dc2626; border-color: #dc2626; }
        /* Pagination Styling */
        .pagination .page-link { border: none; background: transparent; color: var(--navy); font-weight: 700; border-radius: 8px; margin: 0 3px; }
        .pagination .page-item.active .page-link { background: var(--navy); color: white; }
        .modal-content { border-radius: 24px; border: none; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div class="fw-800"><i class="bi bi-shield-check me-2"></i>MANAKARRA POLICE <span style="color:var(--gold)">PRO</span></div>
    <div class="small fw-bold opacity-75">ADMIN PANEL</div>
</nav>

<div class="container-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-800 mb-0">Manajemen Soal</h1>
            <p class="text-muted small">Pengetahuan Umum - Paket 5</p>
        </div>
        <div class="d-flex gap-2">
            <a href="master_control_tryout.php?type=akademik&subject=pu" class="btn btn-light border fw-bold px-4" style="border-radius:12px">Kembali</a>
            <a href="tambah_soal_pengetahuan_umum5.php" class="btn btn-dark fw-bold px-4" style="border-radius:12px; background:var(--navy)">Tambah Soal</a>
        </div>
    </div>

    <div class="pro-card">
        <div class="table-responsive">
            <table class="table align-middle m-0">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Pertanyaan</th>
                        <th class="text-center">Kunci</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?= $row['id']; ?></td>
                                <td><div class="truncate-text fw-semibold" title="<?= htmlspecialchars($row['soal']); ?>"><?= htmlspecialchars($row['soal']); ?></div></td>
                                <td class="text-center"><span class="badge bg-dark rounded-pill" style="min-width: 30px;"><?= $row['jawaban']; ?></span></td>
                                <td><div class="truncate-text text-muted small" title="<?= htmlspecialchars($row['keterangan']); ?>"><?= htmlspecialchars($row['keterangan']); ?></div></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn-action btn-view" onclick='openView(<?= json_encode($row); ?>)' title="Lihat Detail">
                                            <i class="bi bi-eye-fill text-primary"></i>
                                        </button>
                                        <a href="edit_soal_pengetahuan_umum_paket5.php?id=<?= $row['id']; ?>" class="btn-action btn-edit" title="Edit Soal">
                                            <i class="bi bi-pencil-square text-warning"></i>
                                        </a>
                                        <button class="btn-action btn-delete" onclick="confirmDelete(<?= $row['id']; ?>)" title="Hapus Soal">
                                            <i class="bi bi-trash3-fill text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data soal pada halaman ini.</td></tr>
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
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-800">Pratinjau Soal #<span id="v-id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-7">
                        <label class="small fw-bold text-muted mb-2 uppercase">Pertanyaan</label>
                        <div class="p-3 border rounded-3 bg-light mb-3 fw-semibold" id="v-soal"></div>
                        
                        <label class="small fw-bold text-muted mb-2 uppercase">Opsi Jawaban</label>
                        <div class="p-2 border rounded-3 mb-2 small" id="v-a">A. </div>
                        <div class="p-2 border rounded-3 mb-2 small" id="v-b">B. </div>
                        <div class="p-2 border rounded-3 mb-2 small" id="v-c">C. </div>
                        <div class="p-2 border rounded-3 mb-3 small" id="v-d">D. </div>
                    </div>
                    <div class="col-md-5">
                        <label class="small fw-bold text-muted mb-2 uppercase">Jawaban Benar</label>
                        <div class="p-3 bg-success bg-opacity-10 text-success fw-bold rounded-3 border border-success border-opacity-25 text-center mb-3" id="v-kunci"></div>

                        <label class="small fw-bold text-muted mb-2 uppercase">Penjelasan</label>
                        <div class="p-3 bg-warning bg-opacity-10 text-dark rounded-3 border border-warning border-opacity-25 small" id="v-ket"></div>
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
        document.getElementById('v-a').innerText = 'A. ' + data.opsi_a;
        document.getElementById('v-b').innerText = 'B. ' + data.opsi_b;
        document.getElementById('v-c').innerText = 'C. ' + data.opsi_c;
        document.getElementById('v-d').innerText = 'D. ' + data.opsi_d;
        document.getElementById('v-kunci').innerText = 'KUNCI: ' + data.jawaban;
        document.getElementById('v-ket').innerText = data.keterangan || 'Tidak ada penjelasan.';
        modalView.show();
    }

    function confirmDelete(id) {
        if(confirm('Hapus soal ini secara permanen dari database?')) {
            window.location.href = '?delete=' + id + '&page=<?= $page ?>';
        }
    }
</script>
</body>
</html>