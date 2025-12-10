<?php
session_start();
include 'koneksi.php';

// Pastikan user login — FIX SESSION
$idUser = $_SESSION['id_users'] ?? null;
if (!$idUser) {
    header("Location: login.php");
    exit;
}

// Ambil data keranjang
$query = "
    SELECT 
        k.id_menu,
        k.nama_menu,
        k.quantity AS jumlah,
        COALESCE(m.harga, 0) AS harga,
        COALESCE(m.gambar_menu, '') AS gambar_menu
    FROM keranjang k
    LEFT JOIN menu m ON k.id_menu = m.id_menu
    WHERE k.id_users = '$idUser'
";
$result = mysqli_query($koneksi, $query);
if (!$result) die("Query Error (ambil keranjang): " . mysqli_error($koneksi));

$cart = [];
$totalHarga = 0;

while ($row = mysqli_fetch_assoc($result)) {
    if ($row['id_menu']) {
        $cart[] = $row;
        $totalHarga += ($row['harga'] * $row['jumlah']);
    }
}

if (empty($cart)) {
    echo "<script>alert('Keranjang masih kosong!'); window.location='menu.php';</script>";
    exit;
}

// ===== PROSES SIMPAN KE VERIFIKASI PEMBAYARAN =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaLengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap'] ?? '');
    $noTelp = mysqli_real_escape_string($koneksi, $_POST['no_telp'] ?? '');
    $pengiriman = mysqli_real_escape_string($koneksi, $_POST['pengiriman'] ?? '');
    $daerah = mysqli_real_escape_string($koneksi, $_POST['daerah'] ?? '');
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
    $metodeBayar = mysqli_real_escape_string($koneksi, $_POST['metode_bayar'] ?? '');
    $status = "Menunggu Verifikasi";
    $tanggal = date("Y-m-d H:i:s");

    // Upload bukti bayar
    $buktiBayar = null;
    if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === 0) {
        $targetDir = "bukti/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['bukti_bayar']['name']);
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes) && move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $targetFile)) {
            $buktiBayar = $fileName;
        }
    }

    if (empty($namaLengkap) || empty($noTelp) || empty($alamat) || empty($pengiriman) || empty($metodeBayar)) {
        echo "<script>alert('Lengkapi semua data pelanggan dan metode pembayaran.');</script>";
    } else {

        // Simpan ke verifikasi_pembayaran
        $sqlVerif = "INSERT INTO verifikasi_pembayaran 
            (id_users, nama_lengkap, no_telp, pengiriman, daerah, alamat, metode_bayar, bukti_bayar, status)
            VALUES 
            ('$idUser','$namaLengkap','$noTelp','$pengiriman','$daerah','$alamat','$metodeBayar','$buktiBayar','$status')";
        
        mysqli_query($koneksi, $sqlVerif) or die("Gagal menyimpan verifikasi pembayaran: " . mysqli_error($koneksi));

        // Simpan item ke verifikasi_item
        foreach ($cart as $item) {
            $idMenu = $item['id_menu'];
            $namaMenu = mysqli_real_escape_string($koneksi, $item['nama_menu']);
            $quantity = $item['jumlah'];
            $subtotal = $item['harga'] * $quantity;

            $sqlItem = "
                INSERT INTO verifikasi_item (id_users, id_menu, nama_menu, quantity, subtotal)
                VALUES ('$idUser', '$idMenu', '$namaMenu', '$quantity', '$subtotal')
            ";
            mysqli_query($koneksi, $sqlItem) or die('Gagal menyimpan item verifikasi: ' . mysqli_error($koneksi));
        }

        // Hapus keranjang
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_users='$idUser'");

        echo "<script>
                alert('✅ Pesanan berhasil dikirim! Menunggu verifikasi pembayaran dari admin.');
                window.location='riwayat.php';
              </script>";
        exit;
    }
}
?>




