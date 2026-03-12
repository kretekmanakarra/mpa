<?php

$servername = "localhost"; 

$username = "mpan1697_cat_simulation"; 

$password = "Mamuju01@"; // Masukkan password yang Anda buat di cPanel

$dbname = "mpan1697_cat_simulation"; 



// Membuat koneksi menggunakan variabel agar lebih rapi

$conn = new mysqli($servername, $username, $password, $dbname);



// Memeriksa koneksi

if ($conn->connect_error) {

    die("Koneksi gagal: " . $conn->connect_error);

}

?>