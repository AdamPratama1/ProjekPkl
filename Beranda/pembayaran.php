<?php
session_start();
include 'koneksi.php';

// Pastikan user login
// if (!isset($_SESSION['idUser'])) {
//     header("Location: login.php");
//     exit;
// }
$idUser = $_SESSION['idUser'];

// Ambil idPesanan dari GET
$idPesanan = isset($_GET['idPesanan']) ? intval($_GET['idPesanan']) : 0;
if ($idPesanan <= 0) {
    echo "<script>alert('ID Pesanan tidak valid.'); window.location='riwayat.php';</script>";
    exit;
}

// Ambil data pesanan dari DB (pastikan pesanan milik user)
$sql = "SELECT * FROM pesanan WHERE id_pesanan = ? LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $idPesanan);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$pesanan) {
    echo "<script>alert('Pesanan tidak ditemukan.'); window.location='riwayat.php';</script>";
    exit;
}

// Pastikan pemilik pesanan sama dengan user yang login (keamanan)
if ((int)$pesanan['id_users'] !== (int)$idUser) {
    echo "<script>alert('Anda tidak berhak mengakses halaman pembayaran ini.'); window.location='riwayat.php';</script>";
    exit;
}

// Jika form dikirim (proses pembayaran)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input
    $metode = trim($_POST['metode_pembayaran'] ?? '');
    $jumlahBayar = $_POST['jumlah_bayar'] ?? '';
    $jumlahBayar = str_replace(['.',','], ['',''], $jumlahBayar); // bersihkan format ribuan jika ada
    $jumlahBayar = floatval($jumlahBayar);

    // Validasi minimal
    if ($metode === '' || $jumlahBayar <= 0) {
        $error = "Metode pembayaran dan jumlah bayar harus diisi dengan benar.";
    } else {
        // Handle upload bukti (opsional)
        $buktiPath = null;
        if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['bukti']['error'] === UPLOAD_ERR_OK) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

                // sanitize filename
                $orig = basename($_FILES['bukti']['name']);
                $ext = pathinfo($orig, PATHINFO_EXTENSION);
                $safeName = 'bukti_' . $idPesanan . '_' . time() . '.' . $ext;
                $targetFile = $targetDir . $safeName;

                if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)) {
                    $buktiPath = $targetFile;
                } else {
                    $error = "Gagal mengunggah bukti pembayaran.";
                }
            } else {
                $error = "Terjadi kesalahan saat upload file (kode error: " . $_FILES['bukti']['error'] . ").";
            }
        }

        // Jika tidak ada error, simpan ke tabel pembayaran
        if (!isset($error)) {
            $statusPembayaran = "Menunggu Konfirmasi"; // status awal pembayaran

            $insert = "INSERT INTO pembayaran (id_pesanan, metode_pembayaran, bukti_bayar, jumlah_bayar, status)
                       VALUES (?, ?, ?, ?, ?)";
            $stmtIns = mysqli_prepare($koneksi, $insert);
            mysqli_stmt_bind_param($stmtIns, "issds", $idPesanan, $metode, $buktiPath, $jumlahBayar, $statusPembayaran);
            $ok = mysqli_stmt_execute($stmtIns);
            mysqli_stmt_close($stmtIns);

            if ($ok) {
                // update status di tabel pesanan supaya admin tahu ada pembayaran masuk
                $upd = "UPDATE pesanan SET status = 'Menunggu Konfirmasi' WHERE id_pesanan = ?";
                $stmtUpd = mysqli_prepare($koneksi, $upd);
                mysqli_stmt_bind_param($stmtUpd, "i", $idPesanan);
                mysqli_stmt_execute($stmtUpd);
                mysqli_stmt_close($stmtUpd);

                // Sukses -> redirect ke riwayat atau halaman sukses
                echo "<script>
                        alert('Pembayaran berhasil dikirim. Menunggu konfirmasi.');
                        window.location='riwayat.php';
                      </script>";
                exit;
            } else {
                $error = "Gagal menyimpan data pembayaran: " . mysqli_error($koneksi);
            }
        }
    }
}

