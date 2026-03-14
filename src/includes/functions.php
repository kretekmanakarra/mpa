<?php
function get_user_rank($elo_rating) {
    // Pastikan nilai default jika kosong adalah 0 atau nilai dasar (misal: 1000)
    $elo = intval($elo_rating);

    if ($elo < 1200) {
        return "Sentinel"; // Pasukan Penjaga (Fase awal)
    } elseif ($elo >= 1200 && $elo < 1500) {
        return "Striker"; // Pasukan Penyerang
    } elseif ($elo >= 1500 && $elo < 1800) {
        return "Vanguard"; // Garda Terdepan
    } elseif ($elo >= 1800 && $elo < 2100) {
        return "Phantom"; // Pasukan Bayangan (Elite)
    } else {
        return "Apex Commander"; // Puncak Rantai Komando (Tertinggi)
    }
}
?>