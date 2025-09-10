<?php
require "functions.php";

if (isset($_GET['id_barang'])) {
    $id = (int)$_GET['id_barang'];
    $result = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = $id");
    $rows = mysqli_fetch_assoc($result);

    if (!$rows) {
        echo "<script>
                alert('Data tidak ditemukan');
                document.location.href = 'barang.php';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('ID Barang tidak ditemukan');
            document.location.href = 'barang.php';
          </script>";
    exit;
}

if (isset($_POST["submit"])) {
    if (edit($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah');
                document.location.href = 'barang.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah');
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
  <title>Edit Data Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 15px;
      border: 1px solid #e3e6f0;
    }
    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0b5ed7;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="col-md-6 mx-auto">
      <div class="card shadow p-4">
        <h2 class="text-center text-primary mb-4">Edit Data Barang</h2>
        <form action="" method="post">
          <input type="hidden" name="id_barang" value="<?= $rows['id_barang']; ?>">

          <div class="mb-3">
            <label for="nama" class="form-label fw-bold">Nama Barang</label>
            <input type="text" name="nama" id="nama" class="form-control" 
                   value="<?= $rows['nama_barang']; ?>" required>
          </div>

          <div class="mb-3">
            <label for="stok" class="form-label fw-bold">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" 
                   value="<?= $rows['stok']; ?>" required>
          </div>

          <div class="mb-3">
            <label for="harga" class="form-label fw-bold">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control" 
                   value="<?= $rows['harga']; ?>" required>
          </div>

          <button type="submit" name="submit" class="btn btn-primary w-100">Ubah Data</button>
          <a href="barang.php" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
