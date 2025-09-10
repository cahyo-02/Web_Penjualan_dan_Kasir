<?php
$conn = mysqli_connect("localhost","root","","db_trigger");
$id = $_GET["id_barang"];

$query = "DELETE FROM barang WHERE id_barang = '$id'";
mysqli_query($conn,$query);
header ("location: barang.php");

exit;


?>