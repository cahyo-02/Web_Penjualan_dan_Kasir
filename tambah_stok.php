<?php
require "functions.php";

$id_barang = $_GET["id_barang"];
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

if(isset($_POST["kirim"])) {
    $_POST["id_barang"] = $id_barang; 
    if(tambah_stok($_POST) > 0 ) {
        echo "
        <script>
            alert('Stok berhasil ditambahkan');
            document.location.href = 'barang.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Stok gagal ditambahkan');
            document.location.href = 'barang.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Stok Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="col-md-6 mx-auto">
      <div class="card p-4 shadow">
        <h3 class="text-center text-primary mb-3">Tambah Stok</h3>
        <form action="" method="post">
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" value="<?= $barang['nama_barang']; ?>" disabled>
          </div>

          <div class="mb-3">
            <label class="form-label">Stok Sekarang</label>
            <input type="text" class="form-control" value="<?= $barang['stok']; ?>" disabled>
          </div>

          <div class="mb-3">
            <label for="stok" class="form-label">Tambah Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" required>
          </div>

          <button type="submit" name="kirim" class="btn btn-success w-100">Tambah</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
