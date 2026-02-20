<?php
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$bb = $_POST['bb'];
$tb = $_POST['tb'];
$usia = $_POST['usia'];
$status = $_POST['status'];
$kategori = $_POST['kategori'];
$rekomendasi = $_POST['rekomendasi'];
$tanggal = date("Y-m-d");

mysqli_query($conn, "INSERT INTO pemantauan 
(user_id,berat_badan,tinggi_badan,usia,status_gizi,kategori,rekomendasi,tanggal)
VALUES ('$user_id','$bb','$tb','$usia','$status','$kategori','$rekomendasi','$tanggal')");
?>
