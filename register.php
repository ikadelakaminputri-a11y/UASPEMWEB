<?php
include 'koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    die("Email sudah terdaftar");
}

$query = "INSERT INTO users (nama, email, password) VALUES ('$name','$email','$password')";

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo "Gagal daftar";
}
?>
