<?php
header('Content-Type: application/json');
require_once '../../src/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['error' => 'Metode request tidak valid.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';
$confirm_password = $data['confirm_password'] ?? '';
$referral_code = $data['referral_code'] ?? '';

// --- Validasi Input ---
if (empty($username) || empty($password) || empty($confirm_password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Semua field wajib diisi.']);
    exit;
}

if ($password !== $confirm_password) {
    http_response_code(400);
    echo json_encode(['error' => 'Password dan konfirmasi password tidak cocok.']);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['error' => 'Password minimal harus 6 karakter.']);
    exit;
}

// --- Validasi Duplikasi Username ---
$stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt_check->bind_param("s", $username);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    http_response_code(409); // Conflict
    echo json_encode(['error' => 'Username sudah terdaftar. Silakan pilih username lain.']);
    $stmt_check->close();
    exit;
}
$stmt_check->close();

// --- Proses Registrasi ---
try {
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate referral code unik untuk pengguna baru
    $new_referral_code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

    $conn->begin_transaction();

    $stmt_insert = $conn->prepare("INSERT INTO users (username, password, referral_code, referred_by) VALUES (?, ?, ?, ?)");
    $stmt_insert->bind_param("ssss", $username, $hashed_password, $new_referral_code, $referral_code);
    $stmt_insert->execute();
    $stmt_insert->close();

    $conn->commit();

    http_response_code(201); // Created
    echo json_encode(['success' => 'Registrasi berhasil! Anda akan diarahkan ke halaman login.']);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Terjadi kesalahan pada server. Silakan coba lagi nanti.', 'detail' => $e->getMessage()]);
}

$conn->close();
?>