<?php
# menampilkan semua produk yang ada di database
include '../config/connection.php';

$sql = "SELECT * FROM products";
$result = $connect->query($sql);
?>

