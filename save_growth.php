<?php
include 'koneksi.php';

if(!isset($_SESSION['user_id'])){
    echo "login_dulu";
    exit;
}

$user_id = $_SESSION['user_id'];
$berat = $_POST['berat'];
$tinggi = $_POST['tinggi'];
$usia = $_POST['usia'];
$status = $_POST['status'];
$kategori = $_POST['kategori'];

$query = "INSERT INTO growth_records (user_id,berat,tinggi,usia,status_gizi,kategori)
VALUES ('$user_id','$berat','$tinggi','$usia','$status','$kategori')";

if(mysqli_query($conn,$query)){
    echo "sukses";
}else{
    echo "error: " . mysqli_error($conn);
}
?>
