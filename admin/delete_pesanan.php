<?php
include "koneksi.php";

if (isset($_GET['idPesanan'])) {
    $idPesanan = intval($_GET['idPesanan']);

    $query = "DELETE FROM pesanan WHERE idPesanan = $idPesanan";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: pesanan.php");
        exit;
    } else {
        echo "Gagal menghapus data.";
    }
} else {
    echo "ID pesanan tidak ditemukan.";
}
?>
