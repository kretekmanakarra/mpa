<?php
// callback.php - Menerima notifikasi pembayaran dari Duitku
require_once __DIR__ . "/../config.php";

// 1. Ambil API Key (Harus SAMA PERSIS dengan di proses_pembayaran.php)
// Sebaiknya ambil dari database, tapi hardcode dulu untuk tes
$apiKey = '80b0a90ca1cbede22acdc9a894125dbd'; 

// 2. Tangkap Data yang dikirim Duitku
$merchantCode = $_POST['merchantCode'] ?? ''; 
$amount       = $_POST['amount'] ?? ''; 
$merchantOrderId = $_POST['merchantOrderId'] ?? ''; 
$signature    = $_POST['signature'] ?? ''; 
$resultCode   = $_POST['resultCode'] ?? ''; // '00' artinya Sukses
$reference    = $_POST['reference'] ?? ''; 

// Log untuk debugging (Cek file callback_log.txt nanti jika ada error)
$logData = "Time: " . date('Y-m-d H:i:s') . "\n" . 
           "Order: $merchantOrderId | Status: $resultCode | Amount: $amount\n" . 
           "-----------------------------------\n";
file_put_contents('callback_log.txt', $logData, FILE_APPEND);

// 3. Cek Status Pembayaran
if ($resultCode == '00') { // 00 = Berhasil
    
    // 4. Validasi Signature (Keamanan)
    // Rumus: MD5(merchantCode + amount + merchantOrderId + apiKey)
    $params = $merchantCode . $amount . $merchantOrderId . $apiKey;
    $calcSignature = md5($params);

    if ($signature == $calcSignature) {
        // SIGNATURE COCOK! Data valid dari Duitku.
        
        // 5. Ekstrak ID User dari MerchantOrderId
        // Format kita tadi: MPA-{ID}-{TIMESTAMP} (Contoh: MPA-5-1678899)
        // Kita perlu ambil angka '5' saja.
        $parts = explode('-', $merchantOrderId);
        $userId = $parts[1] ?? 0; // Ambil bagian tengah

        if ($userId > 0) {
            // 6. Update Database: Aktifkan User!
            $update = mysqli_query($conn, "UPDATE users SET is_active = 1 WHERE id = '$userId'");
            
            if ($update) {
                // Beritahu Duitku bahwa kita sudah terima & proses
                echo json_encode(['status' => 'OK', 'message' => 'User activated']);
            } else {
                http_response_code(500); // Gagal update DB
                echo "DB Error";
            }
        } else {
            echo "Invalid Order ID format";
        }

    } else {
        // Signature tidak cocok! Jangan diproses (potensi hacker)
        http_response_code(400);
        echo "Bad Signature";
    }

} else {
    // Pembayaran Gagal / Expired
    echo "Payment Failed or Expired";
}
?>