<?php
include "koneksi.php";
session_start();

// ✅ Cek login (gunakan session yang benar)
if (!isset($_SESSION['id_users'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu untuk mengirim ulasan.');
        window.location='login.php';
    </script>";
    exit;
}

// Ambil session ID user
$idUser = $_SESSION['id_users'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Resto Kami</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .kontak-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff7ed;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .kontak-container h1 { text-align: center; margin-bottom: 25px; color: #b91c1c; }
        .contact-info { margin-bottom: 20px; padding: 15px; background: #fef2f2; border-left: 5px solid #b91c1c; border-radius: 8px; }
        .contact-info p { margin: 8px 0; }
        .contact-form .form-group { margin-bottom: 15px; }
        .contact-form label { display: block; font-weight: bold; margin-bottom: 5px; }
        .contact-form input, .contact-form textarea {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;
        }
        .contact-form textarea { height: 120px; resize: none; }
        .btn-submit {
            display: inline-block; background: #b91c1c; color: #fff;
            font-size: 16px; padding: 12px 25px; border: none;
            border-radius: 8px; cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: #dc2626; }
        .alert { padding: 12px; margin-bottom: 15px; border-radius: 6px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        footer {
            background-color: #374541; color: white; text-align: center;
            padding: 1rem 0; margin-top: 10rem; font-size: 0.9rem;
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
        <li class="nav-item"><a class="nav-link nav-underline" href="beranda.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="tentang kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link nav-underline active" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link nav-underline" href="keranjang.php">🛒</a></li>
      </ul>

      <a href="profil.php" class="btn btn-bright px-3">👤 Profil</a>
    </div>
  </div>
</nav>

<section class="kontak">
    <div class="kontak-container">
        <h1>Hubungi Kami</h1>
        
        <div class="contact-info">
            <p><strong>WhatsApp:</strong> <a href="https://wa.me/6283853140498">+62 838-5314-0498</a></p>
            <p><strong>Email:</strong> <a href="mailto:WebsiteMakanan123@gmail.com">WebsiteMakanan123@gmail.com</a></p>
            <p><strong>Alamat:</strong> Jl. Resto Enak No. 123, Kota Makanan</p>
        </div>
        
        <?php
        if (isset($_POST['submit'])) {
            $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
            $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
            $noTelp   = mysqli_real_escape_string($koneksi, $_POST['noTelp']);
            $komentar = mysqli_real_escape_string($koneksi, $_POST['komentar']);

            if (empty($nama) || empty($email) || empty($noTelp) || empty($komentar)) {
                echo '<div class="alert alert-error">⚠️ Semua field harus diisi!</div>';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<div class="alert alert-error">⚠️ Format email tidak valid!</div>';
            } else {
                $sql = "INSERT INTO ulasan (id_users, nama, email, no_telp, komentar) 
                        VALUES ('$idUser', '$nama', '$email', '$noTelp', '$komentar')";
                
                if (mysqli_query($koneksi, $sql)) {
                    echo '<div class="alert alert-success">✅ Terima kasih, komentar Anda berhasil dikirim!</div>';
                    $nama = $email = $noTelp = $komentar = "";
                } else {
                    echo '<div class="alert alert-error">❌ Gagal mengirim pesan: ' . mysqli_error($koneksi) . '</div>';
                }
            }
        }
        ?>
        
        <form method="POST" class="contact-form">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?php echo isset($nama) ? $nama : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="noTelp">Nomor Telepon</label>
                <input type="text" id="noTelp" name="noTelp" value="<?php echo isset($noTelp) ? $noTelp : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="komentar">Pesan Anda</label>
                <textarea id="komentar" name="komentar" required><?php echo isset($komentar) ? $komentar : ''; ?></textarea>
            </div>
            <button type="submit" name="submit" class="btn-submit">Kirim Pesan</button>
        </form>
    </div>
</section>

<footer>
    <p>© 2025 Warung Makan. Oka Adam.</p>
</footer>

</body>
</html>
