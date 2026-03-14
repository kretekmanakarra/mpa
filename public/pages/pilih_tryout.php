<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tipe Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-gray-100 flex items-center justify-center min-h-screen">
    <div class="absolute top-6 left-6">
        <button onclick="location.href='dashboard_casis.php'"
            class="bg-blue-600 text-white py-2 px-6 rounded-lg shadow-md hover:bg-blue-800 transition duration-300">
            &#8592; Kembali
        </button>
    </div>
    <div class="container mx-auto px-6 py-10 flex flex-col items-center">
        <h1 class="text-4xl font-extrabold text-gray-900 text-center mb-8">
            Pilih Try Out
        </h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-12">
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                onclick="location.href='paket_pengetahuan_umum.php'">
                <div class="w-40 h-16 bg-blue-800 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">POLRI</div>
                <h2 class="text-2xl font-semibold text-blue-600 mb-2">POLRI</h2>
                <p class="text-gray-600">Uji pengetahuan dengan akademik yang menantang!</p>
            </div>
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                onclick="location.href='paket_wawasan_kebangsaan.php'">
                <div class="w-40 h-16 bg-green-800 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">TNI</div>
                <h2 class="text-2xl font-semibold text-green-600 mb-2">TNI</h2>
                <p class="text-gray-600">Tantang dirimu dengan psikologi yang menarik!</p>
            </div>

                <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                    onclick="location.href='paket_bahasa_inggris.php'">
                    <div class="w-90 h-16 bg-red-800 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">KEDINASAN</div>
                    <h2 class="text-2xl font-semibold text-red-600 mb-2">KEDINASAN</h2>
                    <p class="text-gray-600">Tantang dirimu dengan psikologi yang menarik!</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>