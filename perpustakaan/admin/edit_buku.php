<?php
session_start();
include '../koneksi.php';

// Proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil ID
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$buku = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "UPDATE buku SET 
        judul='$judul',
        penulis='$penulis',
        stok='$stok'
        WHERE id='$id'");

    header("Location: data_buku.php");
    exit;
}
?>

<?php include '../layout/header.php'; ?>

<h2>Edit Buku</h2>

<form method="POST">
    Judul: <input type="text" name="judul" value="<?= $buku['judul']; ?>" required><br><br>
    Penulis: <input type="text" name="penulis" value="<?= $buku['penulis']; ?>" required><br><br>
    Stok: <input type="number" name="stok" value="<?= $buku['stok']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php include '../layout/footer.php'; ?>