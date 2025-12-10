<?php
include 'koneksi.php';

if (!isset($_GET['idPesanan'])) {
    die("ID Pesanan tidak ditemukan.");
}

$idPesanan = intval($_GET['idPesanan']);

// ===== Ambil data utama pesanan + user =====
$sqlPesanan = "
    SELECT 
        p.id_pesanan,
        u.name AS nama_user,
        p.nama_lengkap,
        p.no_telp,
        p.pengiriman,
        p.daerah,
        p.alamat,
        p.metode_bayar,
        p.bukti_bayar,
        p.status,
        p.tgl_pesanan
    FROM pesanan p
    LEFT JOIN users u ON p.id_users = u.id_users
    WHERE p.id_pesanan = '$idPesanan'
";
$qPesanan = mysqli_query($koneksi, $sqlPesanan);
if (!$qPesanan) die("Query pesanan gagal: " . mysqli_error($koneksi));

$dataPesanan = mysqli_fetch_assoc($qPesanan);
if (!$dataPesanan) die("Pesanan tidak ditemukan!");

// ===== Ambil daftar item pesanan (tanpa kolom stok) =====
$sqlItem = "
    SELECT 
        i.id_menu,
        i.nama_menu,
        i.quantity,
        i.subtotal,
        m.gambar_menu
    FROM item_pesanan i
    LEFT JOIN menu m ON i.id_menu = m.id_menu
    WHERE i.id_pesanan = '$idPesanan'
";
$qItem = mysqli_query($koneksi, $sqlItem);
if (!$qItem) die("Query item pesanan gagal: " . mysqli_error($koneksi));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { 
        background:#f0f0f0; 
        font-family:'Segoe UI',Arial,sans-serif; 
        margin:0; 
        padding:0;
    }

    .container {
        max-width: 900px; 
        margin: 50px auto; 
    }

    .card {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .table img { 
        width:90px; 
        height:90px; 
        object-fit:cover; 
        border-radius:10px; 
    }

    .badge { font-size:14px; }
    .bukti-bayar { 
        border:1px solid #ddd; 
        border-radius:8px; 
        margin-top:8px; 
    }

    a.btn {
        text-decoration: none;
    }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2 class="text-center text-danger mb-4">Detail Pesanan #<?= htmlspecialchars($idPesanan) ?></h2>

        <div class="mb-4">
            <p><strong>Nama Pemesan:</strong> <?= htmlspecialchars($dataPesanan['nama_lengkap']) ?></p>
            <p><strong>No. Telp:</strong> <?= htmlspecialchars($dataPesanan['no_telp']) ?></p>
            <p><strong>Alamat:</strong> <?= htmlspecialchars($dataPesanan['alamat']) ?></p>
            <p><strong>Daerah:</strong> <?= htmlspecialchars($dataPesanan['daerah']) ?></p>
            <p><strong>Pengiriman:</strong> <?= htmlspecialchars($dataPesanan['pengiriman']) ?></p>
            <p><strong>Metode Bayar:</strong> <?= htmlspecialchars($dataPesanan['metode_bayar']) ?></p>
            <p><strong>Status:</strong> 
                <span class="badge 
                    <?php 
                        switch($dataPesanan['status']){
                            case 'Menunggu Konfirmasi': echo 'bg-warning text-dark'; break;
                            case 'Diproses': echo 'bg-primary'; break;
                            case 'Dikirim': echo 'bg-info'; break;
                            case 'Selesai': echo 'bg-success'; break;
                            case 'Dibatalkan': echo 'bg-danger'; break;
                            default: echo 'bg-secondary';
                        }
                    ?>">
                    <?= htmlspecialchars($dataPesanan['status']) ?>
                </span>
            </p>
            <p><strong>Tanggal Pesan:</strong> <?= htmlspecialchars($dataPesanan['tgl_pesanan']) ?></p>

            <?php if (!empty($dataPesanan['bukti_bayar'])): ?>
                <p><strong>Bukti Bayar:</strong><br>
                    <img src="bukti/<?= htmlspecialchars($dataPesanan['bukti_bayar']) ?>" width="220" class="bukti-bayar">
                </p>
            <?php endif; ?>
        </div>

        <h4 class="mb-3">Produk Dipesan:</h4>
        <table class="table table-bordered align-middle text-center">
            <thead class="table-danger">
                <tr>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                while ($item = mysqli_fetch_assoc($qItem)): 
                    $total += $item['subtotal'];
                ?>
                <tr>
                    <td><img src="../image/<?= htmlspecialchars($item['gambar_menu']) ?>" alt=""></td>
                    <td><?= htmlspecialchars($item['nama_menu']) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total Bayar</strong></td>
                    <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                </tr>
            </tbody>
        </table>

        <a href="riwayat.php" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>

</body>
</html>
