<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "sweet_bakery";
$port = 3307; // Menambahkan definisi port sesuai dengan XAMPP kamu

// Tambahkan variabel $port sebagai argumen terakhir
$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>