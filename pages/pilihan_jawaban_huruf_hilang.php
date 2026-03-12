<?php
session_start();

// Setup database connection
$host = 'localhost';
$dbname = 'cat_simulation';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Ambil user ID dari session atau sumber lain
$userId = 1; // Ganti dengan user ID yang sesuai dari session

// Ambil hanya jawaban yang telah dipilih oleh pengguna
try {
    $stmt = $pdo->prepare("
        SELECT 
            s.id_soal, 
            s.soal, 
            h.jawaban_user, 
            s.jawaban_benar,
            CASE 
                WHEN h.jawaban_user = s.jawaban_benar THEN 'Benar' 
                ELSE 'Salah' 
            END AS status
        FROM hasil_jawaban_huruf_hilang h
        JOIN soal_huruf_hilang s ON h.id_soal = s.id_soal
        WHERE h.user_id = :user_id
        ORDER BY s.id_soal
    ");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $answers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data jawaban: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Jawaban</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-10">
        <h1 class="text-3xl font-bold text-center mb-6">Hasil Jawaban Anda</h1>

        <!-- Display answers with correctness -->
        <div class="overflow-x-auto shadow-lg rounded-lg">
            <table class="min-w-full bg-white border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 border-b text-left">No.</th>
                        <th class="px-4 py-2 border-b text-left">Soal</th>
                        <th class="px-4 py-2 border-b text-center">Jawaban Anda</th>
                        <th class="px-4 py-2 border-b text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($answers)) : ?>
                        <?php foreach ($answers as $index => $answer): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-b"><?= $index + 1 ?></td>
                                <td class="px-4 py-2 border-b"><?= htmlspecialchars($answer['soal']) ?></td>
                                <td class="px-4 py-2 border-b text-center"><?= htmlspecialchars($answer['jawaban_user']) ?></td>
                                <td class="px-4 py-2 border-b text-center 
                                    <?= $answer['status'] == 'Benar' ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= htmlspecialchars($answer['status']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center text-gray-500">
                                Tidak ada jawaban yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Button to go back to home -->
        <div class="text-center mt-6">
            <a href="hasil_jawaban_huruf_hilang.php" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Kembali</a>
        </div>
    </div>
</body>
</html>
