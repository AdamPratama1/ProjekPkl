<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 30px;
        }

        .container {
            background: #fff;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin: 10px 0 5px;
        }

        input, select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }

        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Pesanan</h2>
    <form action="proses_pesan.php" method="POST" enctype="multipart/form-data">
        <label for="idUser">Id User</label>
        <select name="idUser" id="idUser" required>
            <option value="">-- Pilih User --</option>
            <?php
            $query_user = "SELECT idUser, name FROM user ORDER BY name ASC";
            $result_user = mysqli_query($koneksi, $query_user);
            while ($user = mysqli_fetch_assoc($result_user)) {
                echo "<option value='" . htmlspecialchars($user['idUser']) . "'>" . 
                     htmlspecialchars($user['idUser']) . " - " . htmlspecialchars($user['name']) . "</option>";
            }
            ?>
        </select>

        <label for="namaLengkap">Nama Lengkap</label>
        <input type="text" name="namaLengkap" id="namaLengkap" required>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" id="alamat" required>

        <label for="noTelp">No. Telepon</label>
        <input type="text" name="noTelp" id="noTelp" required>

        <label for="metodePembayaran">Metode Pembayaran</label>
        <select name="metodePembayaran" id="metodePembayaran" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Dana">Dana</option>
            <option value="Gopay">Gopay</option>
        </select>

        
        <label for="daerah">Daerah</label>
        <select name="daerah" id="daerah" required>
            <option value="">-- Pilih Daerah --</option>
            <option value="Purbalingga">Purbalingga</option>
            <option value="Purwokerto">Purwokerto</option>
        </select>

        <label for="buktiPembayaran">Bukti Pembayaran</label>
        <input type="file" name="buktiPembayaran" id="buktiPembayaran" accept="image/*" required>

        <label for="pengiriman">Pengiriman</label>
        <select name="pengiriman" id="pengiriman" required>
            <option value="">-- Pilih Pengiriman --</option>
            <option value="Antar ke Alamat">Antar ke Alamat</option>
            <option value="Ambil di Tempat">Ambil di Tempat</option>
        </select>

        <label for="tglPesanan">Tanggal Pesanan</label>
        <input type="date" name="tglPesanan" id="tglPesanan" required>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
            <option value="Diproses">Diproses</option>
            <option value="Dikirim">Dikirim</option>
            <option value="Selesai">Selesai</option>
            <option value="Dibatalkan">Dibatalkan</option>
        </select>

        <button type="submit" name="submit">Simpan</button>
    </form>
    <a href="pesanan.php">← Kembali ke Daftar Pesanan</a>

    <?php
    if (isset($_POST['submit'])) {
        $idUser = mysqli_real_escape_string($koneksi, $_POST['idUser']);
        $namaLengkap = mysqli_real_escape_string($koneksi, $_POST['namaLengkap']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $noTelp = mysqli_real_escape_string($koneksi, $_POST['noTelp']);
        $metode = mysqli_real_escape_string($koneksi, $_POST['metodePembayaran']);
        $pengiriman = mysqli_real_escape_string($koneksi, $_POST['pengiriman']);
        $tgl = mysqli_real_escape_string($koneksi, $_POST['tglPesanan']);
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);

        $buktiPembayaran = $_FILES['buktiPembayaran']['name'];
        $tmp_file = $_FILES['buktiPembayaran']['tmp_name'];
        $upload_dir = '../bukti/';
        $target_file = $upload_dir . basename($buktiPembayaran);

        if (move_uploaded_file($tmp_file, $target_file)) {
            $query = "INSERT INTO pesanan (idUser, namaLengkap, alamat, noTelp, metodePembayaran, buktiPembayaran, pengiriman, tglPesanan, status)
                      VALUES ('$idUser', '$nama', '$alamat', '$noTelp', '$metode', '$buktiPembayaran', '$pengiriman', '$tgl', '$status')";
            
            if (mysqli_query($koneksi, $query)) {
                echo "<div class='message success'>Pesanan berhasil ditambahkan! <a href='pesanan.php'>Lihat Daftar Pesanan</a></div>";
            } else {
                echo "<div class='message error'>Gagal menambahkan pesanan: " . htmlspecialchars(mysqli_error($koneksi)) . "</div>";
            }
        } else {
            echo "<div class='message error'>Upload bukti pembayaran gagal!</div>";
        }
    }
    ?>
</div>
</body>
</html>
