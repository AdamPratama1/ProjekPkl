<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if($data) {
        // SIMPAN SESSION
        $_SESSION['user'] = $data; 
        header("Location: beranda.php");
        exit;
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resto Kami</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            overflow-x: hidden;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 5rem;
            font-size: 0.9rem;
            box-shadow: 0 -4px 8px rgba(0,0,0,0.1);
        }

        nav a button {
            float: right;
            box-sizing: border-box;
            padding: 5px 10px;
            background-color: rgb(30, 110, 231);
            color: rgb(255, 255, 255);
            border: none;
            cursor: pointer;
        }

        /* Intro */
        .intro {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4rem 5%;
            gap: 3rem;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            opacity: 0;
            transform: translateY(30px);
            animation: slideInUp 1s ease-out forwards 0.2s;
        }

        .intro-text h2 {
            font-size: 32px;
            color: #e74c3c;
            margin-bottom: 15px;
            font-weight: 700;
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards 0.5s;
        }

        .intro-text p {
            font-size: 18px;
            color: #555;
            line-height: 1.7;
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards 0.7s;
        }

        .cta-button {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(45deg, #ff6b35, #f39c12);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
            opacity: 0;
            animation: bounceIn 0.6s ease-out forwards 0.9s;
        }

        .cta-button:hover {
            background: linear-gradient(45deg, #e55a2b, #e67e22);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
        }

        .intro-img img {
            max-width: 100%;
            height: auto;
            width: 500px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            opacity: 0;
            animation: zoomIn 1s ease-out forwards 0.4s;
        }

        /* Mengapa Pilih Kami */
        .mengapa-list {
            text-align: center;
            max-width: 800px;
            margin: 4rem auto;
            font-size: 18px;
            line-height: 1.8;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            opacity: 0;
            animation: fadeInUp 1s ease-out forwards 1s;
        }

        .mengapa-list li {
            margin-bottom: 10px;
            padding: 10px;
            background: #ecf0f1;
            border-radius: 10px;
            transition: background 0.3s ease;
        }

        .mengapa-list li:hover {
            background: #d5dbdb;
        }

        /* Kategori */
        .kategori {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 4rem 5%;
            opacity: 0;
            animation: fadeInUp 1s ease-out forwards 1.2s;
        }

        .kategori div {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .kategori div::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }

        .kategori div:hover::before {
            left: 100%;
        }

        .kategori div:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }

        .kategori img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .kategori h3 {
            color: #e74c3c;
            margin-bottom: 10px;
        }

        /* Promo */
        .promo {
            margin: 4rem 5%;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            padding: 3rem;
            border-radius: 20px;
            border: 3px solid #ff6b35;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: fadeInUp 1s ease-out forwards 1.4s;
        }

        .promo::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 10s linear infinite;
        }

        .promo img {
            max-width: 400px;
            border-radius: 15px;
            margin: 20px 0;
            position: relative;
            z-index: 1;
        }

        .promo-marquee {
            margin-top: 20px;
            background: #e74c3c;
            color: white;
            padding: 35px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .promo-marquee span {
            display: inline-block;
            white-space: nowrap;
            position: absolute;
            animation: marquee 10s linear infinite;
            font-weight: bold;
            font-size: 16px;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Testimoni */
        .testimoni {
            margin: 4rem 5%;
            opacity: 0;
            animation: fadeInUp 1s ease-out forwards 1.6s;
        }

        .testimoni blockquote {
            font-style: italic;
            margin: 2rem auto;
            max-width: 700px;
            background: white;
            padding: 2rem;
            border-left: 5px solid #e74c3c;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .testimoni blockquote::before {
            content: '"';
            font-size: 4rem;
            color: #bdc3c7;
            position: absolute;
            top: -10px;
            left: 10px;
        }

        .testimoni cite {
            display: block;
            margin-top: 15px;
            font-style: normal;
            color: #7f8c8d;
            font-weight: bold;
        }

        /* Animasi Keyframes */
        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes zoomIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes marquee {
            from { left: 100%; }
            to { left: -100%; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .intro {
                flex-direction: column;
                text-align: center;
                gap: 2rem;
            }
            .kategori {
                grid-template-columns: 1fr;
            }
            .promo {
                padding: 2rem;
            }
        }
        .btn-orange {
    background-color: #f58f1aff;
    color: white;
    border: none;
}
.btn-orange:hover {
    background-color: rgba(255, 138, 36, 1);
    color: white;
}
    </style>
</head>
<body>
   <nav class="navbar navbar-expand-lg nav-orange shadow-sm sticky-top">
  <div class="container-fluid px-4">

    <!-- Logo kiri -->
    <a class="navbar-brand me-4" href="beranda.php">
      <img src="../Beranda/logo/logoresto.png" alt="Logo" width="70">
    </a>

    <!-- Mobile button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <!-- Menu tengah -->
      <ul class="navbar-nav mx-auto gap-3">
        <li class="nav-item"><a class="nav-link nav-underline active" href="beranda.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="tentang kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="keranjang.php">🛒</a></li>
      </ul>

      <!-- Kanan: otomatis berubah -->
      <?php if(isset($_SESSION['user'])): ?>
          <a href="profil.php" class="btn btn-orange px-3">👤 Profil</a>
      <?php else: ?>
          <a href="login.php" class="btn btn-primary px-3">Login</a>
      <?php endif; ?>

    </div>
  </div>
</nav>
    <!-- Intro -->
    <section class="intro">
        <div class="intro-text">
            <h2>Selamat Datang Kembali di Resto Kami 🍗</h2>
            <p>
                Hidangan lezat kami sudah menunggu Anda! <br>
                Nikmati makanan segar dengan cita rasa terbaik, siap diantar ke rumah Anda.
            </p>
            <a href="menu.php" class="cta-button">Lihat Menu →</a>
        </div>
        <div class="intro-img">
            <img src="../image/201-887-goreng-removebg-preview.png" alt="Makanan Lezat Resto Kami">
        </div>
    </section>

    <!-- Mengapa Pilih Kami -->
    <section>
        <h2 style="text-align:center; color: #e74c3c; margin-bottom: 2rem;">Mengapa Pilih Kami?</h2>
        <ul class="mengapa-list">
            <li>✅ Bahan segar 100% dari petani lokal</li>
            <li>🚚 Pengiriman cepat & gratis untuk pesanan tertentu</li>
            <li>⭐ Rating 4.8/5 dari 500+ pelanggan</li>
            <li>💰 Harga terjangkau, rasa premium</li>
        </ul>
    </section>

    <!-- Kategori -->
    <section>
        <h2 style="text-align:center; color: #e74c3c; margin-bottom: 2rem;">Kategori Favorit</h2>
        <div class="kategori">
            <div>
                <img src="../image/294-887-goreng.jpg" alt="Ayam Goreng Crispy">
                <h3>Ayam Goreng</h3>
                <p>Ayam crispy dengan bumbu rahasia, renyah & gurih!</p>
                <a href="menu.php#ayam" class="cta-button">Pesan</a>
            </div>
            <div>
                <img src="../image/949-nasi.png" alt="Nasi Goreng Spesial">
                <h3>Nasi Goreng</h3>
                <p>Nasi goreng spesial dengan topping melimpah, pedas mantap!</p>
                <a href="menu.php#nasi" class="cta-button">Pesan</a>
            </div>
            <div>
                <img src="../image/319-es-dawet-susu.jpg" alt="Minuman Segar">
                <h3>Minuman Segar</h3>
                <p>Segarnya es dawet & minuman dingin pelepas dahaga.</p>
                <a href="menu.php#minuman" class="cta-button">Pesan</a>
            </div>
        </div>
    </section>

    <!-- Promo -->
    <section class="promo">
        <h2>🎉 Promo Spesial Minggu Ini 🎉</h2>
        <p>
            Diskon <b>20% untuk semua menu paket keluarga</b><br>
            Hemat hingga Rp50.000 per pesanan.<br>
            Berlaku sampai <b>30 September 2025</b>.
        </p>
        <img src="../Beranda/logodiskon/dis.png" alt="Promo Keluarga Bahagia">
        <div>
            <a href="menu.php" class="cta-button">Pesan Sekarang →</a>
        </div>
        <div class="promo-marquee">
            <span>🔥 Buruan! Promo terbatas, hanya minggu ini! 🔥</span>
        </div>
    </section>

    <!-- Testimoni -->
    <section class="testimoni">
        <h2 style="text-align:center; color: #e74c3c; margin-bottom: 2rem;">Apa Kata Pelanggan?</h2>
        <blockquote>
            "Makanannya enak banget, pengiriman cepat, harganya pas di kantong."
            <cite>- Rani, Mahasiswi</cite>
        </blockquote>
        <blockquote>
            "Nasi gorengnya juara! Bumbunya mantap, porsinya pas banget."
            <cite>- Budi, Pegawai Kantoran</cite>
        </blockquote>
    </section>

    <footer>
        <p>&copy; 2025 Resto Kami - Semua Hak Dilindungi</p>
    </footer>
</body>
</html>
