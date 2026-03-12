<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: white;
        }
        .card:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-gray-100 flex items-center justify-center min-h-screen">
    <div class="absolute top-6 left-6">
       
    </div>
    <div class="container card bg-white shadow-lg mx-auto px-6 py-10 flex flex-col items-center">
    <img src="uploads/logo_mpc.jpg" class="rounded-circle" width="150" alt="User Avatar">
        <h1 class="text-4xl font-extrabold text-red-900 text-center mb-8">
           Manakarra Police Academy
        </h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-11">
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                onclick="location.href='login.php'">
                <div class="w-40 h-20 bg-red-900 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">Admin</div>
                <h2 class="text-2xl font-semibold text-red-900 mb-2">Login Admin</h2>
                <p class="text-gray-600"></p>
            </div>
            <div class="card bg-white shadow-lg rounded-2xl p-8 flex flex-col items-center text-center cursor-pointer hover:shadow-2xl"
                onclick="location.href='login_user.php'">
                <div class="w-40 h-20 bg-yellow-400 text-white flex items-center justify-center rounded-full mb-4 text-3xl font-bold">Siswa</div>
                <h2 class="text-2xl font-semibold text-yellow-400 mb-2">Login Siswa</h2>
                <p class="text-gray-600"></p>
            </div>

            </div>
        </div>
    </div>
</body>

</html>