<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['idUser'])) {
    die("Anda belum login.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$idUser = $_SESSION['idUser'];
$nama = $_POST['nama'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$noTelp = $_POST['noTelp'] ?? '';
$daerah = $_POST['daerah'] ?? '';
$metode = $_POST['metodePembayaran'] ?? '';
$pengiriman = $_POST['pengiriman'] ?? '';
$cart = json_decode($_POST['cart'] ?? '[]', true);
$tgl = date('Y-m-d H:i:s');
$status = 'Menunggu Konfirmasi';

if (empty($cart)) {
    die("Keranjang kosong atau tidak valid.");
}

// Upload bukti pembayaran (jika bukan COD)
$buktiFile = '';
if ($metode !== 'COD' && isset($_FILES['buktiBayar']) && $_FILES['buktiBayar']['error'] === 0) {
    $dir = __DIR__ . '/../beranda/bukti/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $buktiFile = time() . '_' . basename($_FILES['buktiBayar']['name']);
    move_uploaded_file($_FILES['buktiBayar']['tmp_name'], $dir . $buktiFile);
}

// 🟢 Simpan ke tabel pesanan
$stmt = $koneksi->prepare("
    INSERT INTO pesanan 
    (idUser, namaLengkap, noTelp, pengiriman,daerah, alamat, metodePembayaran, buktiPembayaran, status, tglPesanan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("issssssss", $idUser, $nama, $noTelp, $pengiriman,$daerah, $alamat, $metode, $buktiFile, $status, $tgl);
$stmt->execute();
$idPesanan = $stmt->insert_id;
$stmt->close();

// 🟢 Simpan ke tabel detailpesanan
$stmt2 = $koneksi->prepare("
    INSERT INTO detailpesanan (idPesanan, idProduk, gambar, quantity, subtotal)
    VALUES (?, ?, ?, ?, ?)
");

foreach ($cart as $item) {
    $idProduk = intval($item['idProduk']);
    $gambar = $item['image'] ?? '';
    $qty = intval($item['quantity']);
    $sub = floatval($item['price']) * $qty;

    // ganti tipe data terakhir jadi 'd' (double)
    $stmt2->bind_param("iisid", $idPesanan, $idProduk, $gambar, $qty, $sub);
    $stmt2->execute();
}

$stmt2->close();

echo "Pesanan berhasil dibuat!";
?>
