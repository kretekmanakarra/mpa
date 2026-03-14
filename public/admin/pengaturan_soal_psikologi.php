<!DOCTYPE html>
<html lang="id" class="transition-all duration-300">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengaturan Paket</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          keyframes: {
            fadeIn: {
              '0%': { opacity: 0 },
              '100%': { opacity: 1 }
            }
          },
          animation: {
            fadeIn: 'fadeIn 1s ease-out'
          }
        }
      }
    };
  </script>
</head>

<body class="bg-gradient-to-br from-indigo-100 via-white to-pink-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 flex items-center justify-center min-h-screen font-sans transition-all duration-300">

  <!-- Tombol kembali & toggle dark mode -->
  <div class="absolute top-6 left-6 flex gap-4">
    <button onclick="location.href='pengaturan_soal_paket_psikologi.php'"
      class="bg-indigo-500 text-white py-2 px-5 rounded-full shadow hover:bg-indigo-700 transition">
      ← Kembali
    </button>
    <button onclick="document.documentElement.classList.toggle('dark')"
      class="bg-gray-300 dark:bg-gray-700 text-gray-900 dark:text-white py-2 px-4 rounded-full shadow hover:bg-gray-400 dark:hover:bg-gray-600 transition">
      🌙/☀️
    </button>
  </div>

  <!-- Container utama -->
  <div class="container mx-auto px-6 py-10 flex flex-col items-center animate-fadeIn">
    <h1 class="text-4xl font-extrabold text-gray-800 dark:text-white text-center mb-10 tracking-wide">
      Pengaturan Soal Psikologi
    </h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8 w-full max-w-6xl">

      <!-- Card -->
      <div onclick="location.href='atur_soal_kecerdasan.php'"
        class="cursor-pointer bg-white dark:bg-gray-800 rounded-3xl p-8 text-center shadow-xl transition-all transform hover:scale-105 hover:shadow-2xl card">
        <div class="mb-3">
          <!-- Heroicon (Academic Cap) -->
          <svg class="w-10 h-10 mx-auto text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 14l9-5-9-5-9 5 9 5zm0 0v6" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-blue-500 mb-1">KECERDASAN</h2>
        <p class="text-gray-600 dark:text-gray-300 font-light">Kelola soal-soal tes kecerdasan</p>
      </div>

      <!-- Kepribadian -->
      <div onclick="location.href='atur_soal_kepribadian.php'"
        class="cursor-pointer bg-white dark:bg-gray-800 rounded-3xl p-8 text-center shadow-xl transition-all transform hover:scale-105 hover:shadow-2xl card">
        <div class="mb-3">
          <!-- Heroicon (User Group) -->
          <svg class="w-10 h-10 mx-auto text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 20h5v-2a4 4 0 00-4-4h-1m-6 6v-2a4 4 0 00-4-4H4a4 4 0 00-4 4v2h5m4-16a4 4 0 110 8 4 4 0 010-8z" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-green-500 mb-1">KEPRIBADIAN</h2>
        <p class="text-gray-600 dark:text-gray-300 font-light">Kelola soal-soal kepribadian</p>
      </div>

      <!-- Kecermatan -->
      <div onclick="location.href='atur_soal_kecermatan.php'"
        class="cursor-pointer bg-white dark:bg-gray-800 rounded-3xl p-8 text-center shadow-xl transition-all transform hover:scale-105 hover:shadow-2xl card">
        <div class="mb-3">
          <svg class="w-10 h-10 mx-auto text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m4-12h-4a4 4 0 00-8 0H3v2h18V5z" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-yellow-500 mb-1">KECERMATAN</h2>
        <p class="text-gray-600 dark:text-gray-300 font-light">Kelola soal-soal kecermatan</p>
      </div>

      <!-- Passhand -->
      <div onclick="location.href='atur_soal_passhand.php'"
        class="cursor-pointer bg-white dark:bg-gray-800 rounded-3xl p-8 text-center shadow-xl transition-all transform hover:scale-105 hover:shadow-2xl card">
        <div class="mb-3">
          <svg class="w-10 h-10 mx-auto text-pink-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-pink-500 mb-1">PASSHAND</h2>
        <p class="text-gray-600 dark:text-gray-300 font-light">Kelola soal-soal passhand</p>
      </div>

      <!-- Tryout -->
      <div onclick="location.href='manage_soal_tryout.php'"
        class="cursor-pointer bg-white dark:bg-gray-800 rounded-3xl p-8 text-center shadow-xl transition-all transform hover:scale-105 hover:shadow-2xl card">
        <div class="mb-3">
          <svg class="w-10 h-10 mx-auto text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 10h11M9 21V3m4 18h4a2 2 0 002-2v-5a2 2 0 00-2-2h-4" />
          </svg>
        </div>
        <h2 class="text-2xl font-semibold text-purple-500 mb-1">TRYOUT</h2>
        <p class="text-gray-600 dark:text-gray-300 font-light">Kelola soal-soal tryout</p>
      </div>

    </div>
  </div>
</body>
</html>
