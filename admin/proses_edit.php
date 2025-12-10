<?php
include "koneksi.php";

// Pastikan semua data ada
if (!isset($_POST['id_menu'])) {
    echo "<script>alert('ID menu tidak ditemukan.');window.location='produk.php';</script>";
    exit;
}

$id_menu = $_POST['id_menu'];
$nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
$harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
$deskripsi_menu = mysqli_real_escape_string($koneksi, $_POST['deskripsi_menu']);
$stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
$gambar = $_FILES['gambar']['name'];

// Cek apakah user upload gambar baru
if (!empty($gambar)) {
    $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg', 'JPG'];
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['gambar']['tmp_name'];
    $angka_acak = rand(1, 999);
    $nama_gambar_baru = $angka_acak . '-' . $gambar;

    if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
        $upload_path = '../image/' . $nama_gambar_baru;

        // Ambil data gambar lama dari DB untuk dihapus
        $result = mysqli_query($koneksi, "SELECT gambar_menu FROM menu WHERE id_menu='$id_menu'");
        $data_lama = mysqli_fetch_assoc($result);
        $gambar_lama = $data_lama['gambar_menu'];

        // Coba pindahkan file
        if (move_uploaded_file($file_tmp, $upload_path)) {
            // Hapus gambar lama kalau ada
            if (!empty($gambar_lama) && file_exists('../image/' . $gambar_lama)) {
                unlink('../image/' . $gambar_lama);
            }

            // Update ke database
            $query = "UPDATE menu SET 
                        nama_menu = '$nama_menu',
                        harga = '$harga',
                        deskripsi_menu = '$deskripsi_menu',
                        gambar_menu = '$nama_gambar_baru',
                        stok = '$stok'
                      WHERE id_menu = '$id_menu'";
            $update = mysqli_query($koneksi, $query);

            if ($update) {
                echo "<script>alert('Data menu berhasil diperbarui!');window.location='produk.php';</script>";
            } else {
                die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
            }
        } else {
            echo "<script>alert('Gagal memindahkan file ke folder image/. Pastikan folder image bisa ditulis.');window.location='produk.php';</script>";
        }
    } else {
        echo "<script>alert('Ekstensi gambar hanya boleh jpg, jpeg, atau png.');window.location='produk.php';</script>";
    }
} else {
    // Jika gambar tidak diganti, tetap update data lainnya
    $query = "UPDATE menu SET 
                nama_menu = '$nama_menu',
                harga = '$harga',
                deskripsi_menu = '$deskripsi_menu',
                stok = '$stok'
              WHERE id_menu = '$id_menu'";
    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>alert('Data menu berhasil diperbarui tanpa mengubah gambar!');window.location='produk.php';</script>";
    } else {
        die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
    }
}
?>
