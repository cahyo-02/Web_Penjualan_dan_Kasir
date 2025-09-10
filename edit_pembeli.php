<?php
require "functions.php";

if (isset($_GET['id_pembeli'])) {
    $id = (int)$_GET['id_pembeli'];
    $result = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli = $id");
    $rows = mysqli_fetch_assoc($result);

    if (!$rows) {
        echo "<script>
                alert('Data tidak ditemukan');
                document.location.href = 'pembeli.php';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('ID Pembeli tidak ditemukan');
            document.location.href = 'pembeli.php';
          </script>";
    exit;
}

if (isset($_POST["submit"])) {
    if (edit($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah');
                document.location.href = 'pembeli.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah');
                document.location.href = 'pembeli.php';
              </script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Pembeli</title>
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
        <h2 class="text-center text-primary mb-4">Edit Data Pembeli</h2>
        <form action="" method="post">
          <input type="hidden" name="id_pembeli" value="<?= $rows['id_pembeli']; ?>">

          <div class="mb-3">
            <label for="nama_pembeli" class="form-label fw-bold">Nama Pembeli</label>
            <input type="text" name="nama_pembeli" id="nama_pembeli" class="form-control"
                   value="<?= $rows['nama_pembeli']; ?>" required>
          </div>

          <div class="mb-3">
            <label for="nama_barang" class="form-label fw-bold">Nama Barang</label>
            <input type="text" name="nama_barang" id="nama_barang" class="form-control"
                   value="<?= $rows['nama_barang']; ?>" required>
          </div>

          <div class="mb-3">
            <label for="jumlah" class="form-label fw-bold">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control"
                   value="<?= $rows['jumlah']; ?>" required>
          </div>

          <div class="mb-3">
            <label for="alamat" class="form-label fw-bold">Alamat</label>
            <input type="text" name="alamat" id="alamat" class="form-control"
                   value="<?= $rows['alamat']; ?>" required>
          </div>

          <div class="mb-3">
            <label for="no_hp" class="form-label fw-bold">No HP</label>
            <input type="number" name="no_hp" id="no_hp" class="form-control"
                   value="<?= $rows['no_hp']; ?>" required>
          </div>

          <button type="submit" name="submit" class="btn btn-primary w-100">Ubah Data</button>
          <a href="pembeli.php" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
