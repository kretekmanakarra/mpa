<?php
session_start();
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

if (!isset($_GET['tryout_id'])) {
    die("ID tryout tidak ditemukan.");
}

$tryout_id = $_GET['tryout_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM jawaban_tryout WHERE tryout_id = :tryout_id");
    $stmt->bindParam(':tryout_id', $tryout_id, PDO::PARAM_INT);
    $stmt->execute();
    $jawabanTryout = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil jawaban: " . $e->getMessage());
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

<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white p-6 shadow-lg rounded-lg">
        <h1 class="text-2xl font-bold text-center mb-4">Hasil Jawaban Tryout</h1>
        
        <table class="w-full border border-gray-300 rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-gray-200 text-gray-700 text-sm">
                    <th class="p-2">No</th>
                    <th class="p-2">Soal</th>
                    <th class="p-2">Jawaban Anda</th>
                    <th class="p-2">Jawaban Benar</th>
                    <th class="p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($jawabanTryout)) : ?>
                    <?php foreach ($jawabanTryout as $index => $jawaban) : ?>
                        <tr class="text-center text-sm bg-white hover:bg-gray-50">
                            <td class="p-2 border"><?php echo $index + 1; ?></td>
                            <td class="p-2 border"><?php echo htmlspecialchars($jawaban['soal']); ?></td>
                            <td class="p-2 border"><?php echo htmlspecialchars($jawaban['jawaban_user']); ?></td>
                            <td class="p-2 border"><?php echo htmlspecialchars($jawaban['jawaban_benar']); ?></td>
                            <td class="p-2 border">
                                <?php if ($jawaban['jawaban_user'] === $jawaban['jawaban_benar']) : ?>
                                    <span class="text-green-500 font-bold">Benar</span>
                                <?php else : ?>
                                    <span class="text-red-500 font-bold">Salah</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">Belum ada jawaban yang disimpan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-5 text-center">
            <a href="riwayat_tryout.php" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
