<?php 
include "koneksi.php";


if (isset($_GET['idUlasan'])) {
  $idUlasan = $_GET['idUlasan'];

    $query = "DELETE FROM ulasan WHERE idUlasan='$idUlasan'";
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        die("Query Error : " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
    } else {
        echo "<script>alert('Data Berhasil Dihapus!');window.location='ulasan.php';</script>";
    }
} else {
    echo "ID produk tidak ditemukan di URL.";
}
?>
