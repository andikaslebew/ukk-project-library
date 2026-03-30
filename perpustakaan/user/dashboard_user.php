<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: ../index.php");
    exit;
}
?>

<?php include '../layout/header.php'; ?>

<h2>Dashboard User</h2>
<p>Selamat datang, <?= $_SESSION['nama'] ?? 'User'; ?></p>



<?php include '../layout/footer.php'; ?>