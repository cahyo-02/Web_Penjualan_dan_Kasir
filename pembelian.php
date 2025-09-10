<?php
require "functions.php";

$barang = tampil("SELECT * FROM barang");

if (isset($_POST["beli"])) {
    $id_barang = $_POST["id_barang"];
    $jumlah = $_POST["jumlah"];
    $nama_pembeli = htmlspecialchars($_POST["nama_pembeli"]);
    $alamat = htmlspecialchars($_POST["alamat"]);
    $no_hp = htmlspecialchars($_POST["no_hp"]);

    $stokSekarang = tampil("SELECT stok FROM barang WHERE id_barang = $id_barang")[0]["stok"];

    if ($jumlah > $stokSekarang) {
        echo "
        <script>
            alert('Stok tidak mencukupi!');
            document.location.href = 'pembelian.php';
        </script>";
    } else {
        $query = "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = $id_barang";
        mysqli_query($conn, $query);

        $tgl = date("Y-m-d");
        $queryPembeli = "INSERT INTO pembelian (id_barang, nama_pembeli, alamat, no_hp, jumlah, tgl_pembelian) 
                         VALUES ($id_barang, '$nama_pembeli', '$alamat', '$no_hp', $jumlah, '$tgl')";
        mysqli_query($conn, $queryPembeli);

        echo "
        <script>
            alert('Pembelian berhasil!');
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
    <title>Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Pembelian</h4>
        </div>
        <div class="card-body bg-white">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                    <input type="text" name="nama_pembeli" id="nama_pembeli" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="no_hp" class="form-label">No HP</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="id_barang" class="form-label">Pilih Barang</label>
                    <select name="id_barang" id="id_barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($barang as $b) : ?>
                            <option value="<?= $b["id_barang"]; ?>">
                                <?= $b["nama_barang"]; ?> (Stok: <?= $b["stok"]; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control" required min="1">
                </div>
                <button type="submit" name="beli" class="btn btn-success">Beli</button>
                <a href="barang.php" class="btn btn-secondary"> Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
