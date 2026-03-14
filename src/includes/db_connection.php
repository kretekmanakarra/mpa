<?php
// db_connection.php

function getConnection() {
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'cat_simulation';

    // Membuat koneksi baru
    $conn = new mysqli($host, $user, $pass, $dbname);

    // Memeriksa apakah terjadi error dalam koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    return $conn;
}
?>
