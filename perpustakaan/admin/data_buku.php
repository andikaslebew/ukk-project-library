<?php
session_start();
include '../koneksi.php';

// Proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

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

<h2>Data Buku</h2>

<a href="tambah_buku.php" class="button">+ Tambah Buku</a>

<br><br>

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search" placeholder="Cari judul / penulis..." value="<?= $search ?>">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['penulis']; ?></td>
    <td><?= $row['stok']; ?></td>
    <td>
        <a href="edit_buku.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="hapus_buku.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<?php include '../layout/footer.php'; ?>