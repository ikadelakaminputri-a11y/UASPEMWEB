<?php
$host = "localhost";
$user = "root";
$pass = ""; // Laragon default kosong
$db   = "gizi_desa";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
