<?php
session_start();
include "koneksi.php";

// Pastikan user login
if (!isset($_SESSION['idUser'])) {
    header("Location: login.php");
    exit();
}

$idUser = $_SESSION['idUser'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = $_POST['nama'] ?? '';
    $alamat    = $_POST['alamat'] ?? '';
    $noTelp    = $_POST['noTelp'] ?? '';
    $daerah    = $_POST['daerah'] ?? '';
    $metode    = $_POST['metodePembayaran'] ?? '';
    $pengiriman= $_POST['pengiriman'] ?? '';
    $total     = $_POST['total'] ?? 0;

    // Upload bukti pembayaran (opsional)
    $buktiPembayaran = '';
    if (!empty($_FILES['bukti']['name'])) {
        $targetDir = "bukti/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['bukti']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)) {
            $buktiPembayaran = $fileName;
        }
    }

    // Simpan pesanan
    $stmt = $koneksi->prepare("INSERT INTO pesanan 
        (idUser, namaLengkap, alamat, noTelp, daerah, metodePembayaran, pengiriman, tglPesanan, status, buktiPembayaran) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'Menunggu Konfirmasi', ?)");
    $stmt->bind_param("isssssss", $idUser, $nama, $alamat, $noTelp, $daerah, $metode, $pengiriman, $buktiPembayaran);
    $stmt->execute();
    $idPesanan = $stmt->insert_id;
    $stmt->close();

    // Simpan detail pesanan dari cart
    $cart = json_decode($_POST['cart'] ?? '[]', true);
    if (!empty($cart)) {
        $stmtDetail = $koneksi->prepare("INSERT INTO detailpesanan (idPesanan, idProduk, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        foreach ($cart as $item) {
            $idProduk = (int)$item['id'];
            $jumlah   = (int)$item['quantity'];
            $harga    = (int)$item['price'];
            $subtotal = $jumlah * $harga;

            $stmtDetail->bind_param("iiii", $idPesanan, $idProduk, $jumlah, $subtotal);
            $stmtDetail->execute();
        }
        $stmtDetail->close();
    }

    echo "<script>
        alert('Pembayaran berhasil! Pesanan Anda menunggu konfirmasi.');
        localStorage.removeItem('cart');
        window.location='riwayat.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran</title>
    <link rel="stylesheet" href="stylesberanda.css">
    <style>
        .order-item { display: flex; justify-content: space-between; margin: 5px 0; }
        #dana-barcode { display: none; margin-top: 10px; }
        #dana-barcode img { width: 200px; }
    </style>
</head>
<body>
    <header>
        <img src="logoresto.png" alt="">
        <nav>
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="tentang kami.php">Tentang Kami</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="riwayat.php">Riwayat</a></li>
                <li><a href="keranjang.php">🛒</a></li>
                <li><a href="profil.php"><button>👤</button></a></li>
            </ul>
        </nav>
    </header>

    <main style="margin:40px auto; width:80%; max-width:800px; background:#fff7ed; padding:30px; border-radius:15px;">
        <h2>Form Pembayaran</h2>
        <form method="POST" enctype="multipart/form-data" id="paymentForm">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" required><br><br>

            <label>Alamat:</label>
            <textarea name="alamat" required></textarea><br><br>

            <label>No. Telepon:</label>
            <input type="text" name="noTelp" required><br><br>

            <label>Daerah:</label>
            <input type="text" name="daerah" required><br><br>

            <label>Metode Pengiriman:</label><br>
            <input type="radio" name="pengiriman" value="Antar ke Alamat" checked> Antar ke Alamat
            <input type="radio" name="pengiriman" value="Ambil di Tempat"> Ambil di Tempat
            <br><br>

            <label>Metode Pembayaran:</label><br>
            <input type="radio" name="metodePembayaran" value="gopay" checked> GoPay
            <input type="radio" name="metodePembayaran" value="dana"> DANA
            <input type="radio" name="metodePembayaran" value="cod"> COD<br><br>

            <div id="dana-barcode">
                <img src="qris_saya.png" alt="Scan QRIS DANA">
            </div><br>

            <label>Upload Bukti Pembayaran (opsional):</label>
            <input type="file" name="bukti" accept="image/*"><br><br>

            <h3>Ringkasan Pesanan</h3>
            <div id="order-items"></div>
            <h3>Total: <span id="payment-total">Rp 0</span></h3>
            <input type="hidden" name="total" id="totalInput">
            <input type="hidden" name="cart" id="cartInput">

            <button type="submit">Konfirmasi Pembayaran</button>
        </form>
    </main>

<script>
// === Load ringkasan dari localStorage ===
function loadOrderSummary() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const orderItemsContainer = document.getElementById('order-items');
    let total = 0;

    if (cart.length === 0) {
        orderItemsContainer.innerHTML = '<p>Keranjang kosong</p>';
        document.getElementById('payment-total').textContent = 'Rp 0';
        return;
    }

    orderItemsContainer.innerHTML = '';
    cart.forEach(item => {
        const itemTotal = (item.price || 0) * (item.quantity || 0);
        total += itemTotal;

        const itemElement = document.createElement('div');
        itemElement.className = 'order-item';
        itemElement.innerHTML = `
            <span>${item.name} (x${item.quantity})</span>
            <span>Rp ${itemTotal.toLocaleString('id-ID')}</span>
        `;
        orderItemsContainer.appendChild(itemElement);
    });

    document.getElementById('payment-total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    document.getElementById('totalInput').value = total;
    document.getElementById('cartInput').value = JSON.stringify(cart);
}
loadOrderSummary();

// === Tampilkan QRIS kalau pilih DANA ===
document.querySelectorAll('input[name="metodePembayaran"]').forEach(radio => {
    radio.addEventListener('change', function () {
        const dana = document.getElementById('dana-barcode');
        dana.style.display = (this.value === 'dana') ? 'block' : 'none';
    });
    if (radio.checked && radio.value === 'dana') {
        document.getElementById('dana-barcode').style.display = 'block';
    }
});
</script>
</body>
</html>
