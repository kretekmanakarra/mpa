<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM kontrol_card";
$result = $conn->query($sql);
$cards = [];
while ($row = $result->fetch_assoc()) {
    $cards[$row['nama_card']] = $row['status'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Lainnya</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #0f172a, #1e40af, #3b82f6);
            color: white;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 16px;
            cursor: pointer;
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0px 8px 20px rgba(255, 255, 255, 0.3);
        }

        .card.disabled {
            background: rgba(255, 255, 255, 0.2);
            cursor: not-allowed;
            opacity: 0.5;
            pointer-events: none;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="absolute top-6 left-6">
        <button onclick="location.href='kategori_polri.php'"
            class="bg-blue-500 text-white py-2 px-6 rounded-lg shadow-lg hover:bg-blue-700 transition duration-300">
            &#8592; Kembali
        </button>
    </div>
    <div class="container mx-auto px-6 py-10 flex flex-col items-center">
        <h1 class="text-4xl font-extrabold mb-8 text-center">TES LAINNYA</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-12">
            <div class="card <?php echo !$cards['tryout_kecerdasan'] ? 'disabled' : ''; ?>" 
                 onclick="if(<?php echo $cards['tryout_kecerdasan']; ?>) location.href='halaman_passhand.php'">
                <div class="w-20 h-20 bg-blue-600 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">PS</div>
                <h2 class="text-2xl font-semibold text-blue-300 mb-2">PassHand</h2>
                <p class="text-gray-300">Uji pengetahuan dengan passhand yang menantang!</p>
            </div>

            <div class="card <?php echo !$cards['mental_ideologi'] ? 'disabled' : ''; ?>" 
                 onclick="if(<?php echo $cards['mental_ideologi']; ?>) location.href='paket_wawasan_kebangsaan.php'">
                <div class="w-20 h-20 bg-green-500 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">MI</div>
                <h2 class="text-2xl font-semibold text-green-300 mb-2">MENTAL IDEOLOGI</h2>
                <p class="text-gray-300">Tantang dirimu dengan psikologi yang menarik!</p>
            </div>
            <div class="card <?php echo !$cards['pmk'] ? 'disabled' : ''; ?>" 
     onclick="if(<?php echo $cards['pmk']; ?>) location.href='paket_mtk.php'">
    <div class="w-20 h-20 bg-yellow-500 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">PMK</div>
    <h2 class="text-2xl font-semibold text-yellow-300 mb-2">PMK</h2>
    <p class="text-gray-300">Tantang dirimu dengan psikologi yang menarik!</p>
</div>

<div class="card <?php echo !$cards['mb'] ? 'disabled' : ''; ?>" 
     onclick="if(<?php echo $cards['mb']; ?>) location.href='pilih_mode_belajar.php'">
    <div class="w-20 h-20 bg-purple-500 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">MB</div>
    <h2 class="text-2xl font-semibold text-purple-300 mb-2">Mode Belajar</h2>
    <p class="text-gray-300">Pilih metode belajar yang sesuai untukmu!</p>
</div>
        </div>
    </div>
</body>

</html>
