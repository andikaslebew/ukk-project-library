<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
   <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #0f172a;
        color: white;
    }

    /* NAVBAR */
    .navbar {
        background: linear-gradient(90deg, #1e293b, #0f172a);
        padding: 15px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.5);
    }

    .navbar h3 {
        margin: 0;
        color: #38bdf8;
        letter-spacing: 1px;
    }

    /* LINK */
    .nav-links a {
        position: relative;
        color: #e2e8f0;
        text-decoration: none;
        margin-left: 20px;
        padding: 6px 10px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    /* HOVER EFFECT */
    .nav-links a:hover {
        color: #38bdf8;
        background: rgba(56, 189, 248, 0.1);
        transform: translateY(-2px);
    }

    /* UNDERLINE ANIMATION */
    .nav-links a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -3px;
        width: 0%;
        height: 2px;
        background: #38bdf8;
        transition: 0.3s;
    }

    .nav-links a:hover::after {
        width: 100%;
    }

    /* ACTIVE LINK */
    .nav-links a.active {
        color: #38bdf8;
        font-weight: bold;
    }

    /* CONTAINER */
    .container {
        padding: 20px;
    }

    /* TABLE */
    table {
        width: 100%;
        margin-top: 15px;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #334155;
    }

    th {
        background: #1e293b;
    }

    tr:hover {
        background: #334155;
    }

    /* BUTTON */
    button, a.button {
        padding: 6px 10px;
        background: #38bdf8;
        color: black;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        transition: 0.3s;
    }

    button:hover, a.button:hover {
        background: #0ea5e9;
        transform: scale(1.05);
    }

    a.delete {
        background: #ef4444;
        color: white;
    }

    a.delete:hover {
        background: #dc2626;
    }

    /* FORM */
    form input {
        width: 100%;
        padding: 8px;
        margin: 5px 0;
        border-radius: 5px;
        border: none;
        outline: none;
    }
</style>
</head>
<body>

<div class="navbar">
    <h3>📚 Perpustakaan</h3>

    <div class="nav-links">
        <?php if(isset($_SESSION['role'])) { ?>

            <?php if($_SESSION['role'] == 'admin') { ?>
                <a href="../admin/dashboard_admin.php">Dashboard</a>
                <a href="../admin/anggota.php">Anggota</a>
                <a href="../admin/data_buku.php">Buku</a>
                <a href="../admin/konfirmasi.php">Konfirmasi</a>
            <?php } else { ?>
                <a href="../user/dashboard_user.php">Dashboard</a>
                <a href="../user/buku.php">Buku</a>
                <a href="../user/riwayat.php">Riwayat</a>
            <?php } ?>

            <a href="../logout.php">Logout</a>

        <?php } ?>
    </div>
</div>

<div class="container">