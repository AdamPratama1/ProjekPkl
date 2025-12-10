<?php
session_start();
include "koneksi.php";

// SESSION YANG BENAR
$idUser = $_SESSION['id_users'];

// Ambil semua data keranjang + stok menu
$query = "
    SELECT 
        k.id_keranjang, 
        k.id_menu, 
        k.nama_menu, 
        k.quantity, 
        k.total_harga, 
        m.gambar_menu, 
        m.deskripsi_menu,
        m.stok,
        m.harga
    FROM keranjang k
    LEFT JOIN menu m ON k.id_menu = m.id_menu
    WHERE k.id_users = '$idUser'
";
$result = mysqli_query($koneksi, $query);


if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}

$keranjang = [];
while ($row = mysqli_fetch_assoc($result)) {
    $keranjang[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
   <link rel="stylesheet" href="css/navbar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f9f9f9; }
        .keranjang-container {
            margin: 40px auto;
            max-width: 1100px;
            background: #fff;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .keranjang-container h1 { text-align: center; margin-bottom: 20px; }
        .keranjang-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .keranjang-item:last-child { border-bottom: none; }
        .item-info { display: flex; align-items: center; gap: 15px; flex: 1; }
        .item-info img {
            width: 130px; height: 90px;
            object-fit: cover; border-radius: 10px;
        }
        .item-details h3 { margin: 0; font-size: 18px; }
        .item-details p { margin: 5px 0; color: #444; }
        .item-details small { color: #777; font-size: 15px; display: block; margin-top: 10px; }
        .quantity-control { display: flex; align-items: center; gap: 5px; }
        .quantity-btn {
            width: 30px; height: 30px; border: 1px solid #ddd;
            background: #f0f0f0; cursor: pointer; border-radius: 5px;
        }
        .quantity-input {
            width: 45px; text-align: center; height: 30px;
            border: 1px solid #ddd; border-radius: 5px;
        }
        .remove-btn {
            padding: 5px 10px; background: red; color: white; border: none;
            cursor: pointer; border-radius: 5px;
        }
        .remove-btn:hover { background: darkred; }
        .total-section {
            display: flex; justify-content: space-between;
            margin-top: 20px; font-size: 18px; font-weight: bold;
            align-items: center;
        }
        .checkout-btn {
            padding: 12px 20px;
            background: #28a745; color: #fff; border: none;
            cursor: pointer; border-radius: 6px; font-size: 16px;
        }
        .checkout-btn:hover { background: #218838; }
        .stok-warning { color: red; font-size: 13px; margin-top: 5px; }

        nav a button {
            float: right;
            padding: 5px 10px;
            background-color: rgb(30, 110, 231);
            color: #fff;
            border: none; cursor: pointer;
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
        <li class="nav-item"><a class="nav-link nav-underline" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="tentang kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link nav-underline active" href="keranjang.php">🛒</a></li>
      </ul>

      <!-- Profil kanan -->
      <a href="profil.php" class="btn btn-bright px-3">👤 Profil</a>

    </div>
  </div>
</nav>


<div class="keranjang-container">
    <h1>KERANJANG</h1>

    <div id="cart-items">
        <?php
        if (empty($keranjang)) {
            echo "<p>Keranjang belanja Anda kosong!</p>";
        } else {
            $totalSemua = 0;
            foreach ($keranjang as $item) {
                $totalSemua += $item['total_harga'];

                // Cek stok
                $stokTersedia = $item['stok'];
                $stokWarning = "";
                $disableTambah = "";

                if ($item['quantity'] >= $stokTersedia) {
                    $stokWarning = "<div class='stok-warning'>⚠️ Stok terbatas! Tidak bisa menambah lagi.</div>";
                    $disableTambah = "disabled";
                }

                echo "
                <div class='keranjang-item'>
                    <div class='item-info'>
                        <img src='../image/{$item['gambar_menu']}' alt='{$item['nama_menu']}'>
                        <div class='item-details'>
                            <h3>{$item['nama_menu']}</h3>
                            <p>Rp " . number_format($item['harga'], 0, ',', '.') . "</p>
                            <small>{$item['deskripsi_menu']}</small>
                            <small>Stok tersedia: <strong>{$stokTersedia}</strong></small>
                            {$stokWarning}
                        </div>
                    </div>

                    <div class='quantity-control'>
                        <form action='update_keranjang.php' method='POST' style='display:flex;align-items:center;gap:5px;'>
                            <input type='hidden' name='id_keranjang' value='{$item['id_keranjang']}'>
                            <button type='submit' name='action' value='kurang' class='quantity-btn'>-</button>
                            <input type='number' class='quantity-input' name='quantity' value='{$item['quantity']}' min='1' readonly>
                            <button type='submit' name='action' value='tambah' class='quantity-btn' $disableTambah>+</button>
                        </form>
                    </div>

                    <div>Rp " . number_format($item['total_harga'], 0, ',', '.') . "</div>

                    <form action='hapus_keranjang.php' method='POST'>
                        <input type='hidden' name='id_keranjang' value='{$item['id_keranjang']}'>
                        <button type='submit' class='remove-btn'>Hapus</button>
                    </form>
                </div>
                ";
            }

            echo "
            <div class='total-section'>
                <span>Total</span>
                <span>Rp " . number_format($totalSemua, 0, ',', '.') . "</span>
            </div>

            <!-- Tombol Lanjut Belanja + Checkout -->
            <div style='display:flex; justify-content:space-between; margin-top:20px;'>
                <a href='menu.php' style=\"
                    padding: 12px 20px;
                    background: #007bff;
                    color: white;
                    text-decoration: none;
                    border-radius: 6px;
                    font-size: 16px;
                    display: inline-block;
                \">← Lanjut Belanja</a>

                <form action='pesan.php' method='POST'>
                    <button type='submit' class='checkout-btn'>Lanjut ke Pesan</button>
                </form>
            </div>
            ";
        }
        ?>
    </div>
</div>
</body>
</html>
