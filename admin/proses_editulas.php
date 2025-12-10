<?php
include "koneksi.php";

$idUlasan = $_POST['idUlasan'];
$nama     = $_POST['nama'];
$email    = $_POST['email'];
$noTelp   = $_POST['noTelp'];
$komentar = $_POST['komentar'];

$query = "UPDATE ulasan SET 
            nama = '$nama',
            email = '$email',
            noTelp = '$noTelp',
            komentar = '$komentar',
          WHERE idUlasan = '$idUlasan'";

$result = mysqli_query($koneksi, $query);

if ($result) {
    echo "<script>alert('Data ulasan berhasil diupdate');window.location='ulasan.php';</script>";
} else {
    echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');window.history.back();</script>";
}
?>
