<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$password = "";
$database = "cat_simulation";
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_all'])) {
    $tables = ['hasil_huruf_hilang', 'tryout_kecerdasan', 'tryout_kepribadian'];
    
    foreach ($tables as $table) {
        $sql = "DELETE FROM $table"; // Menghapus semua data dalam tabel
        if (mysqli_query($conn, $sql)) {
            echo "Data pada tabel $table berhasil dihapus.<br>";
        } else {
            echo "Gagal menghapus data pada tabel $table: " . mysqli_error($conn) . "<br>";
        }
    }

    // Redirect ke halaman yang diinginkan
    header("Location: http://localhost/cat/tes_lainnya.php");
    exit(); // Menghentikan eksekusi script setelah redirect
}

mysqli_close($conn);
?>
