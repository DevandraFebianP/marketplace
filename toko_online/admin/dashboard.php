<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
        <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard-container">
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>

    <ul>
        <li><a href="../admin/produk.php">Lihat Produk</a></li>
        <li><a href="../transaksi.php">Lihat Transaksi</a></li>
        <li><a href="transaksi.php">Manajemen Transaksi</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

</body>

</html>