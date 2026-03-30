<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

// Paksa role selalu user
$role = "user";

// CEK EMAIL SUDAH ADA ATAU BELUM
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($cek) > 0) {
    echo "Email sudah terdaftar!";
    exit;
}

// Simpan ke database
$query = "INSERT INTO users (nama, email, password, role)
          VALUES ('$nama', '$email', '$password', '$role')";

mysqli_query($conn, $query);

header("Location: index.php");
?>