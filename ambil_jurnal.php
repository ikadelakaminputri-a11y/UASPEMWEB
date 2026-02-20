<?php
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM journals WHERE user_id='$user_id' ORDER BY tanggal DESC");

$data = [];
while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);
?>
