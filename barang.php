<?php
require "functions.php";
if (isset($_GET["cari"])) {
    $keyword = $_GET["keyword"];
    $barang = tampil("SELECT * FROM barang WHERE nama_barang LIKE '%$keyword%'");
} else {
    $barang = tampil("SELECT * FROM barang");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Data Barang</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="barang.php">Data Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="pembeli.php">Pembeli</a></li>
                    <li class="nav-item"><a class="nav-link" href="pembelian.php">Pembelian</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="text-center text-primary mb-4"> Data Tabel Barang</h1>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="tambah.php" class="btn btn-success"> Tambah Data</a>
            <form class="d-flex" action="" method="get">
                <input type="text" name="keyword" class="form-control me-2" placeholder="Cari nama..." 
                       value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                <button type="submit" name="cari" class="btn btn-primary">Cari</button>
            </form>
        </div>

        <table class="table table-bordered table-striped table-hover text-center">
            <thead class="table-primary">
                <tr>
                    <th>Id</th>
                    <th>Nama</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($barang as $rows): ?>
                <tr>
                    <td><?= $rows['id_barang']; ?></td>
                    <td><?= $rows['nama_barang']; ?></td>
                    <td><?= $rows['stok']; ?></td>
                    <td>Rp <?= number_format($rows['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit.php?id_barang=<?= $rows['id_barang']; ?>" type="button" class="btn btn-primary">Edit</a>
                        <a href="hapus.php?id_barang=<?= $rows['id_barang']; ?>" 
                           type="button" class="btn btn-secondary"
                           onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                        <a href="tambah_stok.php?id_barang=<?= $rows['id_barang']; ?>" 
                            type="button" class="btn btn-secondary">+ Tambah Stok</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
