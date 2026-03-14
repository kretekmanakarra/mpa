<?php
require_once __DIR__ . "/../config.php";

// 1. Parameter & Table Name Setup
$allowed_kategori = ['pu', 'wk', 'mtk', 'bi', 'akademik', 'psikologi', 'angka', 'huruf', 'simbol'];
$kategori_request = isset($_GET['kategori']) && in_array($_GET['kategori'], $allowed_kategori) ? $_GET['kategori'] : 'pu';

$table_name = "paket_" . $kategori_request;
$page_title = "Pengaturan Paket " . strtoupper($kategori_request);
$edit_mode = false;
$edit_data = [];

// 2. Handle Actions (Add, Update, Delete)
$message = '';
$message_type = '';

// -- DELETE --
if (isset($_GET['delete']) && isset($_GET['kategori'])) {
    $id_del = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM `{$table_name}` WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id_del);
        if ($stmt->execute()) {
            $message = "Paket berhasil dihapus.";
            $message_type = "success";
        } else {
            $message = "Gagal menghapus paket.";
            $message_type = "danger";
        }
        $stmt->close();
    } else {
        $message = "Error preparing delete statement.";
        $message_type = "danger";
    }
} 
// -- ADD / UPDATE --
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_paket = $_POST['nama_paket'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $link = $_POST['link'] ?? '';
    $id_edit = isset($_POST['id']) ? (int)$_POST['id'] : null;

    if (!empty($nama_paket)) {
        if (!is_null($id_edit) && $id_edit > 0) { // Update
            $sql = "UPDATE `{$table_name}` SET nama_paket = ?, deskripsi = ?, link = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if($stmt) {
                $stmt->bind_param("sssi", $nama_paket, $deskripsi, $link, $id_edit);
                if ($stmt->execute()) {
                    $message = "Paket berhasil diperbarui.";
                    $message_type = "success";
                } else {
                    $message = "Gagal memperbarui paket.";
                    $message_type = "danger";
                }
                $stmt->close();
            }
        } else { // Insert
            $sql = "INSERT INTO `{$table_name}` (nama_paket, deskripsi, link) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if($stmt) {
                $stmt->bind_param("sss", $nama_paket, $deskripsi, $link);
                if ($stmt->execute()) {
                    $message = "Paket berhasil ditambahkan.";
                    $message_type = "success";
                } else {
                    $message = "Gagal menambahkan paket.";
                    $message_type = "danger";
                }
                $stmt->close();
            }
        }
    } else {
        $message = "Nama paket tidak boleh kosong.";
        $message_type = "danger";
    }
}

// 3. Fetch Data for Editing if ID is provided
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM `{$table_name}` WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id_edit);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $edit_data = $result->fetch_assoc();
            $edit_mode = true;
        }
        $stmt->close();
    }
}

// 4. Fetch All Packages for Display
$packages = [];
$result = $conn->query("SELECT * FROM `{$table_name}` ORDER BY id ASC");
if ($result) {
    $packages = $result->fetch_all(MYSQLI_ASSOC);
}

$base_url = "pengaturan_paket.php?kategori=" . urlencode($kategori_request);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | Manakarra Police Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        :root { --brand-navy: #0f172a; --brand-gold: #c5a059; --bg-soft: #f8fafc; --surface: #ffffff; --border: #e2e8f0; --text-main: #1e293b; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-soft); color: var(--text-main); }
        .container-main { max-width: 1200px; margin: 40px auto; padding: 0 30px; }
        .pro-card { background: var(--surface); border: 1px solid var(--border); border-radius: 24px; padding: 30px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02); }
        .form-label { font-weight: 700; font-size: 0.8rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control { border-radius: 12px; padding: 12px 15px; border-color: var(--border); }
        .package-card { background: #f8fafc; border: 1px solid var(--border); border-radius: 16px; padding: 20px; text-align: center; transition: all 0.2s ease; }
        .package-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px -4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<div class="container-main">
    <div class="row">
        <div class="col-lg-4">
            <div class="pro-card">
                <h4 class="fw-800 mb-3"><?= $edit_mode ? 'Edit' : 'Tambah' ?> Paket</h4>
                <form method="POST" action="<?= $base_url ?>">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($edit_data['id']) ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="nama_paket" class="form-label">Nama Paket</label>
                        <input type="text" class="form-control" name="nama_paket" id="nama_paket" value="<?= htmlspecialchars($edit_data['nama_paket'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="link" class="form-label">Link Halaman</label>
                        <input type="text" class="form-control" name="link" id="link" value="<?= htmlspecialchars($edit_data['link'] ?? '') ?>">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark fw-bold" style="background: var(--brand-navy); border-radius:12px; padding: 10px 0;"><?= $edit_mode ? 'Update Paket' : 'Simpan Paket' ?></button>
                        <?php if ($edit_mode): ?>
                            <a href="<?= $base_url ?>" class="btn btn-light border text-center">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
             <a href="dashboard_admin.php" class="btn btn-outline-secondary w-100 mt-3" style="border-radius:12px;"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
        </div>
        <div class="col-lg-8">
            <h3 class="fw-800 mb-3">Daftar Paket <?= strtoupper($kategori_request) ?></h3>
            <?php if ($message): ?>
                <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                <?php if (empty($packages)): ?>
                    <p class="text-muted">Belum ada paket yang ditambahkan untuk kategori ini.</p>
                <?php else: ?>
                    <?php foreach ($packages as $package): ?>
                        <div class="col">
                            <div class="package-card h-100 d-flex flex-column">
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold"><?= htmlspecialchars($package['nama_paket']) ?></h5>
                                    <p class="small text-muted"><?= htmlspecialchars($package['deskripsi']) ?></p>
                                    <p class="small text-muted fst-italic">Link: <?= htmlspecialchars($package['link']) ?></p>
                                </div>
                                <div class="mt-3">
                                    <a href="<?= $base_url . '&edit=' . $package['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= $base_url . '&delete=' . $package['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus paket ini?')"><i class="bi bi-trash"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>