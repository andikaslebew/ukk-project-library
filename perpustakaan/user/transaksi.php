<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit;
}

$buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");

if (isset($_POST['pinjam'])) {
    $user_id = $_SESSION['id'];
    $buku_id = $_POST['buku_id'];
    $tgl = date('Y-m-d');

    mysqli_query($conn, "INSERT INTO transaksi 
    (user_id, buku_id, tanggal_pinjam, status)
    VALUES ('$user_id', '$buku_id', '$tgl', 'menunggu')");

    header("Location: riwayat.php");
    exit;
}
?>

<?php include '../layout/header.php'; ?>

<h2>Pinjam Buku</h2>

<form method="POST">
    <select name="buku_id" required>
        <?php while ($row = mysqli_fetch_assoc($buku)) { ?>
            <option value="<?= $row['id']; ?>">
                <?= $row['judul']; ?> (Stok: <?= $row['stok']; ?>)
            </option>
        <?php } ?>
    </select>
    <br><br>
    <button type="submit" name="pinjam">Pinjam</button>
</form>

<?php include '../layout/footer.php'; ?>