<?php
include "koneksi.php";

if (isset($_GET['id_pesanan']) && !empty($_GET['id_pesanan'])) {
    $id_pesanan = intval($_GET['id_pesanan']);

    // Hapus dulu item pesanan (jika ada tabel item_pesanan atau detailpesanan)
    $hapusItem = $koneksi->prepare("DELETE FROM item_pesanan WHERE id_pesanan = ?");
    if ($hapusItem) {
        $hapusItem->bind_param("i", $id_pesanan);
        $hapusItem->execute();
        $hapusItem->close();
    }

    // Hapus pesanan utama
    $hapusPesanan = $koneksi->prepare("DELETE FROM pesanan WHERE id_pesanan = ?");
    if ($hapusPesanan) {
        $hapusPesanan->bind_param("i", $id_pesanan);
        $hapusPesanan->execute();

        if ($hapusPesanan->affected_rows > 0) {
            echo "<script>
                    alert('✅ Pesanan berhasil dihapus!');
                    window.location.href = 'pesanan.php';
                  </script>";
        } else {
            echo "<script>
                    alert('⚠️ Pesanan tidak ditemukan di database!');
                    window.location.href = 'pesanan.php';
                  </script>";
        }

        $hapusPesanan->close();
    } else {
        echo "<script>
                alert('❌ Query penghapusan gagal: " . addslashes($koneksi->error) . "');
                window.location.href = 'pesanan.php';
              </script>";
    }

} else {
    echo "<script>
            alert('❗ ID pesanan tidak ditemukan di URL!');
            window.location.href = 'pesanan.php';
          </script>";
}
?>
