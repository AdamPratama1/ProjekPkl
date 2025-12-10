<?php
session_start();
include "koneksi.php"; // koneksi ke database

// ===== Ambil idPesanan dari URL =====
$idPesanan = isset($_GET['id_pesanan']) ? intval($_GET['id_pesanan']) : 0;
if ($idPesanan <= 0) {
    echo "<p style='color:darkred; text-align:center; padding:20px;'>ID Pesanan tidak valid.</p>";
    exit;
}

// ===== Ambil data pesanan =====
$stmt = $koneksi->prepare("SELECT * FROM pesanan WHERE id_pesanan = ?");
$stmt->bind_param("i", $idPesanan);
$stmt->execute();
$result = $stmt->get_result();
$pesanan = $result->fetch_assoc();
$stmt->close();

if (!$pesanan) {
    echo "<p style='color:darkred; text-align:center; padding:20px;'>Pesanan dengan ID <strong>#{$idPesanan}</strong> tidak ditemukan.</p>";
    exit;
}

// ===== Ambil item pesanan + stok menu =====
$query_item = "
    SELECT 
        i.id_item,
        i.id_pesanan,
        i.id_menu,
        i.nama_menu,
        i.quantity,
        i.subtotal,
        m.gambar_menu,
        m.stok
    FROM item_pesanan i
    LEFT JOIN menu m ON i.id_menu = m.id_menu
    WHERE i.id_pesanan = ?
";
$stmt2 = $koneksi->prepare($query_item);
$stmt2->bind_param("i", $idPesanan);
$stmt2->execute();
$result_item = $stmt2->get_result();
$items = $result_item->fetch_all(MYSQLI_ASSOC);
$stmt2->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Detail Pesanan #<?= htmlspecialchars($idPesanan) ?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 1000px;
    margin: 20px auto;
    background: #fff;
    padding: 22px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}
h2 { text-align: center; margin-top: 0; color: #333; }
.info { 
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 10px; 
    margin-bottom: 16px; 
}
.info p { margin: 6px 0; color: #333; }
table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-top: 10px; 
}
th, td { 
    padding: 10px; 
    border: 1px solid #e6e6e6; 
    text-align: center; 
    font-size: 14px; 
}
th { 
    background: #007bff; 
    color: #fff; 
    text-transform: uppercase; 
    font-size: 13px; 
}
tr:nth-child(even) td { background: #fafafa; }
.total-row td { font-weight: bold; background: #f1f1f1; }
img { 
    width: 60px; 
    height: 60px; 
    object-fit: cover; 
    border-radius: 6px; 
}
.back { 
    display: inline-block; 
    margin-top: 16px; 
    padding: 8px 14px; 
    background: #007bff; 
    color: #fff; 
    text-decoration: none; 
    border-radius: 6px; 
}
.back:hover { background: #0056b3; }
@media (max-width:700px){
    .info { grid-template-columns: 1fr; }
    th, td { font-size: 13px; padding: 8px; }
}
</style>
</head>
<body>
<div class="container">
    <h2>Detail Pesanan #<?= htmlspecialchars($idPesanan) ?></h2>

    <div class="info">
        <p><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama_lengkap']) ?></p>
        <p><strong>No. Telp:</strong> <?= htmlspecialchars($pesanan['no_telp']) ?></p>
        <p><strong>Daerah:</strong> <?= htmlspecialchars($pesanan['daerah']) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($pesanan['alamat']) ?></p>
        <p><strong>Pengiriman:</strong> <?= htmlspecialchars($pesanan['pengiriman']) ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($pesanan['metode_bayar']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($pesanan['status']) ?></p>
        <p><strong>Tanggal:</strong> <?= htmlspecialchars($pesanan['tgl_pesanan']) ?></p>
    </div>

    <h3>Item Pesanan</h3>
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            if (empty($items)) {
                echo '<tr><td colspan="6">Tidak ada item untuk pesanan ini.</td></tr>';
            } else {
                foreach ($items as $row) {
                    $total += $row['subtotal'];
                    ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['gambar_menu'])): ?>
                                <img src="../image/<?= htmlspecialchars($row['gambar_menu']) ?>" alt="<?= htmlspecialchars($row['nama_menu']) ?>">
                            <?php else: ?>
                                <span>-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['nama_menu']) ?></td>
                        <td><?= intval($row['quantity']) ?></td>
                        <td><?= 'Rp ' . number_format($row['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php
                }
            }
            ?>
            <tr class="total-row">
                <td colspan="5" style="text-align:right;">Total</td>
                <td><?= 'Rp ' . number_format($total, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <a class="back" href="pesanan.php">← Kembali ke Daftar Pesanan</a>
</div>
</body>
</html>
