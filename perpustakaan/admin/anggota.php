<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// SEARCH
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if (!empty($search)) {
    $data = mysqli_query($conn, "SELECT * FROM users 
        WHERE nama LIKE '%$search%' 
        OR email LIKE '%$search%'");
} else {
    $data = mysqli_query($conn, "SELECT * FROM users");
}
?>

<?php include '../layout/header.php'; ?>

<h2>Data Anggota</h2>

<a href="tambah_anggota.php" class="button">+ Tambah Anggota</a>

<br><br>

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search" placeholder="Cari nama / email..." value="<?= $search ?>">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['role']; ?></td>
    <td>
        <?php if($row['role'] == 'admin') { ?>
            <button onclick="alert('Admin tidak boleh diubah!')" disabled>Edit</button>
            <button onclick="alert('Admin tidak boleh dihapus!')" disabled>Hapus</button>
        <?php } else { ?>
            <a href="edit_anggota.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="hapus_anggota.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus anggota ini?')">Hapus</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

<?php include '../layout/footer.php'; ?>