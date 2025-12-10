<?php
include "koneksi.php";


$idUser = $_POST['idUser'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$noTelp = $_POST['noTelp'];
$komentar = mysqli_real_escape_string($koneksi, $_POST['komentar']);



$sql = "INSERT INTO ulasan (idUser, nama, email, noTelp, komentar) 
        VALUES ('$idUser', '$nama', '$email', '$noTelp', '$komentar')";

if (mysqli_query($koneksi, $sql)) {
    echo"<script>alert('Ulasan Berhasil ditambahkan!');window.location='ulasan.php';</script>";
} else {
    echo "Gagal menyimpan ulasan: " . mysqli_error($koneksi);
}
?>
