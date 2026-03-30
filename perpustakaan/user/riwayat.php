<?php
session_start();
include '../koneksi.php';

$user_id = $_SESSION['id'];

$data = mysqli_query($conn, "
SELECT transaksi.*, buku.judul 
FROM transaksi 
JOIN buku ON transaksi.buku_id = buku.id
WHERE user_id='$user_id'
");
?>

<?php include '../layout/header.php'; ?>

<h2>Riwayat</h2>

<table border="1">
<tr>
    <th>Judul</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['status'] ?? 'Tidak ada'; ?></td>
    <td>
        <?php if($row['status'] == 'dipinjam') { ?>
            <a href="kembali.php?id=<?= $row['id']; ?>">Kembalikan</a>
        <?php } else { ?>
            -
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

<?php include '../layout/footer.php'; ?>