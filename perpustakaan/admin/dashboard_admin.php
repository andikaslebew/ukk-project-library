<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
?>

<?php include '../layout/header.php'; ?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Dashboard Admin</h2>

<p>Selamat datang, <?= $_SESSION['nama'] ?? 'Admin'; ?></p>

<?php include '../layout/footer.php'; ?>