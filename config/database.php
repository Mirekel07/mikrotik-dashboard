<?php
$host = "localhost";
$user = "root";       // Default user XAMPP/Laragon
$pass = "";           // Default password kosong (sesuaikan jika ada)
$db   = "db_mikrotik_inventory";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>