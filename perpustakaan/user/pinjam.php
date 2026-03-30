<?php
session_start();
include '../koneksi.php';

$id_buku = $_GET['id'];
$user_id = $_SESSION['id'];
$tgl = date('Y-m-d');

mysqli_query($conn, "INSERT INTO transaksi 
(user_id, buku_id, tanggal_pinjam, status)
VALUES ('$user_id', '$id_buku', '$tgl', 'menunggu')");

header("Location: riwayat.php");
?>

