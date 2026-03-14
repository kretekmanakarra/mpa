<?php
require_once __DIR__ . "/../config.php";

// 1. Parameter & Table Name Setup
$allowed_kategori = ['pengetahuan_umum', 'wawasan_kebangsaan', 'matematika', 'bahasa_inggris', 'kecerdasan', 'kepribadian'];
$kategori = isset($_GET['kategori']) && in_array($_GET['kategori'], $allowed_kategori) ? $_GET['kategori'] : 'pengetahuan_umum';
$paket = isset($_GET['paket']) ? (int)$_GET['paket'] : 1;
if ($paket < 1) $paket = 1;
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Construct table name
$table_name = "soal_" . $kategori;
if ($paket > 1) {
    $table_name .= "_paket" . $paket;
}

// Page title and mode
$mode = is_null($id) ? 'Tambah' : 'Edit';
$page_title = $mode . " Soal: " . ucwords(str_replace('_', ' ', $kategori)) . " - Paket " . $paket;

$soal_data = [];

// 2. Fetch data if in Edit Mode
if ($mode === 'Edit') {
    $stmt = $conn->prepare("SELECT * FROM `{$table_name}` WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $soal_data = $result->fetch_assoc();
        $stmt->close();
    }
}

// 3. Handle Form Submission
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize data
    $soal = $_POST['soal'] ?? '';
    $opsi_a = $_POST['opsi_a'] ?? '';
    $opsi_b = $_POST['opsi_b'] ?? '';
    $opsi_c = $_POST['opsi_c'] ?? '';
    $opsi_d = $_POST['opsi_d'] ?? '';
    $jawaban = $_POST['jawaban'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    if (empty($soal) || empty($jawaban)) {
        $error_message = "Kolom soal dan kunci jawaban wajib diisi.";
    } else {
        if ($mode === 'Tambah') {
            $sql = "INSERT INTO `{$table_name}` (soal, opsi_a, opsi_b, opsi_c, opsi_d, jawaban, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("sssssss", $soal, $opsi_a, $opsi_b, $opsi_c, $opsi_d, $jawaban, $keterangan);
            }
        } else { // Edit Mode
            $sql = "UPDATE `{$table_name}` SET soal = ?, opsi_a = ?, opsi_b = ?, opsi_c = ?, opsi_d = ?, jawaban = ?, keterangan = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("sssssssi", $soal, $opsi_a, $opsi_b, $opsi_c, $opsi_d, $jawaban, $keterangan, $id);
            }
        }

        if ($stmt && $stmt->execute()) {
            $stmt->close();
            // Redirect back to the list
            $redirect_url = "manage_soal.php?kategori=" . urlencode($kategori) . "&paket=" . urlencode($paket);
            header("Location: " . $redirect_url);
            exit();
        } else {
            $error_message = "Terjadi kesalahan saat menyimpan data: " . $conn->error;
        }
    }
}

$cancel_url = "manage_soal.php?kategori=" . urlencode($kategori) . "&paket=" . urlencode($paket);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | Manakarra Police Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --brand-navy: #0f172a;
            --brand-gold: #c5a059;
            --bg-soft: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-soft); color: var(--text-main); }
        .container-main { max-width: 900px; margin: 50px auto; }
        .pro-card { background: var(--surface); border: 1px solid var(--border); border-radius: 24px; padding: 30px; }
        .form-label { font-weight: 700; font-size: 0.8rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border-color: var(--border); }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1); border-color: var(--brand-navy); }
    </style>
</head>
<body>
<div class="container-main">
    <div class="pro-card">
        <h1 class="fw-800 h3 mb-1"><?= $mode ?> Soal</h1>
        <p class="text-muted mb-4"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $kategori)) . " - Paket " . $paket) ?></p>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label for="soal" class="form-label">Teks Pertanyaan</label>
                <textarea class="form-control" id="soal" name="soal" rows="4" required><?= htmlspecialchars($soal_data['soal'] ?? '') ?></textarea>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="opsi_a" class="form-label">Pilihan A</label>
                    <input type="text" class="form-control" id="opsi_a" name="opsi_a" value="<?= htmlspecialchars($soal_data['opsi_a'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="opsi_b" class="form-label">Pilihan B</label>
                    <input type="text" class="form-control" id="opsi_b" name="opsi_b" value="<?= htmlspecialchars($soal_data['opsi_b'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="opsi_c" class="form-label">Pilihan C</label>
                    <input type="text" class="form-control" id="opsi_c" name="opsi_c" value="<?= htmlspecialchars($soal_data['opsi_c'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="opsi_d" class="form-label">Pilihan D</label>
                    <input type="text" class="form-control" id="opsi_d" name="opsi_d" value="<?= htmlspecialchars($soal_data['opsi_d'] ?? '') ?>">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="jawaban" class="form-label">Kunci Jawaban</label>
                    <select class="form-select" id="jawaban" name="jawaban" required>
                        <option value="" disabled <?= empty($soal_data['jawaban']) ? 'selected' : '' ?>>-- Pilih Kunci --</option>
                        <option value="A" <?= ($soal_data['jawaban'] ?? '') == 'A' ? 'selected' : '' ?>>A</option>
                        <option value="B" <?= ($soal_data['jawaban'] ?? '') == 'B' ? 'selected' : '' ?>>B</option>
                        <option value="C" <?= ($soal_data['jawaban'] ?? '') == 'C' ? 'selected' : '' ?>>C</option>
                        <option value="D" <?= ($soal_data['jawaban'] ?? '') == 'D' ? 'selected' : '' ?>>D</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label for="keterangan" class="form-label">Penjelasan/Keterangan (Opsional)</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?= htmlspecialchars($soal_data['keterangan'] ?? '') ?></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3">
                <a href="<?= $cancel_url ?>" class="btn btn-light border fw-bold px-4" style="border-radius:12px;">Batal</a>
                <button type="submit" class="btn btn-dark fw-bold px-5" style="border-radius:12px; background: var(--brand-navy);">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
