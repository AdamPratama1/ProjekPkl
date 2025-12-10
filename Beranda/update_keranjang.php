<?php
include 'koneksi.php';
session_start();

$id = $_POST['id_keranjang'];
$action = $_POST['action'];

$q = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_keranjang='$id'");
$data = mysqli_fetch_assoc($q);
$qty = $data['quantity'];
$hargaPerItem = $data['total_harga'] / $qty;

if ($action == 'tambah') {
    $qty++;
} elseif ($action == 'kurang' && $qty > 1) {
    $qty--;
}

$total = $qty * $hargaPerItem;
mysqli_query($koneksi, "UPDATE keranjang SET quantity='$qty', total_harga='$total' WHERE id_keranjang='$id'");
header("Location: keranjang.php");
exit;
?>
