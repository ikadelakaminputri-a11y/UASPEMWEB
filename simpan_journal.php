<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Harus login dulu");
}

$user_id = $_SESSION['user_id'];
$hari = $_POST['hari'];
$makanan = $_POST['makanan'];
$minuman = $_POST['minuman'];
$catatan = $_POST['catatan'];

$query = "INSERT INTO journals (user_id, hari, makanan, aktivitas, catatan, tanggal)
          VALUES ('$user_id', '$hari', '$makanan', '$minuman', '$catatan', CURDATE())";

if (mysqli_query($conn, $query)) {
    echo "Jurnal berhasil disimpan!";
} else {
    echo "Gagal menyimpan jurnal";
}
?>
