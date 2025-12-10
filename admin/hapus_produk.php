<?php
include "koneksi.php";

if (isset($_GET['id_menu'])) {
    $id_menu = intval($_GET['id_menu']);

    // Ambil nama file gambar terlebih dahulu
    $query_select = "SELECT gambar_menu FROM menu WHERE id_menu = $id_menu";
    $result_select = mysqli_query($koneksi, $query_select);

    if (!$result_select) {
        die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($result_select);

    if ($data) {
        $gambar = $data['gambar_menu'];

        // Hapus file gambar jika ada
        if (!empty($gambar) && file_exists("image/$gambar")) {
            unlink("image/$gambar");
        }

        // Hapus data dari tabel menu
        $query_delete = "DELETE FROM menu WHERE id_menu = $id_menu";
        $result_delete = mysqli_query($koneksi, $query_delete);

        if (!$result_delete) {
            die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
        } else {
            echo "<script>alert('Data berhasil dihapus!'); window.location='produk.php';</script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='produk.php';</script>";
    }
} else {
    echo "<script>alert('ID menu tidak ditemukan di URL!'); window.location='produk.php';</script>";
}
?>
