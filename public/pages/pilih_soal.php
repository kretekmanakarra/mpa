<?php
// Menghubungkan ke database
$conn = mysqli_connect('localhost', 'root', '', 'cat_simulation');

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Query untuk mendapatkan semua soal
$query = "SELECT id, question_text FROM questions";
$result = mysqli_query($conn, $query);

// Memeriksa apakah query berhasil
if ($result && mysqli_num_rows($result) > 0) {
    echo "<h2>Pilih Soal untuk Penjelasan</h2>";
    echo "<div class='button-grid'>";
    // Loop melalui setiap soal dan buat tombol untuknya
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<button onclick=\"location.href='penjelasan_soal.php?id=" . $row['id'] . "'\">Soal " . $row['id'] . "</button><br>";
    }
    echo "</div>";
} else {
    echo "Tidak ada soal yang ditemukan!";
}

// Tutup koneksi database
mysqli_close($conn);
?>
