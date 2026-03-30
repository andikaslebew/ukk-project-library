<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: anggota.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id'"));

if(!$data){
    header("Location: anggota.php");
    exit;
}

// 🔒 LOCK ADMIN
if($data['role'] == 'admin'){
    echo "<script>alert('Admin tidak bisa dihapus!'); window.location='anggota.php';</script>";
    exit;
}

mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

header("Location: anggota.php");
exit;