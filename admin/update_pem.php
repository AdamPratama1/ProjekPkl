<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idPembayaran = $_POST['idPembayaran'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($idPembayaran !== '' && $status !== '') {
        $idPembayaran = mysqli_real_escape_string($koneksi, $idPembayaran);
        $status = mysqli_real_escape_string($koneksi, $status);

        $query = "UPDATE pembayaran SET status = '$status' WHERE idPembayaran = '$idPembayaran'";
        if (mysqli_query($koneksi, $query)) {
            echo "Status berhasil diperbarui.";
        } else {
            echo "Gagal mengupdate status: " . mysqli_error($koneksi);
        }
    } else {
        echo "ID Pembayaran atau Status kosong.";
    }
} else {
    echo "Permintaan tidak valid.";
}
