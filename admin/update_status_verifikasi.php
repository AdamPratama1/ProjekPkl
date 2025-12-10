<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $idVerifikasi = $_GET['id'];
    $statusBaru = $_GET['status']; // Diterima atau Ditolak

    // Ambil data verifikasi pembayaran
    $qVerif = mysqli_query($koneksi, "SELECT * FROM verifikasi_pembayaran WHERE id_verifikasi='$idVerifikasi'");
    $dataVerif = mysqli_fetch_assoc($qVerif);

    if (!$dataVerif) {
        die("Data verifikasi tidak ditemukan!");
    }

    // === Jika pembayaran diterima, pindahkan ke tabel pesanan + item_pesanan ===
    if ($statusBaru == 'Diterima') {
        $idUser = $dataVerif['id_users'];
        $tglPesanan = date("Y-m-d H:i:s");

        // Simpan ke tabel pesanan
        $insertPesanan = "
            INSERT INTO pesanan (id_users, nama_lengkap, no_telp, pengiriman, daerah, alamat, metode_bayar, bukti_bayar, status, tgl_pesanan)
            VALUES (
                '{$dataVerif['id_users']}',
                '{$dataVerif['nama_lengkap']}',
                '{$dataVerif['no_telp']}',
                '{$dataVerif['pengiriman']}',
                '{$dataVerif['daerah']}',
                '{$dataVerif['alamat']}',
                '{$dataVerif['metode_pembayaran']}',
                '{$dataVerif['bukti_bayar']}',
                'Menunggu Konfirmasi',
                '$tglPesanan'
            )
        ";
        mysqli_query($koneksi, $insertPesanan) or die("Gagal insert pesanan: " . mysqli_error($koneksi));

        // Ambil ID pesanan yang baru saja dibuat
        $idPesananBaru = mysqli_insert_id($koneksi);

        // Ambil item dari keranjang user
        $qKeranjang = mysqli_query($koneksi, "
            SELECT k.id_menu, m.nama_menu, k.quantity, (m.harga * k.quantity) AS subtotal
            FROM keranjang k
            JOIN menu m ON k.id_menu = m.id_menu
            WHERE k.id_users = '$idUser'
        ");

        // Masukkan ke tabel item_pesanan
        while ($item = mysqli_fetch_assoc($qKeranjang)) {
            mysqli_query($koneksi, "
                INSERT INTO item_pesanan (id_users, id_pesanan, id_menu, nama_menu, quantity, subtotal)
                VALUES (
                    '$idUser',
                    '$idPesananBaru',
                    '{$item['id_menu']}',
                    '{$item['nama_menu']}',
                    '{$item['quantity']}',
                    '{$item['subtotal']}'
                )
            ");
        }

        // Kosongkan keranjang
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_users = '$idUser'");

        // Update status verifikasi menjadi Diterima
        mysqli_query($koneksi, "UPDATE verifikasi_pembayaran SET status='Diterima' WHERE id_verifikasi='$idVerifikasi'");

        echo "<script>alert('Pembayaran diterima dan pesanan berhasil dipindahkan.'); window.location='verifikasi_pembayaran.php';</script>";
        exit;
    } 
    elseif ($statusBaru == 'Ditolak') {
        mysqli_query($koneksi, "UPDATE verifikasi_pembayaran SET status='Ditolak' WHERE id_verifikasi='$idVerifikasi'");
        echo "<script>alert('Pembayaran ditolak.'); window.location='verifikasi_pembayaran.php';</script>";
        exit;
    }
}
?>
