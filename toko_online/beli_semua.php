<?php
session_start();
include "koneksi.php";

if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang kosong!'); window.location='produk.php';</script>";
    exit;
}

// contoh sederhana: langsung proses semua
foreach ($_SESSION['keranjang'] as $id => $jumlah) {

    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
    $data = mysqli_fetch_array($query);

    // kurangi stok
    $stok_baru = $data['stok'] - $jumlah;
    mysqli_query($koneksi, "UPDATE produk SET stok='$stok_baru' WHERE id_produk='$id'");
}

// kosongkan keranjang setelah beli
unset($_SESSION['keranjang']);

echo "<script>alert('Pembelian berhasil!'); window.location='produk.php';</script>";
?>