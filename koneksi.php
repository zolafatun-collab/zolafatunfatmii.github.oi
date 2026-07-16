<?php
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$database = "latihan_psb"; 

$koneksi = mysqli_connect($host, $dbUser, $dbPass, $database);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>