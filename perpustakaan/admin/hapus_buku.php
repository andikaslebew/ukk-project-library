<?php
session_start();
include '../koneksi.php';

// Proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

header("Location: data_buku.php");
exit;