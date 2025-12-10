<?php
include "koneksi.php"; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idUser = $_POST['idUser']; // bisa diambil dari session login jika ada
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $noTelp = $_POST['noTelp'];
    $metode = $_POST['metodePembayaran'];
    $pengiriman = $_POST['pengiriman'];
    $status = "Diproses";
    $tgl = date('Y-m-d');

    $query = "INSERT INTO pesanan (idUser, nama, alamat, noTelp, metodePembayaran, pengiriman, status, tglPesanan) 
              VALUES ('$idUser', '$nama', '$alamat', '$noTelp', '$metode', '$pengiriman', '$status', '$tgl')";

    if (mysqli_query($koneksi, $query)) {
        echo "Pesanan berhasil disimpan!";
        // redirect ke halaman riwayat atau sukses
        header("Location: riwayat.php");
    } else {
        echo "Gagal menyimpan pesanan: " . mysqli_error($koneksi);
    }
}
?>