<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout Pesanan</title>
<link rel="stylesheet" href="stylesberanda.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#fff8f0; font-family:'Segoe UI', Arial, sans-serif; margin:0; padding:0; }
nav ul { list-style:none; display:flex; justify-content:center; gap:25px; padding:10px 0; background:#374541; margin:0; }
nav a { text-decoration:none; color:white; font-weight:500; }
nav a:hover { color:#ffb347; }
header { display:flex; align-items:center; justify-content:center; gap:15px; padding:10px 0; background:#374541; color:white; }
.container { max-width:800px; margin:40px auto; }
.card { background:#fff; padding:25px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
.table img { width:100px; height:70px; object-fit:cover; border-radius:8px; align-items: center;}
.btn-success { background:#e67e22; border:none; transition:0.3s; }
.btn-success:hover { background:#cf711f; }
#barcodeContainer img { width:200px; height:200px; }
</style>
</head>
<body>

<div class="container card">
    <h2 class="text-center text-danger mb-4">Form Data Pelanggan & Ringkasan Pesanan</h2>

    <table class="table table-bordered align-middle text-center">
        <thead class="table-danger">
            <tr>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $c): ?>
            <tr>
                <td><img src="../image/<?= htmlspecialchars($c['gambar_menu']) ?>" alt=""></td>
                <td><?= htmlspecialchars($c['nama_menu']) ?></td>
                <td><?= (int)$c['jumlah'] ?></td>
                <td>Rp <?= number_format($c['harga'],0,',','.') ?></td>
                <td>Rp <?= number_format($c['harga'] * $c['jumlah'],0,',','.') ?></td>
            </tr>
        <?php endforeach; ?>
            <tr>
                <td colspan="4" class="text-end"><strong>Total</strong></td>
                <td><strong>Rp <?= number_format($totalHarga,0,',','.') ?></strong></td>
            </tr>
        </tbody>
    </table>

    <hr>

    <form method="POST" enctype="multipart/form-data" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Telp</label>
            <input type="text" name="no_telp" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Metode Pengiriman</label>
            <select name="pengiriman" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Antar Kealamat">Antar ke Alamat</option>
                <option value="Ambil Ditempat">Ambil Ditempat</option>
            </select>
        </div>

        <div class="mb-3">
    <label class="form-label">Daerah</label>
    <select name="daerah" class="form-select" required>
        <option value="">-- Pilih Daerah Pengiriman --</option>
        <option value="Purbalingga">Purbalingga</option>
        <option value="Purwokerto">Purwokerto</option>
        <option value="Banyumas">Banyumas</option>
        <option value="Banjarnegara">Banjarnegara</option>
        <option value="Kebumen">Kebumen</option>
        <option value="Cilacap">Cilacap</option>
        <option value="Pemalang">Pemalang</option>
        <option value="Tegal">Tegal</option>
        <option value="Brebes">Brebes</option>
    </select>
</div>


        <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Metode Pembayaran</label>
            <select name="metode_bayar" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="DANA">DANA</option>
                <option value="GOPAY">GOPAY</option>
            </select>
        </div>

        <!-- Barcode DANA -->
        <div class="mb-3" id="barcodeContainer" style="display:none;">
            <label class="form-label">Scan QR DANA:</label>
            <div>
                <img id="barcodeDana" src="qris saya.png" alt="QR DANA">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Bukti Pembayaran (jika ada)</label>
            <input type="file" name="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="keranjang.php" class="btn btn-secondary w-50 me-2">← Kembali</a>
            <button type="submit" class="btn btn-success w-50">Simpan Pesanan</button>
        </div>
    </form>
</div>

<script>
const metodeBayarSelect = document.querySelector('select[name="metode_bayar"]');
const barcodeContainer = document.getElementById('barcodeContainer');
metodeBayarSelect.addEventListener('change', function() {
    barcodeContainer.style.display = this.value === 'DANA' ? 'block' : 'none';
});
</script>

</body>
</html>
