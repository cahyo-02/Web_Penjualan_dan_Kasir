<?php
require "functions.php";

$pembelian = tampil("
    SELECT p.id_pembelian, p.nama_pembeli, p.alamat, p.no_hp, b.nama_barang, p.jumlah, p.tgl_pembelian
    FROM pembelian p
    JOIN barang b ON p.id_barang = b.id_barang
    ORDER BY p.id_pembelian DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Daftar Pembelian</h4>
        </div>
        <div class="card-body bg-white">
            <table class="table table-bordered table-striped">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Pembeli</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($pembelian as $p) : ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $p["nama_pembeli"]; ?></td>
                            <td><?= $p["alamat"]; ?></td>
                            <td><?= $p["no_hp"]; ?></td>
                            <td><?= $p["nama_barang"]; ?></td>
                            <td class="text-center"><?= $p["jumlah"]; ?></td>
                            <td><?= $p["tgl_pembelian"]; ?></td>
                            <td>
                                <a href="edit_pembeli.php?id_pembeli=<?= $rows['id_pembeli']; ?>" type="button" class="btn btn-primary">Edit</a>
                                <a href="hapus_pembeli.php?id_pembeli=<?= $rows['id_pembeli']; ?>" 
                                type="button" class="btn btn-secondary"
                                onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="pembelian.php" class="btn btn-success">Tambah Pembelian</a>
            <a href="barang.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
