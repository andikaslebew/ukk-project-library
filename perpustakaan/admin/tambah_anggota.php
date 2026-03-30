<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['submit'])){
    $nama = strtolower($_POST['nama']);
    $email = strtolower($_POST['email']);
    $password = $_POST['password'];

    // 🔍 Deteksi kata "admin"
    $isAdminKeyword = (strpos($nama, 'admin') !== false) || (strpos($email, 'admin') !== false);

    // Tetap simpan sebagai user
    mysqli_query($conn, "INSERT INTO users (nama, email, password, role) 
    VALUES ('$nama', '$email', '$password', 'user')");

    // Alert jika terdeteksi kata admin
    if($isAdminKeyword){
        echo "<script>
            alert('Tidak bisa tambah admin disini! Akun akan dibuat sebagai user.');
            window.location='anggota.php';
        </script>";
    } else {
        header("Location: anggota.php");
    }

    exit;
}
?>

<?php include '../layout/header.php'; ?>

<h2>Tambah Anggota</h2>

<form method="POST">
    Nama: <input type="text" name="nama" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="text" name="password" required><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<script>
document.querySelector("form").addEventListener("submit", function(){
    let nama = document.querySelector("input[name='nama']").value.toLowerCase();
    let email = document.querySelector("input[name='email']").value.toLowerCase();

    if(nama.includes("admin") || email.includes("admin")){
        alert("Tidak bisa tambah admin disini! Akun tetap akan dibuat sebagai user.");
    }
});
</script>

<?php include '../layout/footer.php'; ?>