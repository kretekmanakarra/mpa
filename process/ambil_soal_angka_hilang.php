<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cat_simulation";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil nomor soal dari query parameter
$nomor = isset($_GET['nomor']) ? intval($_GET['nomor']) : 1;

// Query untuk mengambil soal dan jawaban benar dari tabel
$sql = "SELECT * FROM soal_angka_hilang WHERE id_soal = $nomor"; // Sesuaikan dengan nama tabel dan kolom Anda
$result = $conn->query($sql);

// Memeriksa apakah ada hasil
if ($result && $result->num_rows > 0) {
    // Mengambil data soal
    $row = $result->fetch_assoc();
    
    // Menyiapkan data untuk dikembalikan, termasuk jawaban benar
    $data = [
        'question' => $row['soal'], // Ganti dengan nama kolom soal
        'options' => [
            ['text' => $row['jawaban_a']], // Ganti dengan nama kolom jawaban
            ['text' => $row['jawaban_b']],
            ['text' => $row['jawaban_c']],
            ['text' => $row['jawaban_d']],
            ['text' => $row['jawaban_e']], // Jika ada pilihan E
        ],
        'correctAnswer' => $row['jawaban_benar'] // Mengambil jawaban benar
    ];
    
    // Mengembalikan data dalam format JSON
    echo json_encode($data);
} else {
    // Mengembalikan pesan error jika soal tidak ditemukan
    echo json_encode(['error' => 'Tidak ada soal yang ditemukan.']);
}

// Menutup koneksi
$conn->close();
?>
