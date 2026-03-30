<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE transaksi 
SET status='menunggu_kembali' 
WHERE id='$id'");

header("Location: riwayat.php");
?>

<a href="dashboard_user.php">Kembali</a>