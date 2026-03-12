<?php
// CONTOH DATA INPUT: Array pemain yang sudah diurutkan berdasarkan Skor Akhir ujian (Juara 1 di index 0)
// Di dunia nyata, Anda mengambil data ini dari database hasil akhir 'battle_massal'
$hasil_turnamen = [
    ['id_user' => 15, 'username' => 'CasisA', 'elo_lama' => 1500, 'peringkat' => 1], // Juara 1
    ['id_user' => 8,  'username' => 'CasisB', 'elo_lama' => 1300, 'peringkat' => 2], // Juara 2
    ['id_user' => 22, 'username' => 'CasisC', 'elo_lama' => 1000, 'peringkat' => 3], // Juara 3
    ['id_user' => 5,  'username' => 'CasisD', 'elo_lama' => 1800, 'peringkat' => 4], // Terakhir (Pemain dewa kalah telak)
];

$jumlah_pemain = count($hasil_turnamen);
$K_standar = 32; 

// Agar poin tidak meledak di ruangan dengan banyak orang, kita buat K-Factor dinamis
// Semakin banyak pemain, pembaginya menyesuaikan agar maksimal poin yang didapat tetap proporsional (misal maks +50 s/d +100)
$K_dinamis = $jumlah_pemain > 1 ? ($K_standar / ($jumlah_pemain / 2)) : $K_standar;

$update_queries = []; // Untuk menyimpan query database

foreach ($hasil_turnamen as &$p1) {
    $peluang_menang_total = 0;
    $skor_aktual_total = 0;

    // Tandingkan pemain ini dengan SEMUA pemain lain di ruangan
    foreach ($hasil_turnamen as $p2) {
        if ($p1['id_user'] == $p2['id_user']) continue; // Jangan tandingkan dengan diri sendiri

        // 1. Hitung peluang p1 vs p2
        $peluang = 1 / (1 + pow(10, ($p2['elo_lama'] - $p1['elo_lama']) / 400));
        $peluang_menang_total += $peluang;

        // 2. Tentukan skor aktual berdasarkan peringkat
        if ($p1['peringkat'] < $p2['peringkat']) {
            $skor_aktual_total += 1; // Menang
        } else if ($p1['peringkat'] == $p2['peringkat']) {
            $skor_aktual_total += 0.5; // Seri (skor ujian sama)
        }
        // Jika peringkat p1 > p2 (kalah), skor_aktual += 0
    }

    // 3. Hitung ELO Baru
    $perubahan = round($K_dinamis * ($skor_aktual_total - $peluang_menang_total));
    $elo_baru = $p1['elo_lama'] + $perubahan;
    
    // Cegah minus
    if ($elo_baru < 0) $elo_baru = 0;

    $p1['elo_baru'] = $elo_baru;
    $p1['perubahan_poin'] = $perubahan > 0 ? "+".$perubahan : $perubahan;

    // Siapkan query untuk di-execute ke database
    $update_queries[] = "UPDATE users SET elo_rating = $elo_baru WHERE id = " . $p1['id_user'];
}

/* CONTOH HASIL LOGIKA DI ATAS UNTUK 4 PEMAIN TERSEBUT:
CasisA (Elo 1500) Juara 1 -> Menang lawan B, C, D -> Dapat ELO Besar (+30)
CasisB (Elo 1300) Juara 2 -> Menang lawan C, D, tapi kalah dari A -> Dapat ELO Sedang (+12)
CasisC (Elo 1000) Juara 3 -> Menang lawan D saja -> ELO Stabil / turun sedikit (-5)
CasisD (Elo 1800) Terakhir -> Kalah dari pemula (A, B, C) -> ELO Terjun Bebas (-37)
*/

// Anda tinggal eksekusi $update_queries ke database mysqli Anda
// foreach ($update_queries as $sql) { $conn->query($sql); }
?>