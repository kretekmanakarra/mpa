<?php
session_start();

// Cek apakah ada soal di session
if (isset($_SESSION['soal'])) {
    $soal_aktif = $_SESSION['soal'];
    $jawaban_benar = $soal_aktif['jawaban_benar'];
} else {
    echo "<h1>Tidak ada soal aktif!</h1>";
    exit();
}

// Ambil jawaban dari form
if (isset($_POST['jawaban'])) {
    $jawaban = $_POST['jawaban'];

    // Cek apakah jawaban benar
    if ($jawaban === $jawaban_benar) {
        echo "<h1>Selamat! Jawaban Anda benar: $jawaban</h1>";
    } else {
        echo "<h1>Maaf, jawaban Anda salah. Jawaban yang benar adalah: $jawaban_benar</h1>";
    }

    // Ambil soal baru setelah menjawab
    unset($_SESSION['soal']);
} else {
    echo "<h1>Anda belum memilih jawaban!</h1>";
}

?>

<!-- Tombol untuk kembali ke halaman soal -->
<br>
<a href="index.php">
    <button>Kembali ke Soal</button>
</a>
