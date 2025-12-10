<?php
session_start();
include "koneksi.php";

// Pastikan user login (SESSION BENAR)
if (!isset($_SESSION['id_users'])) {
    header("Location: login.php");
    exit;
}

$idUser = $_SESSION['id_users'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Resto Kami</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        footer {
            background-color: #374541;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 5rem;
            font-size: 0.9rem;
        }

        h1 {
            text-align: center;
            font-family: 'Georgia', serif;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .about-content {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 50px;
        }

        .about-text {
            flex: 1;
            min-width: 300px;
        }

        .about-image {
            flex: 1;
            min-width: 10px;
        }

        .about-image img {
            width: 70%;
            height: 70%;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 70px;
            background-color: #333;
        }

        .mission-vision {
            display: flex;
            gap: 30px;
            margin-top: 40px;
            flex-wrap: wrap;
            margin: 60px;
        }

        .mission, .vision {
            flex: 1;
            background: #f9f9f9;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        h2 {
            color: #e74c3c;
            margin: 10px;
            border-bottom: 2px solid #e74c3c;
            padding-bottom: 10px;
            margin-top: 30px;
        }

        h3 {
            color: #333;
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

        /* === ANIMASI === */
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        h1, .about-content, .mission-vision, h2, p, footer {
            opacity: 0;
            animation: fadeUp 0.5s ease-out forwards;
        }

        h1 { animation-delay: 0.1s; }
        .about-content { animation-delay: 0.2s; }
        .mission-vision { animation-delay: 0.3s; }
        h2 { animation-delay: 0.4s; }
        p { animation-delay: 0.5s; }
        footer { animation-delay: 0.6s; }

        .about-image img {
            opacity: 0;
            transform: scale(0.95);
            animation: fadeUp 0.6s ease-out forwards;
            animation-delay: 0.25s;
        }

        .about-image img:hover {
            transform: scale(1.02);
            transition: 0.3s ease;
        }

        .mission:hover, .vision:hover {
            transform: translateY(-5px);
            transition: 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg nav-orange shadow-sm sticky-top">
  <div class="container-fluid px-4">

    <a class="navbar-brand me-4" href="#">
      <img src="../Beranda/logo/logoresto.png" alt="Logo" width="70">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav mx-auto gap-3">
        <li class="nav-item"><a class="nav-link nav-underline " href="beranda.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link nav-underline active" href="tentang kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="keranjang.php">🛒</a></li>
      </ul>

      <a href="profil.php" class="btn btn-bright px-3">👤 Profil</a>

    </div>
  </div>
</nav>

<h1>Tentang Kami</h1>

<div class="about-content">
    <div class="about-text">
        <h2>Cerita Kami</h2>
        <p>Resto Ayam didirikan pada tahun 2025 dengan misi sederhana: menghadirkan pengalaman kuliner yang tak terlupakan.</p>
        <p>Kami menggunakan bahan-bahan lokal segar dan resep turun-temurun.</p>
        <p>Dengan tim chef berpengalaman, kami berkomitmen memberikan yang terbaik.</p>
    </div>

    <div class="about-image">
        <img src="../image/440-706-kecap-removebg-preview.png" alt="Interior Restoran">
    </div>
</div>

<div class="mission-vision">
    <div class="mission">
        <h3>Misi Kami</h3>
        <ul>
            <li>Menyajikan hidangan berkualitas tinggi</li>
            <li>Mempertahankan keautentikan rasa</li>
            <li>Pelayanan ramah dan profesional</li>
            <li>Mendukung produsen lokal</li>
            <li>Menciptakan pengalaman bersantap berkesan</li>
        </ul>
    </div>

    <div class="vision">
        <h3>Visi Kami</h3>
        <ul>
            <li>Menjadi restoran pilihan utama</li>
            <li>Memperluas jejak kuliner</li>
            <li>Melestarikan warisan kuliner</li>
            <li>Mendukung keberlanjutan lingkungan</li>
        </ul>
    </div>
</div>

<h2>Tim Kami</h2>
<p>Kami memiliki tim profesional yang penuh dedikasi.</p>

<h2>Komitmen Kami</h2>
<p>Kami menggunakan kemasan ramah lingkungan dan mendukung masyarakat sekitar.</p>

<footer>
    <p>© 2025 Warung Makan. Oka Adam.</p>
</footer>

</body>
</html>
