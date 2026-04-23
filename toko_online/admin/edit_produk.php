<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <div class="container mt-4">
        <?php
        include "../koneksi.php";
        $id = $_GET['id'];
        $data = mysqli_fetch_array(
            mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'")
        );
        ?>

        <h2>Edit</h2>

        <form method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Nama </label>
                <input type="text" class="form-control" name="nama" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga</label>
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

            <button class="btn btn-primary" type="submit" name="update">Update</button>
            <a href=""></a>

        <?php
        if (isset($_POST['update'])) {
            $nama  = $_POST['nama'];
            $harga = $_POST['harga'];
            $stok  = $_POST['stok'];

            if ($_FILES['gambar']['name'] != "") {
                $gambar = $_FILES['gambar']['name'];
                move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/" . $gambar);
                mysqli_query($koneksi, "
            UPDATE produk SET
            nama_produk='$nama',
            harga='$harga',
            stok='$stok',
            gambar='$gambar'
            WHERE id_produk='$id'
        ");
            } else {
                mysqli_query($koneksi, "
            UPDATE produk SET
            nama_produk='$nama',
            harga='$harga',
            stok='$stok'
            WHERE id_produk='$id'
        ");
            }

            header("location: produk.php");
        }
        ?>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>