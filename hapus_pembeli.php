<?php
$conn = mysqli_connect("localhost","root","","db_trigger");
$id = $_GET["id_pembeli"];

$query = "DELETE FROM pembeli WHERE id_pembeli = '$id'";
mysqli_query($conn,$query);
header ("location: barang.php");

exit;


?>