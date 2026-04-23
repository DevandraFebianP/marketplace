<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #fff, white);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: black;
            margin-bottom: 20px;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 900px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: linear-gradient(135deg, orange, #ff7a00);
            color: white;
            padding: 12px;
            font-size: 14px;
        }

        td {
            padding: 10px;
            text-align: center;
            font-size: 14px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .total {
            color: #ff7a00;
            font-weight: bold;
        }

        .btn-kembali {
            display: block;
            margin-top: 20px;
            text-align: center;
            padding: 12px;
            background: linear-gradient(135deg, orange, #ff7a00);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-kembali:hover {
            opacity: 0.85;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>

</head>
<body>

<h2>📄 Riwayat Transaksi</h2>

<div class="container">

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
    </tr>

<?php
$no = 1;

$query = mysqli_query($koneksi, "
    SELECT 
        pembeli.nama_pembeli,
        produk.nama_produk,
        produk.harga,
        transaksi.jumlah,
        transaksi.total
    FROM transaksi
    JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli
    JOIN produk ON transaksi.id_produk = produk.id_produk
");

if (mysqli_num_rows($query) == 0) {
    echo "<tr><td colspan='6' class='empty'>Belum ada transaksi 😢</td></tr>";
}

while ($data = mysqli_fetch_array($query)) {
?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama_pembeli']; ?></td>
        <td><?php echo $data['nama_produk']; ?></td>
        <td>Rp <?php echo number_format($data['harga']); ?></td>
        <td><?php echo $data['jumlah']; ?></td>
        <td class="total">Rp <?php echo number_format($data['total']); ?></td>
    </tr>
<?php } ?>

</table>

<a href="produk.php" class="btn-kembali">← Kembali ke Produk</a>

</div>

</body>
</html>