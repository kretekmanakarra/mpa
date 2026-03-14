<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Lainnya</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <style>
        body {
            background: linear-gradient(45deg, #ff6b6b, #f06595, #845ec2, #0081cf, #00c9a7, #ffc75f);
            background-size: 300% 300%;
            animation: bg-animation 10s infinite alternate;
            color: white;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }
        
        @keyframes bg-animation {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }
        
        .card {
            background: linear-gradient(135deg, rgba(255, 154, 158, 0.9), rgba(250, 208, 196, 0.9));
            border-radius: 15px;
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(255, 154, 158, 0.5);
            backdrop-filter: blur(10px);
            position: relative;
        }
        .card:hover {
            transform: scale(1.1) rotate(-3deg);
            box-shadow: 0 20px 40px rgba(255, 75, 43, 0.7);
        }
        .glow {
            position: absolute;
            top: -10px;
            left: -10px;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            filter: blur(10px);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        .card:hover .glow {
            opacity: 1;
        }
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease-in-out forwards;
        }
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="flex flex-col items-center justify-center min-h-screen text-center">
    <div class="absolute top-6 left-6">
        <button onclick="location.href='pengaturan_paket_psikologi.php'"
            class="bg-gradient-to-r from-purple-600 to-blue-500 text-white py-3 px-8 rounded-lg shadow-xl hover:scale-110 transform transition duration-300">
            &#8592; Kembali
        </button>
    </div>
    <lottie-player src="https://assets4.lottiefiles.com/packages/lf20_yr6zz3wv.json" background="transparent" speed="1" style="width: 350px; height: 350px;" loop autoplay></lottie-player>
    <div class="container mx-auto px-6 py-10 fade-in">
        <h1 class="text-6xl font-extrabold text-white mb-10 bg-black bg-opacity-50 px-6 py-4 rounded-lg shadow-lg animate-pulse">KECERDASAN</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <div class="card-container fade-in" style="animation-delay: 0.2s;">
                <div class="card p-6 cursor-pointer transform hover:scale-110 transition duration-300 relative"
                    onclick="location.href='paket_kecerdasan_akpol.php';">
                    <div class="glow"></div>
                    <h2 class="text-3xl font-bold text-white drop-shadow-lg">AKPOL</h2>
                </div>
            </div>
            <div class="card-container fade-in" style="animation-delay: 0.4s;">
                <div class="card p-6 cursor-pointer transform hover:scale-110 transition duration-300 relative"
                    onclick="location.href='paket_kecerdasan_bintara.php';">
                    <div class="glow"></div>
                    <h2 class="text-3xl font-bold text-white drop-shadow-lg">BINTARA</h2>
                </div>
            </div>
            <div class="card-container fade-in" style="animation-delay: 0.6s;">
                <div class="card p-6 cursor-pointer transform hover:scale-110 transition duration-300 relative"
                    onclick="location.href='paket_kecerdasan_tamtama.php';">
                    <div class="glow"></div>
                    <h2 class="text-3xl font-bold text-white drop-shadow-lg">TAMTAMA</h2>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
