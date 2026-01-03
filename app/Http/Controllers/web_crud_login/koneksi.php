<?php
$host = "localhost";
$user = "root";
$pass = ""; // sesuai login MySQL Anda
$db   = "web_crud_login";
$port = 3307;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
