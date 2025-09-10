<?php
$conn = mysqli_connect("localhost","root","","db_trigger");

function tampil($query){
    global $conn;
    $result = mysqli_query($conn,$query);
    $rows =[];
    while ($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;

    }
    return $rows;
}

function tambah($data) {
    global $conn;
    $nama = htmlspecialchars($data["nama_barang"]);
    $stok = htmlspecialchars($data["stok"]);
    $harga = htmlspecialchars($data["harga"]);

    $query = "INSERT INTO barang (nama_barang, stok, harga) 
              VALUES ('$nama','$stok','$harga')";
    mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

function tambahpembeli($data) {
    global $conn;
    $nama_pembeli = htmlspecialchars($data["nama_pembeli"]);
    $nama_barang  = htmlspecialchars($data["nama_barang"]);
    $jumlah       = htmlspecialchars($data["jumlah"]);
    $alamat       = htmlspecialchars($data["alamat"]);
    $no_hp        = htmlspecialchars($data["no"]);

    $query = "INSERT INTO pembeli (nama_pembeli, nama_barang, jumlah, alamat, no_hp) 
              VALUES ('$nama_pembeli','$nama_barang','$jumlah','$alamat','$no_hp')";
    
    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}


function edit($data) {
    global $conn;
    $id = (int)$data["id_barang"];
    $nama = htmlspecialchars($data["nama"]);
    $stok = htmlspecialchars($data["stok"]);
    $harga = htmlspecialchars($data["harga"]);

    $query = "UPDATE barang SET 
                nama_barang = '$nama',
                stok = '$stok',
                harga = '$harga'
              WHERE id_barang = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function editPembeli($data) {
    global $conn;
    $id           = (int)$data["id_pembeli"];
    $nama_pembeli = htmlspecialchars($data["nama_pembeli"]);
    $nama_barang  = htmlspecialchars($data["nama_barang"]);
    $jumlah       = htmlspecialchars($data["jumlah"]);
    $alamat       = htmlspecialchars($data["alamat"]);
    $no_hp        = htmlspecialchars($data["no"]);

    $query = "UPDATE pembeli SET 
                nama_pembeli = '$nama_pembeli',
                nama_barang  = '$nama_barang',
                jumlah       = '$jumlah',
                alamat       = '$alamat',
                no_hp        = '$no_hp'
              WHERE id_pembeli = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function tambah_stok($data) {
    global $conn;
    $id_barang = (int)$data["id_barang"];
    $stok_baru = (int)$data["stok"];

    $result = mysqli_query($conn, "SELECT stok FROM barang WHERE id_barang = $id_barang");
    $row = mysqli_fetch_assoc($result);
    $stok_lama = (int)$row["stok"];

    $stok_total = $stok_lama + $stok_baru;

    $query = "UPDATE barang SET stok = $stok_total WHERE id_barang = $id_barang";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


function hapus(){

}

function hapuspembeli(){

}




?>