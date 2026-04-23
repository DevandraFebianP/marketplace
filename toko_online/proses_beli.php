<?php
include "koneksi.php";

$nama_pembeli = $_POST['nama_pembeli'];
$no_wa        = $_POST['no_wa'];
$id_produk    = $_POST['id_produk'];
$harga        = $_POST['harga'];
$jumlah       = $_POST['jumlah'];

$total = $harga * $jumlah;

/* ambil data produk */
$getProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
$produk = mysqli_fetch_array($getProduk);

/* cek stok */
$cek = mysqli_query($koneksi, "SELECT stok FROM produk WHERE id_produk='$id_produk'");
$data_stok = mysqli_fetch_array($cek);

if ($data_stok['stok'] < $jumlah) {
    echo "Stok tidak mencukupi!";
    exit;
}

/* simpan pembeli */
mysqli_query($koneksi, "
    INSERT INTO pembeli (nama_pembeli, no_wa)
    VALUES ('$nama_pembeli', '$no_wa')
");

/* ambil id pembeli */
$id_pembeli = mysqli_insert_id($koneksi);

/* simpan transaksi */
mysqli_query($koneksi, "
    INSERT INTO transaksi (id_produk, id_pembeli, jumlah, total)
    VALUES ('$id_produk', '$id_pembeli', '$jumlah', '$total')
");

/* update stok */
mysqli_query($koneksi, "
    UPDATE produk 
    SET stok = stok - $jumlah
    WHERE id_produk = $id_produk
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Berhasil</title>

    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #ff7a00, orange); /* sama kayak beli.php */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 350px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.5s ease;
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: contain;
    background: #f9f9f9;
    border-radius: 10px;
    margin-bottom: 15px;
}

h2 {
    color: #ff7a00; /* samain warna utama */
    margin-bottom: 10px;
}

p {
    margin: 5px 0;
    font-size: 14px;
}

.total {
    font-size: 18px;
    font-weight: bold;
    color: #ff7a00;
    margin: 10px 0;
}

.btn {
    display: block;
    margin-top: 15px;
    padding: 10px;
    background: linear-gradient(135deg, orange, #ff7a00);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.btn:hover {
    opacity: 0.85;
}

.btn-secondary {
    background: #eee;
    color: #333;
}

.btn-secondary:hover {
    background: #ddd;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
    </style>
</head>

<body>

<div class="card">

    <!-- GAMBAR PRODUK -->
    <img src="assets/img/<?php echo $produk['gambar']; ?>">

    <h2>Transaksi Berhasil</h2>

    <p>Terima kasih, <b><?php echo $nama_pembeli; ?></b></p>
    <p>Produk: <b><?php echo $produk['nama_produk']; ?></b></p>
    <p>Jumlah: <?php echo $jumlah; ?></p>

    <p class="total">Total: Rp <?php echo number_format($total); ?></p>

    <a href="transaksi.php" class="btn">📄 Lihat Riwayat</a>
    <a href="produk.php" class="btn btn-secondary">← Kembali Produk</a>

</div>

</body>
</html>