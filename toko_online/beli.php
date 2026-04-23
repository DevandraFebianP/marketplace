<?php
session_start();
include "koneksi.php";

$semua = isset($_GET['semua']);
$total_semua = 0;
$data_produk = [];

if ($semua && !empty($_SESSION['keranjang'])) {

    foreach ($_SESSION['keranjang'] as $id => $jumlah) {
        $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
        $produk = mysqli_fetch_array($query);

        $produk['jumlah'] = $jumlah;
        $produk['total'] = $produk['harga'] * $jumlah;

        $total_semua += $produk['total'];
        $data_produk[] = $produk;
    }

} else {
    $id_produk = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
    $produk = mysqli_fetch_array($query);

    $produk['jumlah'] = 1;
    $produk['total'] = $produk['harga'];

    $total_semua = $produk['harga'];
    $data_produk[] = $produk;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Form Pembelian</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ff7a00, orange);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s ease;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #ff7a00;
        }

        .produk-info {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
        }

        /* 🔥 GAMBAR UPGRADE */
        .produk-info img {
            width: 100%;
            height: 220px; /* lebih tinggi */
            object-fit: contain; /* biar gak kepotong */
            background: #fff;
            padding: 8px;
            border-radius: 12px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .produk-info img:hover {
            transform: scale(1.05);
        }

        label {
            font-size: 14px;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #ff7a00;
            box-shadow: 0 0 5px rgba(255,122,0,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, orange, #ff7a00);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.85;
        }

        .btn-kembali {
            display: block;
            text-align: center;
            margin-top: 10px;
            padding: 10px;
            background: #eee;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-kembali:hover {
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

        .footer-note {
            text-align: center;
            font-size: 12px;
            margin-top: 10px;
            color: #888;
        }
    </style>

</head>

<body>

<div class="container">
    <h2>🛒 Form Pembelian</h2>

    <div class="produk-info">
        <img src="assets/img/<?php echo $produk['gambar']; ?>">
        <p><b><?php echo $produk['nama_produk']; ?></b></p>
        <p>Harga: Rp <?php echo number_format($produk['harga']); ?></p>
    </div>

    <form method="post" action="proses_beli.php">
        <input type="hidden" name="id_produk" value="<?php echo $produk['id_produk']; ?>">
        <input type="hidden" name="harga" value="<?php echo $produk['harga']; ?>">

        <label>Nama Pembeli</label>
        <input type="text" name="nama_pembeli" required>

        <label>No WhatsApp</label>
        <input type="text" name="no_wa" required>

        <label>Jumlah Beli</label>
        <input type="number" name="jumlah" min="1" required>

        <button type="submit">🚀 Proses Pembelian</button>

        <a href="produk.php" class="btn-kembali">← Kembali ke Produk</a>
    </form>

    <div class="footer-note">
        Aman & cepat diproses ⚡
    </div>
</div>

</body>
</html>