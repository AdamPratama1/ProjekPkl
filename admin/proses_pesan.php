<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $idUser = mysqli_real_escape_string($koneksi, $_POST['idUser']);
    $namaLengkap = mysqli_real_escape_string($koneksi, $_POST['namaLengkap']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $noTelp = mysqli_real_escape_string($koneksi, $_POST['noTelp']);
    $metode = mysqli_real_escape_string($koneksi, $_POST['metodePembayaran']);
    $pengiriman = mysqli_real_escape_string($koneksi, $_POST['pengiriman']);
    $daerah = mysqli_real_escape_string($koneksi, $_POST['daerah']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tglPesanan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $upload_dir = '../bukti/';
    $file_name = $_FILES['buktiPembayaran']['name'];
    $tmp_file = $_FILES['buktiPembayaran']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = ['jpg', 'jpeg', 'png'];
    if (!in_array($file_ext, $allowed)) {
        echo "<div class='message error'>Format file tidak valid. Hanya JPG, JPEG, PNG yang diizinkan.</div>";
    } else {
        $new_file_name = uniqid('bukti_', true) . '.' . $file_ext;
        $target_file = $upload_dir . $new_file_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        if (move_uploaded_file($tmp_file, $target_file)) {
            $query = "INSERT INTO pesanan (
                        idUser, namaLengkap, alamat, noTelp, metodePembayaran, daerah, buktiPembayaran, pengiriman, tglPesanan, status
                    ) VALUES (
                        '$idUser', '$namaLengkap', '$alamat', '$noTelp', '$metode', '$daerah', '$new_file_name', '$pengiriman', '$tgl', '$status'
                    )";

            if (mysqli_query($koneksi, $query)) {
                echo "<script>alert('Pesanan Berhasil Ditambahkan!');window.location='pesanan.php';</script>";
            } else {
                echo "<div class='message error'>Gagal menambahkan pesanan: " . mysqli_error($koneksi) . "</div>";
            }
        } else {
            echo "<div class='message error'>Upload bukti pembayaran gagal!</div>";
        }
    }
}
?>
