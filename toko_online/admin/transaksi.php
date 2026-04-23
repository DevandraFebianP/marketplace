<?php
// ================== SESSION ==================
session_start(); // mulai session
if (!isset($_SESSION['login'])) {
    header("location: login.php"); // kalau belum login → lempar ke login
    exit;
}

// ================== KONEKSI ==================
include "../koneksi.php"; // koneksi ke database

// ================== SEARCH ==================
$cari = isset($_GET['cari'])
    ? mysqli_real_escape_string($koneksi, trim($_GET['cari'])) // amankan input
    : '';

// ================== PAGINATION ==================
$limit = 10; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // ambil halaman
if ($page < 1) $page = 1; // minimal halaman 1

$start = ($page - 1) * $limit; // hitung data mulai

// ================== FILTER SEARCH ==================
$where = "";
if (!empty($cari)) {
    $where = "WHERE pembeli.nama_pembeli LIKE '%$cari%' 
              OR produk.nama_produk LIKE '%$cari%'";
}

// ================== HITUNG TOTAL DATA ==================
$total_query = mysqli_query($koneksi, "
    SELECT COUNT(*) as total
    FROM transaksi
    JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli
    JOIN produk ON transaksi.id_produk = produk.id_produk
    $where
");

$total_data = mysqli_fetch_assoc($total_query)['total']; // ambil jumlah data
$total_pages = ceil($total_data / $limit); // hitung total halaman
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Transaksi</title>

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- ================== NAVBAR ================== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand">Toko Online</a>

            <!-- tombol hamburger -->
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- menu navbar -->
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard_admin.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
                    <li class="nav-item"><a class="nav-link active" href="transaksi.php">Manajemen Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <h2>Manajemen Transaksi</h2>

        <!-- ================== NOTIFIKASI ================== -->
        <?php if (isset($_GET['msg'])) { ?>
            <div class="alert alert-success">
                Status berhasil diupdate ✅
            </div>
        <?php } ?>

        <!-- ================== SEARCH ================== -->
        <form method="GET" class="d-flex mb-3">
            <input type="text" name="cari"
                class="form-control form-control-sm me-2"
                placeholder="Cari pembeli / produk..."
                value="<?= htmlspecialchars($cari) ?>"> <!-- biar gak hilang -->

            <button class="btn btn-success btn-sm">Cari</button>
            <a href="transaksi.php" class="btn btn-secondary btn-sm ms-2">Reset</a>
        </form>

        <!-- ================== TABLE ================== -->
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $no = $start + 1; // nomor lanjut sesuai halaman

                // ================== QUERY DATA ==================
                $query = mysqli_query($koneksi, "
            SELECT 
                transaksi.id_transaksi,
                pembeli.nama_pembeli,
                produk.nama_produk,
                transaksi.jumlah,
                transaksi.total,
                transaksi.status
            FROM transaksi
            JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli
            JOIN produk ON transaksi.id_produk = produk.id_produk
            $where
            ORDER BY transaksi.id_transaksi DESC
            LIMIT $start, $limit
        ");

                // ================== LOOP DATA ==================
                while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td> <!-- nomor otomatis -->

                        <td><?= $data['nama_pembeli'] ?></td>
                        <td><?= $data['nama_produk'] ?></td>
                        <td><?= $data['jumlah'] ?></td>

                        <!-- format uang -->
                        <td>Rp <?= number_format($data['total']) ?></td>

                        <!-- ================== STATUS WARNA ================== -->
                        <td>
                            <?php
                            if ($data['status'] == "Pending") {
                                echo "<span class='text-warning'>Pending</span>";
                            } elseif ($data['status'] == "Diproses") {
                                echo "<span class='text-primary'>Diproses</span>";
                            } else {
                                echo "<span class='text-success'>Selesai</span>";
                            }
                            ?>
                        </td>

                        <!-- ================== UPDATE STATUS ================== -->
                        <td>
                            <form method="post" action="update_status.php" class="d-flex gap-2">

                                <!-- kirim id transaksi -->
                                <input type="hidden" name="id" value="<?= $data['id_transaksi'] ?>">

                                <!-- dropdown status -->
                                <select name="status" class="form-select form-select-sm">
                                    <option value="Pending" <?= $data['status'] == "Pending" ? "selected" : "" ?>>Pending</option>
                                    <option value="Diproses" <?= $data['status'] == "Diproses" ? "selected" : "" ?>>Diproses</option>
                                    <option value="Selesai" <?= $data['status'] == "Selesai" ? "selected" : "" ?>>Selesai</option>
                                </select>

                                <!-- tombol update -->
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>

        <!-- ================== PAGINATION ================== -->
        <nav>
            <ul class="pagination justify-content-center">

                <!-- tombol sebelumnya -->
                <?php if ($page > 1) { ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page - 1 ?>&cari=<?= urlencode($cari) ?>">Sebelumnya</a>
                    </li>
                <?php } ?>

                <!-- nomor halaman -->
                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&cari=<?= urlencode($cari) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php } ?>

                <!-- tombol selanjutnya -->
                <?php if ($page < $total_pages) { ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page + 1 ?>&cari=<?= urlencode($cari) ?>">Selanjutnya</a>
                    </li>
                <?php } ?>

            </ul>
        </nav>

    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>