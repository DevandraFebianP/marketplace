<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

include "../koneksi.php";

$id     = $_POST['id'];
$status = $_POST['status'];

mysqli_query($koneksi, "
    UPDATE transaksi 
    SET status='$status'
    WHERE id_transaksi='$id'
");

header("location: transaksi.php");