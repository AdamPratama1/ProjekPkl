<?php
include "koneksi.php";

if (!isset($_GET['id_pesanan'])) {
    echo "ID Pesanan tidak ditemukan.";
    exit;
}

$idPesanan = (int)$_GET['id_pesanan'];
$query = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id_pesanan='$idPesanan'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data pesanan tidak ditemukan.";
    exit;
}

if (isset($_POST['submit'])) {
    $idUser = mysqli_real_escape_string($koneksi, $_POST['idUser']);
    $namaLengkap = mysqli_real_escape_string($koneksi, $_POST['namaLengkap']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $noTelp = mysqli_real_escape_string($koneksi, $_POST['noTelp']);
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode_bayar']);
    $pengiriman = mysqli_real_escape_string($koneksi, $_POST['pengiriman']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tglPesanan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Upload bukti baru jika ada
    $buktiFinal = $data['bukti_bayar']; // default pakai yang lama
    if (!empty($_FILES['bukti_bayar']['name'])) {
        $tmp_file = $_FILES['bukti_bayar']['tmp_name'];
        $upload_dir = 'bukti/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $buktiBaru = time() . '_' . basename($_FILES['bukti_bayar']['name']);
        $target_file = $upload_dir . $buktiBaru;

        if (move_uploaded_file($tmp_file, $target_file)) {
            $buktiFinal = $buktiBaru;
        } else {
            echo "<div class='message error'>Upload bukti pembayaran gagal!</div>";
            exit;
        }
    }

    $queryUpdate = "UPDATE pesanan SET 
        id_users='$idUser',
        nama_lengkap='$namaLengkap',
        alamat='$alamat',
        no_telp='$noTelp',
        metode_bayar='$metode',
        bukti_bayar='$buktiFinal',
        pengiriman='$pengiriman',
        tgl_pesanan='$tgl',
        status='$status'
        WHERE id_pesanan='$idPesanan'";

    if (mysqli_query($koneksi, $queryUpdate)) {
        echo "<script>alert('Pesanan berhasil diperbarui!'); window.location='pesanan.php';</script>";
    } else {
        echo "<div class='message error'>Gagal memperbarui: " . htmlspecialchars(mysqli_error($koneksi)) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pesanan</title>
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; padding:30px; }
.container { background:#fff; padding:25px; max-width:600px; margin:auto; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#333; }
form { display:flex; flex-direction:column; }
label { margin:10px 0 5px; }
input, select { padding:10px; border:1px solid #ccc; border-radius:4px; }
img { margin-top:10px; width:150px; border-radius:6px; border:1px solid #ccc; }
button { margin-top:20px; padding:10px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer; }
button:hover { background:#218838; }
a { display:inline-block; margin-top:15px; text-decoration:none; color:#007bff; }
</style>
</head>
<body>

<div class="container">
<h2>Edit Pesanan</h2>
<form method="POST" enctype="multipart/form-data">
    <label for="idUser">ID User</label>
    <select name="idUser" id="idUser" required>
        <?php
        $query_user = mysqli_query($koneksi, "SELECT id_users, name FROM users ORDER BY name ASC");
        while ($user = mysqli_fetch_assoc($query_user)) {
            $selected = ($user['id_users'] == $data['id_users']) ? 'selected' : '';
            echo "<option value='{$user['id_users']}' $selected>{$user['id_users']} - {$user['name']}</option>";
        }
        ?>
    </select>

    <label for="namaLengkap">Nama Lengkap</label>
    <input type="text" name="namaLengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>

    <label for="alamat">Alamat</label>
    <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']) ?>" required>

    <label for="noTelp">No. Telepon</label>
    <input type="text" name="noTelp" value="<?= htmlspecialchars($data['no_telp']) ?>" required>

    <label for="metode_bayar">Metode Pembayaran</label>
    <select name="metode_bayar" required>
        <option value="DANA" <?= $data['metode_bayar']=='DANA'?'selected':'' ?>>DANA</option>
        <option value="COD" <?= $data['metode_bayar']=='COD'?'selected':'' ?>>COD</option>
        <option value="Transfer Bank" <?= $data['metode_bayar']=='Transfer Bank'?'selected':'' ?>>Transfer Bank</option>
    </select>

    <label>Bukti Pembayaran</label>
    <?php if(!empty($data['bukti_bayar']) && file_exists('bukti/'.$data['bukti_bayar'])): ?>
        <img src="bukti/<?= htmlspecialchars($data['bukti_bayar']) ?>" alt="Bukti Pembayaran">
    <?php else: ?>
        <p>Tidak ada bukti.</p>
    <?php endif; ?>
    <input type="file" name="bukti_bayar" accept="image/*">
    <small>Biarkan kosong jika tidak ingin mengganti bukti.</small>

    <label for="pengiriman">Pengiriman</label>
    <select name="pengiriman" required>
        <option value="Antar ke Alamat" <?= $data['pengiriman']=='Antar ke Alamat'?'selected':'' ?>>Antar ke Alamat</option>
        <option value="Ambil di Tempat" <?= $data['pengiriman']=='Ambil di Tempat'?'selected':'' ?>>Ambil di Tempat</option>
    </select>

    <label for="tglPesanan">Tanggal Pesanan</label>
    <input type="date" name="tglPesanan" value="<?= htmlspecialchars($data['tgl_pesanan']) ?>" required>

    <label for="status">Status</label>
    <select name="status" required>
        <?php
        $statuses = ['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
        foreach ($statuses as $status) {
            $selected = ($data['status'] == $status) ? 'selected' : '';
            echo "<option value='$status' $selected>$status</option>";
        }
        ?>
    </select>

    <button type="submit" name="submit">Simpan Perubahan</button>
</form>
<a href="pesanan.php">← Kembali ke Daftar Pesanan</a>
</div>

</body>
</html>
