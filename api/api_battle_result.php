<?php
session_start();
header('Content-Type: application/json');

// Panggil koneksi database Anda
require_once __DIR__ . "/../config.php";

// Keamanan 1: Pastikan ada sesi login
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login.']);
    exit();
}

// Cek apakah ada request POST dengan action 'update_elo'
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_elo') {
    
    // Ambil data yang dikirim dari Javascript (frontend)
    $winner_username = $conn->real_escape_string($_POST['winner_username']);
    $loser_username = $conn->real_escape_string($_POST['loser_username']);

    // Keamanan 2: Pastikan yang mengirim request ini adalah salah satu pemain yang bertanding
    $currentUser = $_SESSION['username'];
    if ($currentUser !== $winner_username && $currentUser !== $loser_username) {
        echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki otorisasi untuk manipulasi hasil duel ini.']);
        exit();
    }

    // Ambil ELO lama Pemenang
    $queryWinner = "SELECT id, elo_rating FROM users WHERE username = '$winner_username'";
    $resWinner = $conn->query($queryWinner);
    
    // Ambil ELO lama yang Kalah
    $queryLoser = "SELECT id, elo_rating FROM users WHERE username = '$loser_username'";
    $resLoser = $conn->query($queryLoser);

    if ($resWinner->num_rows > 0 && $resLoser->num_rows > 0) {
        $dataWinner = $resWinner->fetch_assoc();
        $dataLoser = $resLoser->fetch_assoc();

        // Konversi ke integer. Jika kosong/null, anggap ELO dasar 1000
        $eloWinnerLama = !empty($dataWinner['elo_rating']) ? (int)$dataWinner['elo_rating'] : 1000;
        $eloLoserLama  = !empty($dataLoser['elo_rating']) ? (int)$dataLoser['elo_rating'] : 1000;

        // ==========================================
        // ALGORITMA ELO RATING 
        // ==========================================
        $kFactor = 32; // Batas maksimal perubahan poin
        
        // 1. Hitung peluang menang (Expected Score)
        $peluangWinner = 1 / (1 + pow(10, ($eloLoserLama - $eloWinnerLama) / 400));
        $peluangLoser  = 1 / (1 + pow(10, ($eloWinnerLama - $eloLoserLama) / 400));

        // 2. Hitung ELO Baru
        $eloWinnerBaru = round($eloWinnerLama + $kFactor * (1 - $peluangWinner));
        $eloLoserBaru  = round($eloLoserLama + $kFactor * (0 - $peluangLoser));

        // Cegah ELO menjadi minus (minimal 0 atau 500, kita set minimal 0)
        if ($eloLoserBaru < 0) {
            $eloLoserBaru = 0;
        }

        // 3. Hitung selisih poin untuk animasi UI (Poin didapat vs Poin hilang)
        $plusPoin  = $eloWinnerBaru - $eloWinnerLama;
        $minusPoin = $eloLoserLama - $eloLoserBaru;

        // ==========================================
        // UPDATE DATABASE
        // ==========================================
        $updateWinner = "UPDATE users SET elo_rating = $eloWinnerBaru WHERE id = " . $dataWinner['id'];
        $updateLoser  = "UPDATE users SET elo_rating = $eloLoserBaru WHERE id = " . $dataLoser['id'];

        // Jika berhasil di-update keduanya
        if ($conn->query($updateWinner) && $conn->query($updateLoser)) {
            
            // Perbarui sesi ELO milik user yang sedang login agar tampilan navbar langsung update
            if ($currentUser === $winner_username) {
                $_SESSION['elo_rating'] = $eloWinnerBaru;
            } else if ($currentUser === $loser_username) {
                $_SESSION['elo_rating'] = $eloLoserBaru;
            }

            // Kirim respons sukses ke Frontend lengkap dengan detail perubahan poin
            echo json_encode([
                'success' => true,
                'message' => 'Data ELO berhasil disinkronisasi.',
                'winner' => [
                    'username'     => $winner_username,
                    'elo_lama'     => $eloWinnerLama,
                    'elo_baru'     => $eloWinnerBaru,
                    'poin_didapat' => '+' . $plusPoin
                ],
                'loser' => [
                    'username'     => $loser_username,
                    'elo_lama'     => $eloLoserLama,
                    'elo_baru'     => $eloLoserBaru,
                    'poin_hilang'  => '-' . $minusPoin
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate database: ' . $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Data Casis tidak ditemukan di sistem.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid.']);
}
?>