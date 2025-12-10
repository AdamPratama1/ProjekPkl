<?php
session_start();
include "koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['role'])) {
    die("Akses ditolak! Anda belum login.");
}

// Pastikan data dikirim via POST
if (isset($_POST['id_pesanan']) && isset($_POST['status'])) {
    $id = intval($_POST['id_pesanan']);
    $statusBaru = $_POST['status'];

    // Validasi status agar hanya yang diizinkan
    $allowedStatus = ['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
    if (!in_array($statusBaru, $allowedStatus)) {
        die("Status tidak valid!");
    }

    // Ambil status lama dari database
    $queryCek = mysqli_query($koneksi, "SELECT status FROM pesanan WHERE id_pesanan = '$id'");
    if (!$queryCek) {
        die("Gagal mengambil data: " . mysqli_error($koneksi));
    }
    $data = mysqli_fetch_assoc($queryCek);
    $statusLama = $data['status'];


    // Jika lolos semua pengecekan, lakukan update
    $query = "UPDATE pesanan SET status = '$statusBaru' WHERE id_pesanan = '$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: pesanan.php");
        exit;
    } else {
        die("Gagal update status: " . mysqli_error($koneksi));
    }
} else {
    die("Data tidak lengkap!");
}
?>
