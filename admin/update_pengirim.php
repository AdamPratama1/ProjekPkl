<?php
include 'koneksi.php';

if (isset($_POST['idPesanan']) && isset($_POST['pengiriman'])) {
    $idPesanan = mysqli_real_escape_string($koneksi, $_POST['idPesanan']);
    $pengiriman = mysqli_real_escape_string($koneksi, $_POST['pengiriman']);

    $query = "UPDATE pesanan SET pengiriman='$pengiriman' WHERE idPesanan='$idPesanan'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('Pengiriman berhasil diubah!'); window.location='pesanan.php';</script>";
        exit();
    } else {
        echo "Gagal update pengiriman: " . mysqli_error($koneksi);
    }
} else {
    echo "Data tidak lengkap.";
}
?>
