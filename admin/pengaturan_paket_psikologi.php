<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Try Out</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <style>
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h1 {
            animation: bounce 1.5s infinite;
        }

        .card {
            transition: transform 0.4s ease, box-shadow 0.3s ease, background-color 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .card:hover {
            transform: scale(1.08);
            box-shadow: 0px 12px 24px rgba(255, 255, 255, 0.3);
        }

        .back-button {
            transition: all 0.3s ease-in-out;
        }

        .back-button:hover {
            box-shadow: 0px 0px 12px rgba(0, 183, 255, 0.7);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-100 via-blue-200 to-blue flex items-center justify-center min-h-screen text-white">
    <!-- Tombol Kembali -->
    <div class="absolute top-6 left-6">
        <button onclick="location.href='dashboard_admin.php'"
            class="back-button bg-white text-gray-900 py-2 px-6 rounded-lg shadow-lg hover:bg-gray-200 transition duration-300">
            &#8592; Kembali
        </button>
    </div>

    <div class="container mx-auto px-6 py-12 text-center">
        <h1 class="text-5xl font-extrabold text-blue-400 mb-12 drop-shadow-lg">
            Pengaturan Try Out
        </h1>

        <!-- Animasi Lottie -->
        <div class="flex justify-center mb-8">
            <lottie-player src="https://assets8.lottiefiles.com/packages/lf20_kkflmtur.json" background="transparent"
                speed="1" style="width: 250px; height: 250px;" loop autoplay></lottie-player>
        </div>

        <!-- Grid Card -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Paket Kecerdasan -->
            <div class="card bg-white-400 shadow-lg p-8 flex flex-col items-center text-center cursor-pointer transition duration-300 hover:bg-red-500"
                onclick="location.href='paket_kecerdasan.php'">
                <h2 class="text-3xl font-semibold text-red-400 mb-2">KECERDASAN</h2>
                <p class="text-gray-800 transition duration-300 hover:text-white">Tambah, Edit, Hapus Paket Kecerdasan</p>
            </div>

            <!-- Paket Kepribadian -->
            <div class="card bg-white-400 shadow-lg p-8 flex flex-col items-center text-center cursor-pointer transition duration-300 hover:bg-yellow-500"
                onclick="location.href='paket_kepribadian.php'">
                <h2 class="text-3xl font-semibold text-yellow-400 mb-2">KEPRIBADIAN</h2>
                <p class="text-gray-800 transition duration-300 hover:text-white">Tambah, Edit, Hapus Paket Kepribadian</p>
            </div>

            <!-- Paket Kecermatan -->
            <div class="card bg-white-400 shadow-lg p-8 flex flex-col items-center text-center cursor-pointer transition duration-300 hover:bg-blue-500"
                onclick="location.href='paket_kecermatan.php'">
                <h2 class="text-3xl font-semibold text-blue-400 mb-2">KECERMATAN</h2>
                <p class="text-gray-800 transition duration-300 hover:text-white">Tambah, Edit, Hapus Paket Kecermatan</p>
            </div>
        </div>
    </div>
</body>

</html>
