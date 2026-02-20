<?php
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$skor = $_POST['skor'];
$total = $_POST['total'];
$tanggal = date("Y-m-d");

mysqli_query($conn, "INSERT INTO quiz_results (user_id,skor,total_soal,tanggal)
VALUES ('$user_id','$skor','$total','$tanggal')");
?>
