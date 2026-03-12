<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Fungsi untuk menghasilkan ID unik
function generateUniqueId() {
    return uniqid();
}

// Simpan data card baru ke file JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? generateUniqueId(); // Gunakan ID yang ada jika edit, atau buat baru
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];
    $link = $_POST['link'];

    $newCard = [
        'id' => $id,
        'title' => $title,
        'description' => $description,
        'icon' => $icon,
        'link' => $link
    ];

    // Baca file JSON yang ada
    $cards = json_decode(file_get_contents('cards.json'), true);

    // Jika ada ID, cari dan update card yang ada
    if (isset($_POST['id'])) {
        foreach ($cards as &$card) {
            if ($card['id'] === $id) {
                $card = $newCard;
                break;
            }
        }
    } else {
        // Jika tidak ada ID, tambahkan card baru
        $cards[] = $newCard;
    }

    // Simpan kembali ke file JSON
    file_put_contents('cards.json', json_encode($cards));

    header("Location: pengaturan_admin.php");
    exit();
}

// Hapus card berdasarkan ID
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $cards = json_decode(file_get_contents('cards.json'), true);
    $cards = array_filter($cards, function($card) {
        return $card['id'] !== $_GET['id'];
    });
    file_put_contents('cards.json', json_encode(array_values($cards)));
    header("Location: pengaturan_admin.php");
    exit();
}

// Ambil data card untuk edit
$editCard = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $cards = json_decode(file_get_contents('cards.json'), true);
    foreach ($cards as $card) {
        if ($card['id'] === $_GET['id']) {
            $editCard = $card;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - SPIRIT EDUCATION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .icon-preview {
            font-size: 24px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SPIRIT EDUCATION</a>
            <a href="dashboard_admin.php" class="btn btn-light ms-auto">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <!-- Form Tambah/Edit Card -->
    <div class="form-container">
        <h2 class="text-center mb-4"><?php echo $editCard ? 'Edit Card' : 'Tambah Card Baru'; ?></h2>
        <form method="POST" action="pengaturan_admin.php">
            <?php if ($editCard): ?>
                <input type="hidden" name="id" value="<?php echo $editCard['id']; ?>">
            <?php endif; ?>
            <div class="mb-3">
                <label for="title" class="form-label">Judul Card</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo $editCard ? $editCard['title'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <input type="text" class="form-control" id="description" name="description" value="<?php echo $editCard ? $editCard['description'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="icon" class="form-label">Ikon (Font Awesome)</label>
                <div class="input-group">
                    <select class="form-select" id="icon" name="icon" required>
                        <option value="">Pilih Ikon</option>
                        <option value="fas fa-users" <?php echo ($editCard && $editCard['icon'] === 'fas fa-users') ? 'selected' : ''; ?>>Users</option>
                        <option value="fas fa-book" <?php echo ($editCard && $editCard['icon'] === 'fas fa-book') ? 'selected' : ''; ?>>Book</option>
                        <option value="fas fa-cog" <?php echo ($editCard && $editCard['icon'] === 'fas fa-cog') ? 'selected' : ''; ?>>Cog</option>
                        <option value="fas fa-chart-line" <?php echo ($editCard && $editCard['icon'] === 'fas fa-chart-line') ? 'selected' : ''; ?>>Chart Line</option>
                        <option value="fas fa-calendar" <?php echo ($editCard && $editCard['icon'] === 'fas fa-calendar') ? 'selected' : ''; ?>>Calendar</option>
                        <option value="fas fa-envelope" <?php echo ($editCard && $editCard['icon'] === 'fas fa-envelope') ? 'selected' : ''; ?>>Envelope</option>
                    </select>
                    <span class="input-group-text icon-preview">
                        <i id="iconPreview" class="<?php echo $editCard ? $editCard['icon'] : 'fas fa-question'; ?>"></i>
                    </span>
                </div>
            </div>
            <div class="mb-3">
                <label for="link" class="form-label">Link Tujuan</label>
                <input type="text" class="form-control" id="link" name="link" value="<?php echo $editCard ? $editCard['link'] : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100"><?php echo $editCard ? 'Update Card' : 'Tambah Card'; ?></button>
        </form>
    </div>

    <!-- Daftar Card -->
    <div class="container mt-5">
        <h3 class="mb-4">Daftar Card</h3>
        <div class="row">
            <?php
            $cards = json_decode(file_get_contents('cards.json'), true);
            foreach ($cards as $card): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-3">
                                <div class="card-icon">
                                    <i class="<?php echo $card['icon']; ?>"></i>
                                </div>
                                <div>
                                    <h5 class="card-title"><?php echo $card['title']; ?></h5>
                                    <p class="card-text"><?php echo $card['description']; ?></p>
                                </div>
                            </div>
                            <div class="mt-3">
                            <button href="pengaturan_admin.php?action=edit&id=<?php echo $card['id']; ?>"  type="button" class="btn btn-sm btn-warning">Edit</button>  
                                <a href="pengaturan_admin.php?action=delete&id=<?php echo $card['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus card ini?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update ikon preview saat memilih ikon
        document.getElementById('icon').addEventListener('change', function() {
            document.getElementById('iconPreview').className = this.value;
        });
    </script>
</body>
</html>