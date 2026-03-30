<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: anggota.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id'"));

if(!$data){
    header("Location: anggota.php");
    exit;
}

// 🔒 LOCK ADMIN
if($data['role'] == 'admin'){
    echo "<script>alert('Admin tidak bisa diedit!'); window.location='anggota.php';</script>";
    exit;
}

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($conn, "UPDATE users SET 
        nama='$nama',
        email='$email',
        password='$password'
        WHERE id='$id'
    ");

    header("Location: anggota.php");
    exit;
}
?>

<?php include '../layout/header.php'; ?>

<h2>Edit Anggota</h2>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $data['email']; ?>" required><br><br>
    Password: <input type="text" name="password" value="<?= $data['password']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php include '../layout/footer.php'; ?>