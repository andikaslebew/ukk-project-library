<?php
session_start();
include '../koneksi.php';

// Proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO buku (judul, penulis, stok)
                         VALUES ('$judul', '$penulis', '$stok')");

    header("Location: data_buku.php");
    exit;
}
?>

<?php include '../layout/header.php'; ?>

<h2>Tambah Buku</h2>

<form method="POST">
    Judul: <input type="text" name="judul" required><br><br>
    Penulis: <input type="text" name="penulis" required><br><br>
    Stok: <input type="number" name="stok" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php include '../layout/footer.php'; ?>