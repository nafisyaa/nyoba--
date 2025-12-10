<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db_name = "webgis_rs";

$koneksi = new mysqli($host, $user, $pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
$conn = $koneksi; 
?>