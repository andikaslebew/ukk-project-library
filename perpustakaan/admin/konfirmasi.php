<?php
session_start();
include '../koneksi.php';

if(isset($_GET['acc_pinjam'])){
    $id = $_GET['acc_pinjam'];

    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transaksi WHERE id='$id'"));

    mysqli_query($conn, "UPDATE transaksi SET status='dipinjam' WHERE id='$id'");
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id='".$data['buku_id']."'");
}

if(isset($_GET['acc_kembali'])){
    $id = $_GET['acc_kembali'];

    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transaksi WHERE id='$id'"));

    mysqli_query($conn, "UPDATE transaksi SET status='selesai' WHERE id='$id'");
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='".$data['buku_id']."'");
}

$data = mysqli_query($conn, "
SELECT transaksi.*, buku.judul 
FROM transaksi 
JOIN buku ON transaksi.buku_id = buku.id
");
?>

<?php include '../layout/header.php'; ?>

<h2>Konfirmasi Admin</h2>

<table border="1">
<tr>
    <th>Judul</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <?php if($row['status'] == 'menunggu') { ?>
            <a href="?acc_pinjam=<?= $row['id']; ?>">ACC Pinjam</a>
        <?php } elseif($row['status'] == 'menunggu_kembali') { ?>
            <a href="?acc_kembali=<?= $row['id']; ?>">ACC Kembali</a>
        <?php } else { ?>
            -
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

<?php include '../layout/footer.php'; ?>