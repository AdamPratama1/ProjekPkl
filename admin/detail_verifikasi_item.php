<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    echo "<script>alert('ID verifikasi tidak ditemukan'); window.location='verifikasi_pesanan.php';</script>";
    exit;
}

$idVerifikasi = intval($_GET['id']);

// Ambil data verifikasi utama
$qVerifikasi = mysqli_query($koneksi, "SELECT * FROM verifikasi_pembayaran WHERE id_verifikasi='$idVerifikasi'");
$dataVerif = mysqli_fetch_assoc($qVerifikasi);

if (!$dataVerif) {
    echo "<script>alert('Data verifikasi tidak ditemukan'); window.location='verifikasi_pesanan.php';</script>";
    exit;
}

$idUser = $dataVerif['id_users'];

// Ambil item-item verifikasi milik user ini
$qItem = mysqli_query($koneksi, "
    SELECT vi.*, m.harga, m.gambar_menu 
    FROM verifikasi_item vi 
    JOIN menu m ON vi.id_menu = m.id_menu 
    WHERE vi.id_users='$idUser'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Verifikasi Pesanan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  font-family: Arial, sans-serif;
  background:#f8f9fa;
  padding:40px;
}
.container {
  background:#fff;
  padding:30px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.1);
  max-width:900px;
  margin:auto;
}
h2 {
  margin-bottom:20px;
  color:#333;
}
table {
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
}
th, td {
  padding:10px;
  border-bottom:1px solid #ddd;
  text-align:left;
}
th {
  background:#007BFF;
  color:#fff;
}
img.menu-img {
  width:80px;
  height:80px;
  border-radius:8px;
  object-fit:cover;
  border:1px solid #ccc;
}
.back-btn {
  display:inline-block;
  margin-top:25px;
  background:#007bff;
  color:#fff;
  padding:10px 15px;
  border-radius:5px;
  text-decoration:none;
  transition:0.3s;
}
.back-btn:hover {
  background:#0056b3;
}
.detail-box {
  margin-bottom:25px;
  line-height:1.6;
}
.detail-box strong {
  color:#333;
}
.total-box {
  text-align:right;
  margin-top:10px;
  font-size:16px;
  font-weight:bold;
}
</style>
</head>
<body>

<div class="container">
  <h2><i class="fas fa-info-circle"></i> Detail Verifikasi Pesanan</h2>

  <h3>📦 Daftar Item yang Diverifikasi</h3>
  <table>
    <tr>
      <th>Gambar</th>
      <th>Nama Menu</th>
      <th>Harga</th>
      <th>Jumlah</th>
      <th>Subtotal</th>
    </tr>
    <?php
    $total = 0;
    while ($item = mysqli_fetch_assoc($qItem)) {
        $subtotal = $item['harga'] * $item['quantity'];
        $total += $subtotal;
    ?>
    <tr>
      <td><img src="../image/<?= htmlspecialchars($item['gambar_menu']) ?>" class="menu-img"></td>
      <td><?= htmlspecialchars($item['nama_menu']) ?></td>
      <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
      <td><?= htmlspecialchars($item['quantity']) ?></td>
      <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
    </tr>
    <?php } ?>
  </table>

  <div class="total-box">
    Total Pembayaran: Rp <?= number_format($total, 0, ',', '.') ?>
  </div>

  <a href="verifikasi_pesanan.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

</body>
</html>
