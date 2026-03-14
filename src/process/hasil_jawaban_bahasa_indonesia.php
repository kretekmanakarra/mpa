<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Koneksi database
$conn = new mysqli('localhost', 'root', '', 'cat_simulation');
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}

// Ambil ID sesi terbaru beserta hasilnya sekaligus
$stmt = $conn->prepare("
    SELECT 
        waktu_selesai,
        SUM(jawaban_benar) AS total_benar,
        COUNT(*) AS total_soal 
    FROM hasil_bahasa_indonesia 
    WHERE id_user = ? 
    GROUP BY waktu_selesai
    ORDER BY waktu_selesai DESC
    LIMIT 1
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row) {
    $totalBenar = $row['total_benar'];
    $totalSoal = $row['total_soal'];
    $sesiTerbaru = $row['waktu_selesai'];
} else {
    $totalBenar = 0;
    $totalSoal = 0;
    $sesiTerbaru = null;
}

// Hitung skor dengan pengalian 35%
$skorMentah = $totalBenar * 2;
$skorAkhir = $skorMentah * 0.30;

// Threshold kelulusan 60% dari skor maksimal (35% dari total soal)
$skorMaksimal = $totalSoal * 0.30;
$thresholdKelulusan = $skorMaksimal * 0.6; // 60% dari skor maksimal

$statusKelulusan = $skorAkhir >= $thresholdKelulusan ? 'LULUS' : 'TIDAK LULUS';
$warnaStatus = $skorAkhir >= $thresholdKelulusan ? '#28a745' : '#dc3545';
$username = $_SESSION['username'];

// Menghitung persentase nilai keseluruhan
if ($skorMaksimal > 0) {
    $nilaiKeseluruhan = ($skorAkhir / $skorMaksimal) * 50;
} else {
    $nilaiKeseluruhan = 0;  // Atau nilai default lain sesuai kebutuhan
}
// Reset data jika tombol kembali ditekan
if (isset($_POST['reset_action'])) {
    $stmt = $conn->prepare("DELETE FROM hasil_bahasa_indonesia WHERE id_user = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    
    header('Location: halaman_akademik.php');
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Hasil Tes | Premium Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Montserrat:wght@800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Montserrat', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .premium-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .score-circle {
            background: conic-gradient(#fbbf24 <?= $nilaiKeseluruhan * 2 ?>%, #e2e8f0 0);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen pb-12">

    <div class="premium-gradient pt-16 pb-32 px-4 shadow-xl">
        <div class="max-w-5xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <form action="<?= $_SERVER['PHP_SELF']; ?>" method="POST">
                    <input type="hidden" name="reset_action" value="1">
                    <button type="submit" class="group flex items-center text-slate-300 hover:text-white transition-all mb-4">
                        <i class="fas fa-chevron-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Kembali ke Beranda
                    </button>
                </form>
                <h1 class="text-4xl font-heading text-white tracking-tight">HASIL EVALUASI</h1>
                <p class="text-slate-400 mt-1 uppercase tracking-widest text-sm font-semibold">Mata Pelajaran: <span class="text-yellow-500">Bahasa Indonesia</span></p>
            </div>
            
            <div class="text-right hidden md:block">
                <p class="text-slate-400 text-sm">Nama Peserta</p>
                <p class="text-white text-xl font-bold italic"><?= htmlspecialchars($username); ?></p>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 -mt-20">
        <div id="hasil-container" class="glass-card rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
            
            <div class="grid grid-cols-1 lg:grid-cols-3">
                
                <div class="p-8 lg:p-12 bg-white border-b lg:border-b-0 lg:border-r border-slate-100 flex flex-col items-center justify-center text-center">
                    <div class="relative w-48 h-48 mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full score-circle"></div>
                        <div class="absolute inset-4 bg-white rounded-full flex flex-col items-center justify-center shadow-inner">
                            <span class="text-4xl font-black text-slate-800"><?= number_format($skorMentah, 0); ?></span>
                            <span class="text-xs text-slate-400 font-bold uppercase">Skor Akhir</span>
                        </div>
                    </div>
                    
                    <div class="px-6 py-2 rounded-full font-bold text-sm tracking-widest mb-2" 
                         style="background-color: <?= $warnaStatus ?>20; color: <?= $warnaStatus ?>;">
                         <i class="fas <?= $skorAkhir >= $thresholdKelulusan ? 'fa-check-circle' : 'fa-times-circle' ?> mr-2"></i>
                         STATUS: <?= $statusKelulusan; ?>
                    </div>
                    <p class="text-slate-400 text-xs mt-2 italic">Laporan dihasilkan pada: <?= date('d M Y, H:i') ?></p>
                </div>

                <div class="lg:col-span-2 p-8 lg:p-12 bg-slate-50/50">
                    <h3 class="text-slate-800 font-bold text-xl mb-8 flex items-center">
                        <i class="fas fa-chart-line mr-3 text-indigo-600"></i>
                        Analisis Performa
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group hover:shadow-md transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-slate-500 text-sm font-medium">Jawaban Benar</p>
                                    <h4 class="text-3xl font-bold text-emerald-600"><?= $totalBenar; ?> <span class="text-sm text-slate-300 font-normal">/ <?= $totalSoal; ?></span></h4>
                                </div>
                                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500">
                                    <i class="fas fa-check text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group hover:shadow-md transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-slate-500 text-sm font-medium">Nilai Terbobot (30%)</p>
                                    <h4 class="text-3xl font-bold text-indigo-600"><?= number_format($skorAkhir, 1); ?></h4>
                                </div>
                                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-500">
                                    <i class="fas fa-percentage text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="flex justify-between items-end mb-2">
                            <span class="text-sm font-bold text-slate-700 uppercase tracking-tighter">Progress Kelulusan</span>
                            <span class="text-sm font-bold text-slate-500"><?= number_format(($skorAkhir/$skorMaksimal)*100, 1) ?>%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                            <div class="bg-gradient-to-r from-indigo-500 to-blue-400 h-full rounded-full" 
                                 style="width: <?= ($skorAkhir/$skorMaksimal)*100 ?>%"></div>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2 uppercase">*Ambang batas kelulusan minimum adalah <?= number_format($thresholdKelulusan, 1) ?> poin</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-100/50 p-6 flex flex-col sm:flex-row justify-center gap-4">
                <form action="detail_b_indo.php" method="POST" class="w-full sm:w-auto">
                    <button type="submit" class="w-full px-8 py-3 bg-white text-slate-700 font-bold rounded-xl shadow-sm hover:bg-slate-50 border border-slate-200 transition-all flex items-center justify-center">
                        <i class="fas fa-list-alt mr-2 text-indigo-500"></i> Lihat Detail Jawaban
                    </button>
                </form>
                <button onclick="downloadScreenshot()" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all flex items-center justify-center">
                    <i class="fas fa-download mr-2"></i> Simpan Hasil (PNG)
                </button>
            </div>
        </div>
    </div>

    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script>
        function downloadScreenshot() {
            const btn = event.currentTarget;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
            
            html2canvas(document.getElementById("hasil-container"), {
                scale: 2, // Kualitas gambar lebih tajam
                backgroundColor: "#f8fafc"
            }).then(canvas => {
                let link = document.createElement('a');
                link.href = canvas.toDataURL('image/png');
                link.download = 'Sertifikat_Hasil_<?= $username ?>.png';
                link.click();
                btn.innerHTML = '<i class="fas fa-download mr-2"></i> Simpan Hasil (PNG)';
            });
        }
    </script>
</body>
</html>