<?php
session_start();
include "koneksi.php";

$idUser = $_SESSION['idUser'] ?? null;

// ===== Ambil keyword pencarian =====
$keyword = $_GET['search'] ?? '';
$keywordSql = mysqli_real_escape_string($koneksi, $keyword);

// ===== Query menu =====
if (!empty($keywordSql)) {
    $query = "SELECT * FROM menu WHERE nama_menu LIKE '%$keywordSql%'";
} else {
    $query = "SELECT * FROM menu";
}

$result = mysqli_query($koneksi, $query);
if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Resto Kami</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
    nav a button {
            float: right;
            box-sizing: border-box;
            padding: 5px 10px;
            background-color: rgb(30, 110, 231);
            color: rgb(255, 255, 255);
            border: none;
            cursor: pointer;
        }
      
        h1 {
            text-align: center;
            margin-top: 30px;
            color: #333;
        }

        .search-form {
            text-align: center;
            margin: 20px 0;
        }

        .search-form input[type="text"] {
            padding: 12px 12px;
            width: 550px;
            border-radius: 10px;
            border: 2px solid #ccc;
        }

        .search-form button {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            background-color: #27ae60;
            color: #fff;
            cursor: pointer;
        }

        .search-form button:hover { background-color: #219150; }

        /* ===== CARD MENU ===== */
        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            padding: 10px;
            max-width: 1300px;
            margin: auto;
        }

        .menu-item {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
            padding: 15px;
            animation: fadeUp 0.4s ease-out forwards;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.3s ease;
            text-align: center;
        }

        .menu-item:hover img {
            transform: scale(1.05);
        }

        .menu-item h2 {
            margin: 12px 0 8px;
            font-size: 18px;
            color: #333;
            min-height: 45px;
        }

        .harga {
            font-size: 20px;
            color: #e67e22;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .deskripsi {
            font-size: 16px;
            color: #555;
            margin: 8px 0 12px;
            min-height: 40px;
        }

        .stok {
            font-size: 15px;
            color: #ee5d09;
            margin: 3px 0 10px;
        }

        /* ===== TOMBOL ===== */
        .order-btn {
            background-color: #ffb400;
            color: #000;
            font-weight: bold;
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .order-btn:hover {
            background-color: #e0a000;
            transform: scale(1.05);
        }

        .pesan-sekarang {
            background-color: #e67e22;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            width: 90%;
            padding: 12px 0;
            margin-top: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .pesan-sekarang:hover {
            background-color: #cf711f;
            transform: scale(1.03);
        }

        .habis {
            background-color: #ccc !important;
            cursor: not-allowed !important;
            color: #666 !important;
        }

        /* ===== FOOTER ===== */
        footer {
            background-color: #374541;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 3rem;
            font-size: 0.9rem;
        }
        nav a:hover::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: #ffffff;
  }

 /* Animasi garis bawah saat hover dan aktif */
nav a {
    position: relative;
    padding-bottom: 5px;
  }
  
  nav a::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: #000000;
    transform: scaleX(0);
    transition: transform 0.3s ease;
  }
  
  nav a:hover::after,
  nav a.active::after {
    transform: scaleX(1);
  }

    </style>
</head>
<body>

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
        <li class="nav-item"><a class="nav-link nav-underline active" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="tentang kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="keranjang.php">🛒</a></li>
      </ul>

      <!-- Profil kanan -->
      <a href="profil.php" class="btn btn-bright px-3">👤 Profil</a>

    </div>
  </div>
</nav>


<h1>Daftar Menu</h1>

<div class="search-form">
    <form action="menu.php" method="GET">
        <input type="text" name="search" placeholder="Cari menu..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">🔍 Cari</button>
    </form>
</div>

<div class="menu-container">
    <?php while($row = mysqli_fetch_assoc($result)) : ?>
        <div class="menu-item">
            <img src="../image/<?= htmlspecialchars($row['gambar_menu']) ?>" alt="<?= htmlspecialchars($row['nama_menu']) ?>">
            <h2><?= htmlspecialchars($row['nama_menu']) ?></h2>
            <p class="harga">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
            <p class="deskripsi"><?= htmlspecialchars($row['deskripsi_menu'] ?? 'Deskripsi tidak tersedia.') ?></p>
            <p class="stok">
                <?php if ($row['stok'] > 0): ?>
                    <b>Stok:</b> <?= (int)$row['stok'] ?>
                <?php else: ?>
                    <b style="color:red;">Habis</b>
                <?php endif; ?>
            </p>

            <?php if ($row['stok'] > 0): ?>
                <form action="tambah_keranjang.php" method="POST" style="margin:0;">
                    <input type="hidden" name="id_menu" value="<?= $row['id_menu'] ?>">
                    <button type="submit" class="order-btn">+ Tambah Keranjang</button>
                </form>

                <form action="tambah_keranjang.php" method="POST" style="width:100%;">
                    <input type="hidden" name="id_menu" value="<?= $row['id_menu'] ?>">
                    <input type="hidden" name="redirect" value="checkout">
                    <button type="submit" class="pesan-sekarang">⚡ Pesan Sekarang</button>
                </form>
            <?php else: ?>
                <button class="order-btn habis" disabled>Habis</button>
                <button class="pesan-sekarang habis" disabled>Habis</button>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<footer>
    <p>&copy; 2025 Resto Kami - Semua Hak Dilindungi</p>
</footer>

</body>
</html>
