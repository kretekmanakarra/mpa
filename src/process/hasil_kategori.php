<?php
require_once __DIR__ . "/../koneksi1.php";
session_start();

if (!isset($_GET['table'])) {
    echo "Kategori tidak ditemukan!";
    exit;
}

$table = $_GET['table'];
$kategori_nama = "";
$tabel_kategori = [
    // Kategori Akademik
    "hasil_pengetahuan_umum" => "Pengetahuan Umum",
    "hasil_pengetahuan_umum_paket2" => "Pengetahuan Umum Paket 2",
    "hasil_pengetahuan_umum_paket3" => "Pengetahuan Umum Paket 3",
    "hasil_pengetahuan_umum_paket4" => "Pengetahuan Umum Paket 4",
    "hasil_pengetahuan_umum_paket5" => "Tryout Pengetahuan Umum",
    "hasil_matematika" => "Matematika",
    "hasil_matematika_paket2" => "Matematika Paket 2",
    "hasil_matematika_paket3" => "Matematika Paket 3",
    "hasil_matematika_paket4" => "Matematika Paket 4",
    "hasil_matematika_paket5" => "Tryout Matematika",
    "hasil_wawasan_kebangsaan" => "Wawasan Kebangsaan",
    "hasil_wawasan_kebangsaan_paket2" => "Wawasan Kebangsaan Paket 2",
    "hasil_wawasan_kebangsaan_paket3" => "Wawasan Kebangsaan Paket 3",
    "hasil_wawasan_kebangsaan_paket4" => "Wawasan Kebangsaan Paket 4",
    "hasil_wawasan_kebangsaan_paket5" => "Tryout Wawasan Kebangsaan",
    "hasil_bahasa_inggris" => "Bahasa Inggris",
    "hasil_bahasa_inggris_paket2" => "Bahasa Inggris Paket 2",
    "hasil_bahasa_inggris_paket3" => "Bahasa Inggris Paket 3",
    "hasil_bahasa_inggris_paket4" => "Bahasa Inggris Paket 4",
    "hasil_bahasa_inggris_paket5" => "Tryout Bahasa Inggris",

    // Kategori Psikologi
    "hasil_kecerdasan" => "Kecerdasan",
    "hasil_kecerdasan_paket2" => "Kecerdasan Paket 2",
    "hasil_kecerdasan_paket3" => "Kecerdasan Paket 3",
    "hasil_kepribadian" => "Kepribadian",
    "hasil_kepribadian_paket2" => "Kepribadian Paket 2",
    "hasil_kepribadian_paket3" => "Kepribadian Paket 3",
    "hasil_kecermatan" => "Kecermatan",
    "hasil_kecermatan_paket2" => "Kecermatan Paket 2",
    "hasil_kecermatan_paket3" => "Kecermatan Paket 3"
];

if (!array_key_exists($table, $tabel_kategori)) {
    echo "Kategori tidak valid!";
    exit;
}

$kategori_nama = $tabel_kategori[$table];

$query = "SELECT u.username, COALESCE(SUM(h.jawaban_benar), 0) AS total_skor 
          FROM users u 
          LEFT JOIN $table h ON u.id = h.id_user 
          GROUP BY u.id, u.username 
          ORDER BY total_skor DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - <?php echo $kategori_nama; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-body: #f8fafc;
            --primary: #4f46e5;
            --primary-light: #eef2ff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 10px 25px -5px rgba(0,0,0,0.05);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: var(--white);
            border-radius: 32px;
            padding: 40px;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .header {
            text-align: center;
            margin-bottom: 48px;
        }

        .header .badge-cat {
            background: var(--primary-light);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .table-container {
            border-radius: 20px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        th {
            padding: 12px 24px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 700;
        }

        tr.row-data {
            background: var(--white);
            transition: all 0.2s ease;
        }

        tr.row-data td {
            padding: 20px 24px;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        tr.row-data td:first-child {
            border-left: 1px solid #f1f5f9;
            border-top-left-radius: 16px;
            border-bottom-left-radius: 16px;
        }

        tr.row-data td:last-child {
            border-right: 1px solid #f1f5f9;
            border-top-right-radius: 16px;
            border-bottom-right-radius: 16px;
        }

        tr.row-data:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            background: #fafafa;
        }

        .rank-box {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.9rem;
        }

        /* Gold, Silver, Bronze Light Theme */
        tr:nth-child(1) .rank-box { background: #fef3c7; color: #b45309; }
        tr:nth-child(2) .rank-box { background: #f1f5f9; color: #475569; }
        tr:nth-child(3) .rank-box { background: #ffedd5; color: #9a3412; }
        .rank-default { color: var(--text-muted); font-weight: 600; padding-left: 12px; }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #f1f5f9;
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            border: 1px solid #e2e8f0;
        }

        .username {
            font-weight: 600;
            color: var(--text-main);
        }

        .score-val {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--primary);
            text-align: right;
            display: block;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 40px;
            padding: 14px 28px;
            background: var(--text-main);
            color: var(--white);
            text-decoration: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
        }

        .btn-back:hover {
            background: #000;
            transform: translateX(-5px);
        }

        @media (max-width: 600px) {
            .card { padding: 24px 16px; border-radius: 20px; }
            .header h1 { font-size: 1.5rem; }
            th { display: none; }
            tr.row-data td { padding: 15px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card">
            <div class="header">
                <span class="badge-cat">Leaderboard</span>
                <h1><?php echo $kategori_nama; ?></h1>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th width="80">Peringkat</th>
                            <th>Nama Peserta</th>
                            <th style="text-align: right;">Skor Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $rank = 1; 
                    while ($row = $result->fetch_assoc()) { 
                        if ($row['total_skor'] > 0) {
                            $initial = strtoupper(substr($row['username'], 0, 1));
                    ?>
                        <tr class="row-data">
                            <td>
                                <?php if($rank <= 3): ?>
                                    <div class="rank-box">
                                        <?php if($rank == 1) echo '<i class="fas fa-trophy"></i>'; else echo $rank; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="rank-default">#<?php echo $rank; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar"><?php echo $initial; ?></div>
                                    <span class="username"><?php echo htmlspecialchars($row['username']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="score-val"><?php echo number_format($row['total_skor'], 0, ',', '.'); ?></span>
                            </td>
                        </tr>
                    <?php 
                            $rank++;
                        }
                    } 
                    if ($rank == 1): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                <i class="fas fa-info-circle" style="display:block; font-size: 2rem; margin-bottom: 10px;"></i>
                                Belum ada data tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="text-align: center;">
                <a href="skor_siswa.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Kategori
                </a>
            </div>
        </div>
    </div>

</body>
</html>
<?php $conn->close(); ?>