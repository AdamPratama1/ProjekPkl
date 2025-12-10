<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['id_users'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah ada id pesanan
if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit;
}

$id = intval($_GET['id']);
$idUser = $_SESSION['id_users'];

// Update pesanan jadi dibatalkan
$sql = "UPDATE pesanan 
        SET status='Dibatalkan' 
        WHERE id_pesanan='$id' 
        AND id_users='$idUser'
        AND status='Menunggu Konfirmasi'";

if (mysqli_query($koneksi, $sql)) {
    header("Location: riwayat.php");
} else {
    echo "Gagal membatalkan pesanan.";
}
?>
