<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login (SESSION BENAR)
if (!isset($_SESSION['id_users'])) {
    header("Location: login.php");
    exit;
}

$idUser = $_SESSION['id_users'];

// Pastikan ada id pesanan yang dikirim
if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit;
}

$idPesanan = intval($_GET['id']);

// Cek apakah pesanan milik user ini dan statusnya "Dikirim"
$sqlCek = "SELECT * FROM pesanan WHERE id_pesanan = ? AND id_users = ? AND status = 'Dikirim'";
$stmt = mysqli_prepare($koneksi, $sqlCek);
mysqli_stmt_bind_param($stmt, "ii", $idPesanan, $idUser);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo "<script>alert('Pesanan tidak ditemukan atau status bukan Dikirim.');window.location='riwayat.php';</script>";
    exit;
}

// Update status jadi selesai
$sqlUpdate = "UPDATE pesanan SET status='Selesai' WHERE id_pesanan = ? AND id_users = ?";
$stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
mysqli_stmt_bind_param($stmtUpdate, "ii", $idPesanan, $idUser);
$success = mysqli_stmt_execute($stmtUpdate);

if ($success) {
    echo "<script>alert('Terima kasih telah memesan! 😊');window.location='riwayat.php';</script>";
} else {
    echo "<script>alert('Gagal memperbarui status pesanan.');window.location='riwayat.php';</script>";
}
?>
