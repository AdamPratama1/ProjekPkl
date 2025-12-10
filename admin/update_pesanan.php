<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idPesanan = mysqli_real_escape_string($koneksi, $_POST['idPesanan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "UPDATE pesanan SET status = '$status' WHERE idPesanan = '$idPesanan'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('Status berhasil diubah!'); window.location='pesanan.php';</script>";
        exit();
    } else {
        echo "Gagal memperbarui status: " . mysqli_error($koneksi);
    }
}
?>
