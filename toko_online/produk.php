<?php
session_start();
include "koneksi.php";

$total_item = 0;
if (isset($_SESSION['keranjang'])) {
    $total_item = array_sum($_SESSION['keranjang']);
}

if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    echo "<script>alert('Produk berhasil ditambahkan!');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>  

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        .header {
            background: linear-gradient(135deg, #ff7a00, orange);
            color: white;
            padding: 30px 20px;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 32px;
        }

        .header p {
            margin-top: 5px;
            opacity: 0.9;
        }

        .cart {
            position: relative;
            font-size: 24px;
        }

        .cart a {
            color: white;
            text-decoration: none;
            position: relative;
        }

        .badge-cart {
            position: absolute;
            top: -8px;
            right: -10px;
            background: red;
            color: white;
            font-size: 12px;
            padding: 3px 7px;
            border-radius: 50%;
        }

        .main {
            padding: 30px;
        }

        .produk-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
            position: relative;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
        }

        .card h3 {
            margin: 10px 0 5px;
            font-size: 18px;
        }

        .harga {
            color: #ff7a00;
            font-weight: bold;
            font-size: 18px;
        }

        .stok {
            font-size: 14px;
            color: #777;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background: linear-gradient(135deg, orange, #ff7a00);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .btn-group {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-top: 10px;
        }

        .badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: red;
            color: white;
            padding: 5px 8px;
            font-size: 12px;
            border-radius: 5px;
        }

        .footer {
            text-align: center;
            padding: 15px;
            background: #222;
            color: white;
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 24px;
            }
        }
    </style>

</head>

<body>

<header class="header">
    <div class="nav">

        <div>
            <h1>Toko Belanja Kami</h1>
            <p>Belanja murah, Produk Berkualitas 🔥</p>
        </div>

        <div class="cart">
            <a href="keranjang.php">
                🛍️
                <span class="badge-cart"><?php echo $total_item; ?></span>
            </a>
        </div>

    </div>
</header>

<main class="main">
    <div class="produk-container">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM produk");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <div class="card">

                <div class="badge">HOT</div>

                <img src="assets/img/<?php echo $data['gambar']; ?>">

                <h3><?php echo $data['nama_produk']; ?></h3>

                <p class="harga">Rp <?php echo number_format($data['harga']); ?></p>

                <p class="stok">Stok: <?php echo $data['stok']; ?></p>

                <div class="btn-group">
                    <a href="beli.php?id=<?php echo $data['id_produk']; ?>" class="btn">
                        🛒 Beli
                    </a>

<a href="keranjang.php?id=<?php echo $data['id_produk']; ?>&redirect=produk.php&status=sukses" class="btn">
    🛍️ Keranjang
</a>
                </div>

            </div>
        <?php } ?>
    </div>
</main>

<footer class="footer">
    <p>© 2026 Toko Belanja Kami | WhatsApp: 08xxxxxxxxxx</p>
</footer>

</body>
</html>