// Untuk menampilkan harga dengan format
function rupiah($n) {
    return 'Rp ' . number_format($n, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pembayaran Pesanan #<?= htmlspecialchars($idPesanan) ?></title>
    <link rel="stylesheet" href="stylesberanda.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f7f7f7; margin:0; }
        /* NAVBAR - sama seperti menu.php */
        header {
            background:#333; color:#fff; padding:10px 40px;
            display:flex; justify-content:center; align-items:center;
        }
        .navbar-wrapper { width:100%; max-width:1200px; display:flex; align-items:center; justify-content:space-between; }
        header img { width:60px; }
        nav ul { list-style:none; display:flex; gap:24px; margin:0; padding:0; align-items:center; }
        nav a { color:#fff; text-decoration:none; font-weight:500; }
        nav a.aktive, nav a:hover { color:#ffc107; }
        .user-btn { background:#ffc107; border:none; padding:8px 10px; border-radius:50%; cursor:pointer; }

        /* container */
        .wrap { max-width:900px; margin:40px auto; padding:20px; }
        .card { background:#fff; border-radius:12px; padding:24px; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
        .flex { display:flex; gap:20px; align-items:flex-start; }
        .left { flex:1; }
        .right { width:320px; }

        .summary { background:#fafafa; padding:14px; border-radius:8px; margin-bottom:16px; }
        label { font-weight:600; display:block; margin-bottom:6px; color:#333; }
        input[type="text"], input[type="number"], select, textarea { width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:8px; margin-bottom:12px; }
        input[type="file"] { margin-bottom:12px; }
        button.primary { background:#e67e22; color:#fff; border:none; padding:12px 16px; border-radius:8px; cursor:pointer; width:100%; font-weight:700; }
        .note { font-size:13px; color:#666; margin-top:6px; }
        .error { background:#ffe6e6; color:#b30000; padding:10px; border-radius:6px; margin-bottom:12px; }
    </style>
</head>
<body>

<header>
    <div class="navbar-wrapper">
        <img src="logoresto.png" alt="Logo">
        <nav>
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="tentang kami.php">Tentang Kami</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="riwayat.php">Riwayat</a></li>
                <li><a href="keranjang.php">🛒</a></li>
            </ul>
        </nav>
        <a href="profil.php"><button class="user-btn">👤</button></a>
    </div>
</header>

<div class="wrap">
    <div class="card">
        <h2>Pembayaran Pesanan #<?= htmlspecialchars($idPesanan) ?></h2>

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="flex">
            <div class="left">
                <div class="summary">
                    <strong>Ringkasan Pesanan</strong>
                    <p style="margin:8px 0;"><b>Nama:</b> <?= htmlspecialchars($pesanan['nama_lengkap']) ?></p>
                    <p style="margin:8px 0;"><b>No. Telp:</b> <?= htmlspecialchars($pesanan['no_telp']) ?></p>
                    <p style="margin:8px 0;"><b>Pengiriman:</b> <?= htmlspecialchars($pesanan['pengiriman']) ?> — <?= htmlspecialchars($pesanan['daerah']) ?></p>
                    <p style="margin:8px 0;"><b>Alamat:</b> <?= htmlspecialchars($pesanan['alamat']) ?></p>
                    <p style="margin:8px 0;"><b>Total:</b> <?= rupiah($pesanan['total_harga']) ?></p>
                    <p class="note">Silakan unggah bukti pembayaran jika memilih transfer atau e-wallet (DANA).</p>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <label for="metode">Metode Pembayaran</label>
                    <select name="metode_pembayaran" id="metode" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="DANA">DANA</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="COD">COD (Bayar di tempat)</option>
                    </select>

                    <label for="jumlah">Jumlah yang dibayar</label>
                    <input type="number" name="jumlah_bayar" id="jumlah" value="<?= htmlspecialchars($pesanan['total_harga']) ?>" min="0" step="0.01" required>

                    <label for="bukti">Upload Bukti Pembayaran (opsional)</label>
                    <input type="file" name="bukti" id="bukti" accept="image/*,application/pdf">

                    <div style="margin-top:14px;">
                        <button type="submit" class="primary">Kirim Pembayaran & Tunggu Konfirmasi</button>
                    </div>
                </form>
            </div>

            <div class="right">
                <div style="background:#fff; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <h4>Catatan</h4>
                    <ul style="padding-left:18px; color:#555;">
                        <li>Pastikan jumlah bayar sesuai.</li>
                        <li>Jika memilih COD, tidak perlu mengunggah bukti.</li>
                        <li>Admin akan memeriksa bukti dan mengubah status pesanan.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
