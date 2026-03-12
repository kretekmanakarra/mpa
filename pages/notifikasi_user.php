<?php
session_start();
require_once __DIR__ . "/../koneksi3.php";

// Proteksi Halaman: Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// --- LOGIKA UTAMA: Update status baca agar angka di dashboard hilang ---
$conn->query("UPDATE notifikasi SET is_read = 1 WHERE (id_user = '$id_user' OR id_user IS NULL)");

// Ambil data notifikasi untuk ditampilkan di list
$query = "SELECT * FROM notifikasi 
          WHERE id_user IS NULL OR id_user = '$id_user' 
          ORDER BY tanggal DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Notifikasi | Manakarra Police Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e293b; 
            --accent: #fbbf24;  
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .btn-back {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-back:hover { color: var(--primary); }

        h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h2 i { color: var(--accent); }

        .notif-wrapper {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .notif-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            gap: 18px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
            position: relative;
        }

        .notif-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: var(--accent);
        }

        .notif-icon-box {
            width: 48px;
            height: 48px;
            background: #f8fafc;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-size: 20px;
            flex-shrink: 0;
            border: 1px solid #e2e8f0;
        }

        .notif-content { flex: 1; }

        .notif-time {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .notif-message {
            font-size: 15px;
            font-weight: 500;
            color: var(--text-main);
            margin-bottom: 12px;
            white-space: pre-line;
        }

        .notif-img-container {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            cursor: zoom-in;
        }

        .notif-img-container img {
            width: 100%;
            display: block;
            transition: 0.3s;
        }

        /* Styling Baru untuk PDF */
        .notif-pdf-container {
            margin-top: 12px;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .pdf-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 600;
        }

        .pdf-info i { color: #ef4444; font-size: 1.2rem; }

        .btn-download {
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-download:hover { background: #0f172a; }

        .badge-info {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 20px;
            background: #eff6ff;
            color: #2563eb;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--white);
            border-radius: 20px;
            color: var(--text-muted);
        }

        /* Modal Preview */
        .modal {
            display: none; 
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.show { display: flex; opacity: 1; }

        .modal-content {
            max-width: 90%;
            max-height: 85%;
            border-radius: 12px;
            transform: scale(0.8);
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal.show .modal-content { transform: scale(1); }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <a href="dashboard_casis.php" class="btn-back">
            <i class="fas fa-chevron-left"></i> Kembali
        </a>
        <h2><i class="fas fa-bell"></i> Notifikasi</h2>
    </div>

    <div class="notif-wrapper">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="notif-card">
                    <div class="notif-icon-box">
                        <i class="fas fa-bullhorn"></i>
                    </div>

                    <div class="notif-content">
                        <span class="notif-time">
                            <i class="far fa-clock"></i> <?= date('d M Y • H:i', strtotime($row['tanggal'])) ?>
                        </span>
                        
                        <div class="notif-message">
                            <?= htmlspecialchars($row['pesan']) ?>
                        </div>

                        <?php 
                        if (!empty($row['gambar'])): 
                            $file_path = 'uploads/' . htmlspecialchars($row['gambar']);
                            $ext = strtolower(pathinfo($row['gambar'], PATHINFO_EXTENSION));

                            if ($ext === 'pdf'): // Logika untuk PDF
                        ?>
                            <div class="notif-pdf-container">
                                <div class="pdf-info">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>Dokumen Lampiran (PDF)</span>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="<?= $file_path ?>" target="_blank" class="btn-download" style="background: #64748b;">Lihat</a>
                                    <a href="<?= $file_path ?>" download class="btn-download">Unduh</a>
                                </div>
                            </div>
                        <?php else: // Logika untuk Gambar ?>
                            <div class="notif-img-container" onclick="openPreview('<?= $file_path ?>')">
                                <img src="<?= $file_path ?>" alt="Lampiran">
                            </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($row['id_user'])): ?>
                        <span class="badge-info">PENGUMUMAN</span>
                    <?php else: ?>
                        <span class="badge-info" style="background: #ecfdf5; color: #059669;">PESAN PRIBADI</span>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-comment-slash" style="font-size: 40px; margin-bottom: 10px;"></i>
                <p>Belum ada informasi terbaru untuk Anda.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="imgModal" class="modal" onclick="closePreview()">
    <img class="modal-content" id="modalImg">
</div>

<script>
    function openPreview(src) {
        const modal = document.getElementById("imgModal");
        const modalImg = document.getElementById("modalImg");
        modal.style.display = "flex";
        modalImg.src = src;
        setTimeout(() => modal.classList.add("show"), 10);
    }

    function closePreview() {
        const modal = document.getElementById("imgModal");
        modal.classList.remove("show");
        setTimeout(() => modal.style.display = "none", 300);
    }

    document.addEventListener('keydown', (e) => { if (e.key === "Escape") closePreview(); });
</script>

</body>
</html>