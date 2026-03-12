<!DOCTYPE html>
<html lang="id" class="transition-all duration-300">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pilih Tipe Soal Psikologi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          keyframes: {
            fadeIn: {
              '0%': { opacity: 0, transform: 'translateY(-15px)' },
              '100%': { opacity: 1, transform: 'translateY(0)' }
            }
          },
          animation: {
            fadeIn: 'fadeIn 1s ease-out'
          }
        }
      }
    };
  </script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-gray-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen flex justify-center items-center transition-all duration-300">

  <!-- Tombol kembali dan toggle dark mode -->
  <div class="absolute top-6 left-6 flex gap-4">
    <button onclick="location.href='pengaturan_akademik.php'"
      class="bg-blue-600 text-white py-2 px-6 rounded-lg shadow-md hover:bg-blue-800 transition btn-glow">
      ← Kembali
    </button>
    <button onclick="document.documentElement.classList.toggle('dark')"
      class="bg-gray-300 dark:bg-gray-700 text-gray-900 dark:text-white py-2 px-4 rounded-lg shadow hover:bg-gray-400 dark:hover:bg-gray-600 transition">
      🌙 / ☀️
    </button>
  </div>

  <!-- Konten utama -->
  <div class="flex flex-col justify-center items-center text-center animate-fadeIn">
    <h1 class="text-4xl font-extrabold text-gray-800 dark:text-white mb-8">Pengaturan PSIKOLOGI</h1>

    <!-- Lottie Animation -->
    <div class="flex justify-center mb-10">
      <lottie-player src="assets/cobot.json" background="transparent" speed="1"
        style="width: 250px; height: 250px;" loop autoplay></lottie-player>
    </div>

    <!-- Pilihan Paket -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
      <!-- Card Soal Psikologi -->
      <div onclick="location.href='pengaturan_soal_psikologi.php'"
        class="card bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl transition-all transform hover:scale-105">
        <div class="w-20 h-20 bg-blue-600 text-white flex items-center justify-center rounded-full mb-4 shadow-lg">
          <!-- Heroicon: Puzzle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 14h6v6H9zM3 3h6v6H3zM15 3h6v6h-6zM3 15h6v6H3z" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-blue-600 dark:text-blue-400 mb-2">PENGATURAN SOAL</h2>
        <p class="text-gray-600 dark:text-gray-300">Kelola soal psikologi dengan mudah.</p>
      </div>

      <!-- Card Paket Psikologi -->
      <div onclick="location.href='pengaturan_paket_psikologi.php'"
        class="card bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl transition-all transform hover:scale-105">
        <div class="w-20 h-20 bg-green-600 text-white flex items-center justify-center rounded-full mb-4 shadow-lg">
          <!-- Heroicon: Collection -->
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 7h18M3 12h18M3 17h18" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-green-600 dark:text-green-400 mb-2">PENGATURAN PAKET</h2>
        <p class="text-gray-600 dark:text-gray-300">Atur paket soal psikologi dengan fleksibel.</p>
      </div>
    </div>
  </div>

</body>

</html>
