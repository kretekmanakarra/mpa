<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Paket</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .card {
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }
        .card:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-gray-100 flex items-center justify-center min-h-screen">
    <div class="absolute top-6 left-6">
        <button onclick="location.href='pengaturan_soal_paket_akademik.php'"
            class="bg-blue-600 text-white py-2 px-6 rounded-lg shadow-md hover:bg-blue-800 transition duration-300">
            &#8592; Kembali
        </button>
    </div>
    <div class="container mx-auto px-6 py-10 flex flex-col items-center">
        <h1 class="text-4xl font-extrabold text-gray-900 text-center mb-8">
            Pengaturan Paket
        </h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-12">
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                onclick="location.href='pengaturan_paket_pu.php'">
                <h2 class="text-2xl font-semibold text-blue-600 mb-2">PENGETAHUAN UMUM</h2>
                <p class="text-gray-600">Tambah, Edit, Hapus Paket Pengetahuan Umum</p>
            </div>
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                onclick="location.href='pengaturan_paket_wk.php'">
                <h2 class="text-2xl font-semibold text-green-600 mb-2">WAWASAN KEBANGSAAN</h2>
                <p class="text-gray-600">Tambah, Edit, Hapus Paket Wawasan Kebangsaan!</p>
            </div>
            
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                    onclick="location.href='pengaturan_paket_bi.php'">
                    <h2 class="text-2xl font-semibold text-yellow-600 mb-2">BAHASA INGGRIS</h2>
                    <p class="text-gray-600">Tambah, Edit, Hapus Paket Bahasa Inggris</p>
                </div>

                <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                    onclick="location.href='pengaturan_paket_mtk.php'">
                    <h2 class="text-2xl font-semibold text-red-600 mb-2">MATEMATIKA</h2>
                    <p class="text-gray-600">Tambah, Edit, Hapus Paket Matematika</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>