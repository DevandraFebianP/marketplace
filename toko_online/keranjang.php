<?php
session_start();
include "koneksi.php";

/* hapus item */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);

    header("Location: keranjang.php");
    exit;
}


/* tambah ke keranjang */
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id] = 1;
    } else {
        $_SESSION['keranjang'][$id] += 1;
    }

    // ambil redirect (kalau ada)
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'keranjang.php';

    header("Location: $redirect");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Keranjang</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff7a00, orange);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: white;
            margin-bottom: 20px;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: orange;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            padding: 10px;
            margin-top: 15px;
            background: linear-gradient(135deg, orange, #ff7a00);
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }


        .btn-hapus {
            display: inline-block;
            padding: 6px 10px;
            background: red;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            background: darkred;
        }

        .btn-beli {
            display: inline-block;
            padding: 6px 10px;
            background: linear-gradient(135deg, orange, #ff7a00);
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-beli:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>

    <h2>🛍️ Keranjang Belanja</h2>

    <div class="container">

        <table>
            <tr>
                <th>Produk</th>
                <th>Gambar</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>

            <?php
            $total_semua = 0;

            if (!empty($_SESSION['keranjang'])) {

                foreach ($_SESSION['keranjang'] as $id => $jumlah) {

                    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
                    $data = mysqli_fetch_array($query);

                    $total = $data['harga'] * $jumlah;
                    $total_semua += $total;
            ?>
                    <tr>
                        <td><?php echo $data['nama_produk']; ?></td>
                        <td><img src="assets/img/<?php echo $data['gambar']; ?>"></td>
                        <td>Rp <?php echo number_format($data['harga']); ?></td>
                        <td><?php echo $jumlah; ?></td>
                        <td>Rp <?php echo number_format($total); ?></td>

                        <td>
                            <a href="keranjang.php?hapus=<?php echo $id; ?>" class="btn-hapus">hapus</a>
                        
                        <br><br>

                        <a href="beli.php?id=<?php echo $id; ?>" class="btn-beli">
                            Beli 
                        </a>
                    </td>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5' class='empty'>Keranjang kosong 😢</td></tr>";
            }
            ?>

        </table>

        <th>Aksi</th>
<h3>Total: Rp <?php echo number_format($total_semua); ?></h3>

<a href="beli.php?semua=1" class="btn">🛒 Beli Semua</a>
<a href="produk.php" class="btn">⬅ Kembali</a>

    </div>

</body>

</html>