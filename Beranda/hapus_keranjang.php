<?php
include 'koneksi.php';
session_start();

$id = $_POST['id_keranjang'];
mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang='$id'");
header("Location: keranjang.php");
exit;
?>
