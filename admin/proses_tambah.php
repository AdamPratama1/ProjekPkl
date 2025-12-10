<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['namaProduk']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['hargaProduk']);
    $deskripsi_menu = mysqli_real_escape_string($koneksi, $_POST['deskripsiProduk']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];

    if ($error !== UPLOAD_ERR_OK) {
        die("Upload gagal. Kode error: " . $error);
    }

    if (!empty($gambar)) {
        $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg'];
        $x = explode('.', $gambar);
        $ekstensi = strtolower(end($x));

        $nama_gambar_baru = rand(1, 999) . '-' . $gambar;
        // ✅ arahkan ke folder di luar admin/
        $upload_path = '../image/' . $nama_gambar_baru;

        if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
            if (move_uploaded_file($tmp, $upload_path)) {
                $query = "INSERT INTO menu (nama_menu, harga, deskripsi_menu, gambar_menu, stok)
                          VALUES ('$nama_menu', '$harga', '$deskripsi_menu', '$nama_gambar_baru', '$stok')";
                $result = mysqli_query($koneksi, $query);

                if ($result) {
                    echo "<script>alert('Data berhasil ditambahkan!'); window.location='produk.php';</script>";
                } else {
                    die('Query Error: ' . mysqli_errno($koneksi) . ' - ' . mysqli_error($koneksi));
                }
            } else {
                die("Gagal memindahkan file ke folder image/. Pastikan folder '../image' ada dan bisa ditulis.");
            }
        } else {
            echo "<script>alert('Ekstensi gambar hanya boleh jpg, jpeg, png!'); window.location='tambah_produk.php';</script>";
        }
    } else {
        echo "<script>alert('Gambar harus diupload!'); window.location='tambah_produk.php';</script>";
    }
} else {
    echo "Akses tidak diizinkan.";
}
?>
