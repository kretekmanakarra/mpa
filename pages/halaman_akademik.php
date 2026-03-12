<?php
$host = 'localhost';
$user = 'mpan1697_cat_simulation';
$password = 'Mamuju01@';
$database = 'mpan1697_cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil status dan data dari database
$sql = "SELECT * FROM kontrol_card";
$result = $conn->query($sql);
$db_cards = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Simpan status berdasarkan nama_card agar mudah dipanggil
        $db_cards[$row['nama_card']] = $row['status'];
    }
}

// Konfigurasi visual tetap di dalam array agar tampilan tetap premium
$categories = [
    'pu' => [
        'title' => 'Pengetahuan Umum',
        'desc' => 'Wawasan seputar isu terkini dan sejarah umum.',
        'icon' => '🧠',
        'color' => 'bg-blue-50 text-blue-600',
        'link' => 'paket_pengetahuan_umum.php'
    ],
    'wk' => [
        'title' => 'Wawasan Kebangsaan',
        'desc' => 'Pancasila, UUD 1945, dan NKRI.',
        'icon' => '🇮🇩',
        'color' => 'bg-emerald-50 text-emerald-600',
        'link' => 'paket_wawasan_kebangsaan.php'
    ],
    'mtk' => [
        'title' => 'Matematika',
        'desc' => 'Logika numerik dan berhitung cepat.',
        'icon' => '➗',
        'color' => 'bg-rose-50 text-rose-600',
        'link' => 'paket_mtk.php'
    ],
    'bi' => [
        'title' => 'Bahasa Inggris',
        'desc' => 'Grammar, vocabulary, dan reading.',
        'icon' => '🇬🇧',
        'color' => 'bg-amber-50 text-amber-600',
        'link' => 'paket_bahasa_inggris.php'
    ],
    'bhasa_indonesia' => [
        'title' => 'Bahasa Indonesia',
        'desc' => 'Ejaan, struktur kalimat, dan paragraf.',
        'icon' => '📘',
        'color' => 'bg-indigo-50 text-indigo-600',
        'link' => 'halaman_bahasa_indonesia.php'
    ],
    'bakomsus' => [
        'title' => 'Bakomsus TI',
        'desc' => 'Kompetensi teknis Teknologi Informasi.',
        'icon' => '💻',
        'color' => 'bg-slate-100 text-slate-600',
        'link' => '#' // Ganti jika sudah ada file-nya
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CAT Polri - Professional Edition</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #fcfcfd; min-height: 100vh; }
    .pro-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .pro-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
      border-color: #3b82f6;
    }
    .stagger-load { animation: fadeIn 0.7s ease forwards; opacity: 0; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
  </style>
</head>
<body class="antialiased text-slate-900">

  <nav class="w-full max-w-7xl mx-auto px-6 py-8 flex justify-between items-center">
    <a href="kategori_polri.php" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-all flex items-center gap-2">
      ← Beranda
    </a>
  </nav>

  <main class="max-w-6xl mx-auto px-6 pb-20">
    <header class="text-center mb-16 stagger-load">
      <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-slate-900 mb-4">
        Simulasi Akademik <span class="text-blue-600">Polri</span>
      </h1>
      <p class="text-slate-500 text-lg max-w-2xl mx-auto">Pilih kategori ujian untuk memulai simulasi sistem CAT.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $index = 0;
      foreach ($categories as $key => $cat) {
        // LOGIKA KONTROL: Cek apakah card ini aktif di database
        // Jika tidak ada di DB, default kita anggap 'aktif' atau sesuaikan kebutuhan
        $status = isset($db_cards[$key]) ? $db_cards[$key] : 'aktif';
        
        if ($status !== 'nonaktif') { // Hanya tampilkan jika tidak nonaktif
            $delay = $index * 100;
            echo "
            <div class='pro-card p-8 flex flex-col items-start stagger-load' style='animation-delay: {$delay}ms'>
              <div class='w-14 h-14 mb-6 rounded-2xl flex items-center justify-center {$cat['color']} text-2xl'>
                {$cat['icon']}
              </div>
              
              <h3 class='text-xl font-bold text-slate-800 mb-2'>{$cat['title']}</h3>
              <p class='text-slate-500 text-sm leading-relaxed mb-8'>{$cat['desc']}</p>
              
              <a href='{$cat['link']}' class='mt-auto inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors'>
                Mulai Latihan
                <svg class='ml-2 w-4 h-4' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M9 5l7 7-7 7'/></svg>
              </a>
            </div>
            ";
            $index++;
        }
      }
      ?>
    </div>
  </main>

</body>
</html>