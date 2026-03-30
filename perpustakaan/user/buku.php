<?php
session_start();
include '../koneksi.php';

// SEARCH
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if (!empty($search)) {
    $data = mysqli_query($conn, "SELECT * FROM buku 
        WHERE judul LIKE '%$search%' 
        OR penulis LIKE '%$search%'");
} else {
    $data = mysqli_query($conn, "SELECT * FROM buku");
}
?>

<?php include '../layout/header.php'; ?>

<h2>Daftar Buku</h2>

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search" placeholder="Cari buku..." value="<?= $search ?>">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="10">
<tr>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['penulis']; ?></td>
    <td><?= $row['stok']; ?></td>
    <td>
        <?php if($row['stok'] > 0) { ?>
            <a href="pinjam.php?id=<?= $row['id']; ?>" class="button">Pinjam</a>
        <?php } else { ?>
            <span style="color:red;">Stok Habis</span>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

<?php include '../layout/footer.php'; ?>