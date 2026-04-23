<!DOCTYPE html>
<html>

<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-4">
        <h2>Tambah Produk</h2>

        <form method="post" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nama Produk </label>
                <input type="text" class="form-control" name="nama" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga </label>
                <input type="number" class="form-control" name="harga" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" class="form-control" name="stok" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" class="form-control" name="gambar" required>
            </div>

            <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
            <a href=""></a>
        </form>
    </div>
    <?php
    include "../koneksi.php";

    if (isset($_POST['simpan'])) {
        $nama  = $_POST['nama'];
        $harga = $_POST['harga'];
        $stok  = $_POST['stok'];

        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];

        if ($gambar != "") {
            move_uploaded_file($tmp, "../assets/img/" . $gambar);
        }

        mysqli_query($koneksi, "
        INSERT INTO produk (nama_produk, harga, stok, gambar)
        VALUES ('$nama', '$harga', '$stok', '$gambar')
    ");

        header("location: produk.php");
    }
    ?>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>