<?php
require_once __DIR__ . "/../koneksi.php";

// Cek apakah variabel $conn sudah ada dari include
if (!isset($conn)) {
    die("Error: Variabel konesi \$conn tidak ditemukan. Periksa file koneksi.php Anda.");
}

$soal_array = [
    "Saya mudah merasa gugup saat bertemu orang baru.", "Saya lebih suka bekerja sendirian daripada dalam tim.",
    "Saya sering merasa cemas tanpa alasan yang jelas.", "Saya selalu datang tepat waktu dalam setiap janji.",
    "Saya sulit memaafkan kesalahan orang lain.", "Saya merasa senang saat melihat orang lain sukses.",
    "Saya sering menunda pekerjaan hingga mendekati tenggat waktu.", "Saya tetap tenang meskipun di bawah tekanan.",
    "Saya sering merasa bahwa hidup ini tidak adil.", "Saya suka mencoba hal-hal baru yang menantang.",
    "Saya mudah tersinggung oleh kritik orang lain.", "Saya selalu merencanakan kegiatan dengan matang.",
    "Saya merasa lelah meskipun tidak melakukan aktivitas berat.", "Saya berani mengakui kesalahan yang saya perbuat.",
    "Saya merasa sulit untuk berkonsentrasi pada satu tugas.", "Saya suka menolong orang lain tanpa imbalan.",
    "Saya sering merasa kesepian di tengah keramaian.", "Saya yakin dengan kemampuan yang saya miliki.",
    "Saya mudah marah jika keinginan tidak terpenuhi.", "Saya selalu menjaga kebersihan lingkungan.",
    "Saya sering merasa ragu saat mengambil keputusan.", "Saya senang berinteraksi dengan orang baru.",
    "Saya pernah mengambil barang yang bukan milik saya.", "Saya selalu menyelesaikan apa yang telah dimulai.",
    "Saya sering merasa orang lain membicarakan saya.", "Saya dapat mengendalikan emosi dengan baik.",
    "Saya merasa sulit beradaptasi di lingkungan baru.", "Saya jujur dalam segala situasi.",
    "Saya sering merasa putus asa menghadapi masalah.", "Saya suka mengikuti aturan yang ditetapkan.",
    "Saya merasa bosan dengan rutinitas sehari-hari.", "Saya menghargai pendapat orang lain.",
    "Saya sering merasa pusing saat banyak tugas.", "Saya memiliki tujuan hidup yang jelas.",
    "Saya sulit mengendalikan nafsu makan.", "Saya disiplin dalam menjalankan ibadah.",
    "Saya merasa menyesal setelah mengambil tindakan.", "Saya percaya kerja keras adalah kunci sukses.",
    "Saya mudah percaya pada orang baru dikenal.", "Saya tidak suka keramaian.",
    "Saya sering merasa minder dengan pencapaian orang lain.", "Saya selalu berusaha memberikan yang terbaik.",
    "Saya sulit tidur karena memikirkan pekerjaan.", "Saya senang berbagi pengetahuan.",
    "Saya sering merasa tidak berdaya.", "Saya mampu bekerja dalam situasi bising.",
    "Saya suka menyalahkan diri sendiri atas kegagalan.", "Saya mematuhi rambu lalu lintas.",
    "Saya sering merasa ingin marah tanpa sebab.", "Saya optimis menghadapi masa depan.",
    "Saya merasa terbebani tanggung jawab besar.", "Saya suka mengatur orang lain.",
    "Saya tidak nyaman jika pekerjaan belum selesai.", "Saya sering ingin berhenti dari pekerjaan.",
    "Saya mudah memaafkan diri sendiri.", "Saya sering merasa iri dengan teman.",
    "Saya selalu berpamitan saat pergi.", "Saya sulit berkata tidak kepada orang lain.",
    "Saya percaya keberuntungan daripada kerja keras.", "Saya mampu menjaga rahasia orang lain.",
    "Saya sering merasa bahwa saya tidak berguna.", "Saya memperhatikan detail dalam pekerjaan.",
    "Saya sering gugup berbicara di depan umum.", "Saya selalu mengembalikan barang pinjaman.",
    "Saya merasa sulit untuk bersosialisasi.", "Saya menyukai tantangan pekerjaan.",
    "Saya sering merasa sedih tanpa sebab.", "Saya mampu memimpin tim dengan efektif.",
    "Saya sering merasa terburu-buru.", "Saya menghormati orang yang lebih tua.",
    "Saya sering merasa takut akan masa depan.", "Saya selalu berkata sopan kepada siapapun.",
    "Saya merasa sulit membagi waktu dengan baik.", "Saya senang belajar hal teknologi.",
    "Saya sering merasa bahwa saya selalu benar.", "Saya dapat menerima kegagalan.",
    "Saya sering tegang saat menghadapi ujian.", "Saya selalu menjaga kerapian pakaian.",
    "Saya merasa sulit memercayai orang lain.", "Saya suka mencari solusi kreatif.",
    "Saya sering merasa cepat lelah secara mental.", "Saya konsisten dengan ucapan saya.",
    "Saya merasa tidak dihargai lingkungan.", "Saya senang jika diajak bekerja sama.",
    "Saya sering meragukan kemampuan diri sendiri.", "Saya selalu menyelesaikan tugas tepat waktu.",
    "Saya merasa sulit konsentrasi di tempat ramai.", "Saya suka memberikan pujian.",
    "Saya sering bingung dengan perasaan sendiri.", "Saya disiplin menjaga kesehatan.",
    "Saya merasa bahwa hidup ini sangat berat.", "Saya mampu beradaptasi cepat.",
    "Saya sering merasa ingin menyendiri.", "Saya berani mengambil risiko untuk maju.",
    "Saya merasa orang lain lebih baik dari saya.", "Saya jujur melaporkan hasil pekerjaan.",
    "Saya cemas jika rencana tidak lancar.", "Saya suka menjalin pertemanan luas.",
    "Saya sering merasa ingin menyerah.", "Saya yakin menyelesaikan tes ini dengan baik."
];

$count = 0;
foreach ($soal_array as $idx => $txt) {
    $no = $idx + 1;
    $stmt = $conn->prepare("INSERT INTO soal_passhand (nomor, pertanyaan) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE pertanyaan = VALUES(pertanyaan)");
    $stmt->bind_param("is", $no, $txt);
    if($stmt->execute()) $count++;
}

echo "<h2>Berhasil!</h2>";
echo "Total $count soal telah dimasukkan ke database <b>cat_simulation</b>.";
?>