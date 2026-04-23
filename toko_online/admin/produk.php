<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}
include "../koneksi.php";

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, trim($_GET['cari'])) : '';

// pagination / halaman
$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
IF ($page < 1) $page = 1;

$start = ($page - 1) * $limit;

$where = "";

if (!empty($cari)) {
$where = "WHERE nama_produk LIKE '%$cari%'";
}

//hitung total data
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) 
as total FROM produk $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];

$total_pages = ceil($total_data / $limit);
?>

<html>

<head>
    <title>Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container fluid">
            <a class="navbar-brand">Toko Online</a>

            <button class="navbar-toggler"
                data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page"
                            href="dashboard_admin.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page"
                            href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page"
                            href="transaksi.php">Manajemen Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page"
                            href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Data Produk</h2>
      
        <a href="tambah_produk.php" class="btn btn-primary">
            + Tambah Produk</a>
        
<form method="GET" class="d-flex" role="search">
    <input type="text" name="cari" class="form-control form-control-sm me-2" value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>"> 

    <button class="btn btn-success btn-sm" type="submit">cari</button>
    
    <a href="produk.php" class="btn btn-secondary btn-sm">Reset</a>
</form>

        <table class="table table-hover">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = $start + 1;
            $cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
            $query = mysqli_query($koneksi, "SELECT * FROM produk
            $where ORDER BY id_produk DESC LIMIT $start, $limit");
            while ($data = mysqli_fetch_array($query)) {
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['nama_produk'] ?></td>
                    <td>Rp <?= number_format($data['harga']) ?></td>
                    <td><?= $data['stok'] ?></td>
                    <td>
                        <?php if ($data['gambar']) { ?>
                            <img src="../assets/img/<?= $data['gambar'] ?>" width="60">
                        <?php } ?>
                    </td>
                    <td>
                        <a href="edit_produk.php?id=<?= $data['id_produk'] ?>" class="btn btn-primary btn-sm">Edit</a> |
                        <a href="hapus_produk.php?id=<?= $data['id_produk'] ?>"
                            onclick="return confirm('Hapus produk?')" class="btn btn-warning btn-sm">Hapus</a>
                    </td>
                </tr>
            <?php } ?>

        </table>
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($page > 1) { ?>
                    <li class="page-item">
                    <a class="page-link" href="?page=<?=  $page - 1 ?>&cari=<?= urlencode($cari) ?>">
                        Sebelumnya </a>
                    </li>
                <?php } ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?> ">
                    <a class="page-link" href="?page=<?= $i ?>&cari=<?= urlencode($cari) ?>">
                        <?=  $i ?> </a>
                    </li>
                <?php } ?>

                <?php if ($page < $total_pages) { ?>
                    <li class="page-item">
                    <a class="page-link" href="?page=<?=  $page + 1 ?>&cari=<?= urlencode($cari) ?>">
                        Selanjutnya </a>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>