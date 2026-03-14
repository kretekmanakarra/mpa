<?php
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized', 'message' => 'Sesi tidak valid.']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = (int)$_SESSION['user_id'];

//======================================================================
// HANDLE PROFILE UPDATE (POST REQUEST)
//======================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $new_username = trim($input['username'] ?? '');
    $new_email    = trim($input['email']    ?? '');
    $new_password = trim($input['password'] ?? '');
    $new_polda    = trim($input['polda']    ?? '');

    $errors = [];
    if (empty($new_username)) $errors[] = "Username tidak boleh kosong.";
    if (empty($new_email) || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";

    // Validate username uniqueness
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $stmt_check->bind_param("si", $new_username, $user_id);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        $errors[] = "Username sudah digunakan.";
    }
    $stmt_check->close();

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['error' => 'Validasi gagal', 'messages' => $errors]);
        exit;
    }

    // Build query based on whether password is being updated
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt_update = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, alamat = ? WHERE id = ?");
        $stmt_update->bind_param("ssssi", $new_username, $new_email, $hashed_password, $new_polda, $user_id);
    } else {
        $stmt_update = $conn->prepare("UPDATE users SET username = ?, email = ?, alamat = ? WHERE id = ?");
        $stmt_update->bind_param("sssi", $new_username, $new_email, $new_polda, $user_id);
    }

    if ($stmt_update->execute()) {
        $_SESSION['username'] = $new_username; // Update session value
        echo json_encode(['success' => true, 'message' => 'Profil berhasil diperbarui.']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database error', 'message' => 'Gagal menyimpan perubahan ke database.']);
    }
    $stmt_update->close();
    $conn->close();
    exit;
}

//======================================================================
// HANDLE FETCH PROFILE (GET REQUEST)
//======================================================================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt_user = $conn->prepare("SELECT id, username, email, phone, alamat as polda, package, elo_rating, referral_code, max_daily_login, login_count, expiry_date, created_at FROM users WHERE id = ?");
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $userData = $stmt_user->get_result()->fetch_assoc();
    $stmt_user->close();

    if (!$userData) {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        exit;
    }

    $response = [
        'id' => (int)$userData['id'],
        'username' => $userData['username'],
        'email' => $userData['email'],
        'phone' => $userData['phone'],
        'polda' => $userData['polda'],
        'package' => $userData['package'] ?? 'Gratis',
        'elo_rating' => (int)($userData['elo_rating'] ?? 1000),
        'referral_code' => $userData['referral_code'] ?? 'N/A',
        'max_daily_login' => (int)($userData['max_daily_login'] ?? 0),
        'login_count' => (int)($userData['login_count'] ?? 0),
        'expiry_date' => $userData['expiry_date'] ? date('d M Y', strtotime($userData['expiry_date'])) : 'Selamanya',
        'join_date' => $userData['created_at'] ? date('d F Y', strtotime($userData['created_at'])) : '-'
    ];

    $conn->close();
    echo json_encode($response);
    exit;
}
?>