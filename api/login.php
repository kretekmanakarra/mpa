<?php
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

header('Content-Type: application/json');
session_start();
require '../../src/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Metode tidak diizinkan.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Username dan password wajib diisi.']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        if ($user['is_active'] == 0) {
            http_response_code(403);
            echo json_encode(['error' => 'Akun Anda belum aktif. Hubungi Admin.']);
            exit;
        }

        if (!empty($user['expiry_date']) && time() > strtotime($user['expiry_date'])) {
            $conn->query("UPDATE users SET is_active = 0 WHERE id = " . $user['id']);
            http_response_code(403);
            echo json_encode(['error' => 'Akses Anda telah kedaluwarsa.', 'action' => 'redirect', 'url' => 'expired_session.php']);
            exit;
        }
        
        // All checks passed, create session and send success response
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['package'] = $user['package'];
        $_SESSION['elo_rating'] = $user['elo_rating'] ?? 1000;

        // Determine level
        $elo = (int)$_SESSION['elo_rating'];
        if ($elo < 1200) $level = "Sentinel";
        elseif ($elo < 1500) $level = "Striker";
        elseif ($elo < 1800) $level = "Vanguard";
        elseif ($elo < 2100) $level = "Phantom";
        else $level = "Apex Commander";
        $_SESSION['level_casis'] = $level;

        echo json_encode(['success' => true, 'message' => 'Login berhasil!', 'redirect_url' => 'dashboard_casis.php']);

    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Password yang Anda masukkan salah.']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Username tidak ditemukan.']);
}

$stmt->close();
$conn->close();
?>