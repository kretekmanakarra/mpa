<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config.php"; // Database connection

// Check if user ID is provided
if (!isset($_GET['id'])) {
    header("Location: view_users.php");
    exit();
}

$user_id = intval($_GET['id']); // Sanitize input
$query = "SELECT id, username, phone, gender, is_admin, kelas_bimbel, last_activity, current_activity FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt); // Get the result set first
$user = mysqli_fetch_assoc($result); // Then fetch from the result set

if (!$user) {
    $_SESSION['error'] = "Pengguna tidak ditemukan";
    header("Location: view_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .detail-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .detail-header {
            background-color: #0d6efd;
            color: white;
            padding: 15px 20px;
        }
        .detail-table {
            margin-bottom: 0;
        }
        .detail-table th {
            width: 30%;
            background-color: #f8f9fa;
        }
        .gender-icon {
            font-size: 1.2rem;
            margin-right: 8px;
        }
        .male-icon {
            color: #0d6efd;
        }
        .female-icon {
            color: #d63384;
        }
        .badge {
            font-size: 0.9rem;
            padding: 5px 10px;
        }
        .activity-badge {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="detail-card">
                <div class="detail-header">
                    <h3 class="mb-0"><i class="fas fa-user-circle me-2"></i>Detail Pengguna</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table detail-table">
                        <tr>
                            <th>ID Pengguna</th>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                        </tr>
                        <tr>
                            <th>Username</th>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                        </tr>
                        <tr>
                            <th>Nomor HP</th>
                            <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                <?php if ($user['gender'] === 'Laki-laki'): ?>
                                    <i class="fas fa-mars gender-icon male-icon"></i> Laki-laki
                                <?php else: ?>
                                    <i class="fas fa-venus gender-icon female-icon"></i> Perempuan
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge <?php echo $user['is_admin'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $user['is_admin'] ? 'Admin' : 'Siswa'; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Kelas Bimbel</th>
                            <td><?php echo htmlspecialchars($user['kelas_bimbel'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <th>Aktivitas Terakhir</th>
                            <td>
                                <?php if ($user['current_activity']): ?>
                                    <span class="badge bg-primary activity-badge"><?php echo htmlspecialchars($user['current_activity']); ?></span>
                                    <div class="text-muted small mt-1">
                                        <?php echo date('d M Y H:i', strtotime($user['last_activity'])); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-secondary activity-badge">Tidak aktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="view_users.php" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>