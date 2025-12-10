<?php
session_start();
include 'koneksi.php';

// FIX SESSION — samakan dengan halaman lain
if (!isset($_SESSION['id_users'])) {
    header("Location: login.php");
    exit;
}

$idUser = $_SESSION['id_users'];

// Cek koneksi
$koneksi = isset($koneksi) ? $koneksi : (isset($conn) ? $conn : null);
if (!$koneksi) {
    die("Koneksi database tidak ditemukan!");
}

// Ambil data pesanan
$sqlPesanan = "
    SELECT 
        id_pesanan,
        nama_lengkap,
        no_telp,
        alamat,
        daerah,
        pengiriman,
        metode_bayar,
        bukti_bayar,
        status,
        tgl_pesanan
    FROM pesanan
    WHERE id_users = '$idUser'
    ORDER BY tgl_pesanan DESC
";
$qPesanan = mysqli_query($koneksi, $sqlPesanan);

// Ambil data verifikasi pembayaran
$sqlVerifikasi = "
    SELECT 
        id_verifikasi,
        nama_lengkap,
        no_telp,
        alamat,
        daerah,
        pengiriman,
        metode_bayar,
        bukti_bayar,
        status,
        tanggal
    FROM verifikasi_pembayaran
    WHERE id_users = '$idUser'
    ORDER BY tanggal DESC
";
$qVerifikasi = mysqli_query($koneksi, $sqlVerifikasi);
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pesanan</title>
<link rel="stylesheet" href="css/navbar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>

    body {
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .card {
        border-radius: 10px;
        border: 1px solid #eee;
        margin-bottom: 20px;
    }

    .badge {
        font-size: 13px;
        padding: 6px 10px;
    }

    .btn-sm {
        min-width: 150px;
        font-weight: 500;
    }
     .profil-btn a {
    display: inline-block;
    padding: 5px 10px;      /* panjang + besar */
    background: #1e73ff;    /* warna biru */
    color: white;
    border-radius: 7px;    /* membuat lonjong */
    font-weight: bold;
    text-decoration: none;
    transition: 0.25s;
}

/* Hover */
.profil-btn a:hover {
    background: #145ccb;   /* biru lebih gelap */
    transform: translateY(-2px);
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg nav-orange shadow-sm sticky-top">
  <div class="container-fluid px-4">


    <!-- Logo kiri -->
    <a class="navbar-brand me-4" href="#">
      <img src="../Beranda/logo/logoresto.png" alt="Logo" width="70">
    </a>

    <!-- Mobile button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <!-- Menu tengah -->
      <ul class="navbar-nav mx-auto gap-3">
        <li class="nav-item"><a class="nav-link nav-underline" href="beranda.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="tentang kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link nav-underline active" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="keranjang.php">🛒</a></li>
      </ul>

      <!-- Profil kanan -->
      <a href="profil.php" class="btn btn-bright px-3">👤 Profil</a>

    </div>
  </div>
</nav>




<!-- RIWAYAT PESANAN -->
<div class="container">
    <h2 class="text-center mb-4" style="color:#b30000;">Riwayat Pesanan Anda</h2>

    <!-- Verifikasi Pembayaran -->
    <?php if (mysqli_num_rows($qVerifikasi) > 0): ?>
        <?php while ($v = mysqli_fetch_assoc($qVerifikasi)): ?>
            <div class="card p-3 shadow-sm">
                <h5><strong>Verifikasi Pembayaran #<?= htmlspecialchars($v['id_verifikasi']) ?></strong></h5>

                <p><strong>Tanggal:</strong> <?= htmlspecialchars($v['tanggal']) ?></p>
                <p><strong>Metode Bayar:</strong> <?= htmlspecialchars($v['metode_bayar']) ?></p>

                <p><strong>Status:</strong> 
                    <span class="badge 
                        <?php 
                            switch($v['status']){
                                case 'Menunggu Verifikasi': echo 'bg-warning text-dark'; break;
                                case 'Diterima': echo 'bg-success'; break;
                                case 'Ditolak': echo 'bg-danger'; break;
                                default: echo 'bg-secondary';
                            }
                        ?>
                    ">
                        <?= htmlspecialchars($v['status']) ?>
                    </span>
                </p>

                <?php if (!empty($v['bukti_bayar'])): ?>
                    <p><strong>Bukti Bayar:</strong><br>
                        <img src="bukti/<?= htmlspecialchars($v['bukti_bayar']) ?>" width="150" class="rounded mt-2">
                    </p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <!-- PESANAN -->
<?php if (mysqli_num_rows($qPesanan) > 0): ?>
    <?php while ($p = mysqli_fetch_assoc($qPesanan)): ?>
        <div class="card p-3 shadow-sm">

            <h5><strong>Pesanan #<?= htmlspecialchars($p['id_pesanan']) ?></strong></h5>

            <p><strong>Tanggal:</strong> <?= htmlspecialchars($p['tgl_pesanan']) ?></p>
            <p><strong>Metode Bayar:</strong> <?= htmlspecialchars($p['metode_bayar']) ?></p>

            <p><strong>Status:</strong> 
                <span class="badge 
                    <?php 
                        switch($p['status']){
                            case 'Menunggu Konfirmasi': echo 'bg-warning text-dark'; break;
                            case 'Diproses': echo 'bg-primary'; break;
                            case 'Dikirim': echo 'bg-info'; break;
                            case 'Selesai': echo 'bg-success'; break;
                            case 'Dibatalkan': echo 'bg-danger'; break;
                            default: echo 'bg-secondary';
                        }
                    ?>
                ">
                    <?= htmlspecialchars($p['status']) ?>
                </span>
            </p>

            <?php if (!empty($p['bukti_bayar'])): ?>
                <p><strong>Bukti Bayar:</strong><br>
                    <img src="bukti/<?= htmlspecialchars($p['bukti_bayar']) ?>" width="50" class="rounded mt-2 mb-3">
                </p>
            <?php endif; ?>

            <!-- TOMBOL Aksi DIBAWAH -->
<div class="d-flex flex-column gap-2 mt-2 align-items-start">

    <!-- Tombol Lihat Detail -->
    <a href="pesanan_detail.php?idPesanan=<?= $p['id_pesanan'] ?>" 
       class="btn btn-danger btn-sm" style="min-width:150px;">
        Lihat Detail Pesanan
    </a>

    <!-- Tombol Batalkan (jika status menunggu konfirmasi) -->
    <?php if ($p['status'] == 'Menunggu Konfirmasi'): ?>
        <a href="batalkan_pesanan.php?id=<?= $p['id_pesanan'] ?>" 
           class="btn btn-warning btn-sm" style="min-width:150px;"
           onclick="return confirm('Yakin ingin membatalkan pesanan ini?');">
            ❌ Batalkan Pesanan
        </a>
    <?php endif; ?>

    <!-- Tombol Pesanan Telah Diterima -->
    <?php if ($p['status'] == 'Dikirim'): ?>
        <a href="pesanan_selesai.php?id=<?= $p['id_pesanan'] ?>" 
           class="btn btn-success btn-sm" style="min-width:150px;"
           onclick="return confirm('Apakah Anda sudah menerima pesanan ini?');">
            ✅ Pesanan Telah Saya Terima
        </a>
    <?php endif; ?>

</div>

        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="alert alert-info text-center">Belum ada pesanan.</div>
<?php endif; ?>

</body>
</html>
