<?php
session_start();
include "koneksi.php";

// ==============================
// FUNGSI PEMINDAHAN DATA KE PESANAN
// ==============================
function pindahkanKePesanan($koneksi, $idVerifikasi) {
    // Ambil data verifikasi
    $qVer = mysqli_query($koneksi, "SELECT * FROM verifikasi_pembayaran WHERE id_verifikasi='$idVerifikasi'");
    $dataVerif = mysqli_fetch_assoc($qVer);

    if (!$dataVerif) {
        echo "<script>alert('Data verifikasi tidak ditemukan.'); window.location='verifikasi_pesanan.php';</script>";
        exit;
    }

    $idUser = $dataVerif['id_users'];

    // Ambil item verifikasi
    $qItem = mysqli_query($koneksi, "SELECT * FROM verifikasi_item WHERE id_users='$idUser'");
    if (mysqli_num_rows($qItem) == 0) {
        echo "<script>alert('Tidak ada item yang diverifikasi untuk user ini.'); window.location='verifikasi_pesanan.php';</script>";
        exit;
    }

    // Siapkan data pesanan
    $tglPesanan = date('Y-m-d H:i:s');
    $status = 'Menunggu Konfirmasi'; // status di tabel pesanan
    $buktiBayar = mysqli_real_escape_string($koneksi, $dataVerif['bukti_bayar']); // ambil gambar bukti

    // Insert ke tabel pesanan
    $insertPesanan = "
        INSERT INTO pesanan 
        (id_users, nama_lengkap, no_telp, pengiriman, daerah, alamat, metode_bayar, bukti_bayar, status, tgl_pesanan)
        VALUES 
        ('{$dataVerif['id_users']}', '{$dataVerif['nama_lengkap']}', '{$dataVerif['no_telp']}', 
         '{$dataVerif['pengiriman']}', '{$dataVerif['daerah']}', '{$dataVerif['alamat']}',
         '{$dataVerif['metode_bayar']}', '$buktiBayar', '$status', '$tglPesanan')
    ";
    mysqli_query($koneksi, $insertPesanan) or die("Gagal simpan ke pesanan: " . mysqli_error($koneksi));
    $idPesananBaru = mysqli_insert_id($koneksi);

    // Masukkan item ke item_pesanan
    while ($item = mysqli_fetch_assoc($qItem)) {
        $idMenu = $item['id_menu'];
        $namaMenu = mysqli_real_escape_string($koneksi, $item['nama_menu']);
        $quantity = intval($item['quantity']);

        // Ambil harga dan stok dari tabel menu
        $qHarga = mysqli_query($koneksi, "SELECT harga, stok FROM menu WHERE id_menu='$idMenu'");
        $rowHarga = mysqli_fetch_assoc($qHarga);
        $hargaMenu = $rowHarga ? intval($rowHarga['harga']) : 0;
        $stokSekarang = $rowHarga ? intval($rowHarga['stok']) : 0;

        $subtotal = $hargaMenu * $quantity;

        // Insert item
        mysqli_query($koneksi, "
            INSERT INTO item_pesanan (id_users, id_pesanan, id_menu, nama_menu, quantity, subtotal)
            VALUES ('$idUser', '$idPesananBaru', '$idMenu', '$namaMenu', '$quantity', '$subtotal')
        ") or die("Gagal simpan item: " . mysqli_error($koneksi));

    }

    // Hapus data verifikasi_item dan verifikasi_pembayaran
    mysqli_query($koneksi, "DELETE FROM verifikasi_item WHERE id_users='$idUser'");
    mysqli_query($koneksi, "DELETE FROM verifikasi_pembayaran WHERE id_verifikasi='$idVerifikasi'");

    echo "<script>alert('✅ Pembayaran diterima'); window.location='verifikasi_pesanan.php';</script>";
    exit;
}

// ==============================
// PROSES STATUS / HAPUS
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_verifikasi'], $_POST['status'])) {
    $id = intval($_POST['id_verifikasi']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    if ($status === 'Diterima') {
        // Pindahkan ke pesanan
        pindahkanKePesanan($koneksi, $id);
    } elseif ($status === 'Ditolak') {
        // Jika ditolak, ubah status dan jangan bisa diubah lagi
        mysqli_query($koneksi, "UPDATE verifikasi_pembayaran SET status='Ditolak' WHERE id_verifikasi='$id'");
        echo "<script>alert('⚠️ Pembayaran ditolak!'); window.location='verifikasi_pesanan.php';</script>";
        exit;
    }

    // Jika status Pending atau lainnya, boleh tetap update
    mysqli_query($koneksi, "UPDATE verifikasi_pembayaran SET status='$status' WHERE id_verifikasi='$id'");
    header("Location: verifikasi_pesanan.php");
    exit;
}

// ==============================
// HAPUS DATA
// ==============================
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM verifikasi_pembayaran WHERE id_verifikasi='$id'");
    echo "<script>alert('Data berhasil dihapus.'); window.location='verifikasi_pesanan.php';</script>";
    exit;
}

// ==============================
// AMBIL DATA UNTUK TABEL
// ==============================
$result = mysqli_query($koneksi, "SELECT * FROM verifikasi_pembayaran ORDER BY id_verifikasi DESC");
if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verifikasi Pembayaran - Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="home.css">
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; margin:0; display:flex; }
.main-content {
  margin-left:240px;
  padding:40px;
  width:calc(100% - 240px);
  background:#f8f9fa;
  min-height:100vh;
  box-sizing:border-box;
}

.page-title { font-size:22px; color:#333; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.1); border-radius:8px; overflow:hidden; font-size:14px; }
th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #e0e0e0; }
th { background:#007BFF; color:#fff; font-weight:600; text-transform:uppercase; font-size:13px; }
tr:nth-child(even){background:#f9f9f9;}
tr:hover{background:#f1f1f1;}
.action-btn { display:inline-block; padding:6px 10px; border-radius:5px; color:#fff; font-size:13px; text-decoration:none; margin:2px; }
.btn-delete { background:#e74c3c; }
.btn-delete:hover { background:#c82333; }
img.bukti-img { width:80px; height:80px; object-fit:cover; border-radius:6px; border:1px solid #ccc; cursor:pointer; transition:transform 0.2s ease; }
img.bukti-img:hover { transform:scale(1.1); }

select { padding:4px 6px; border-radius:4px; font-weight:600; border:none; color:#fff; cursor:pointer; }

.select-menunggu { background:#3498db; }
.select-diterima { background:#27ae60; }
.select-ditolak { background:#e74c3c; }

/* ==== MODAL UNTUK LIHAT GAMBAR ==== */
.modal {
  display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%;
  background-color:rgba(0,0,0,0.8); justify-content:center; align-items:center;
}
.modal img {
  max-width:80%; max-height:80%; border-radius:8px; box-shadow:0 0 20px rgba(255,255,255,0.3);
}
.modal:target { display:flex; }
.close-btn {
  position:absolute; top:20px; right:40px; color:#fff; font-size:30px; text-decoration:none; font-weight:bold;
}
.close-btn:hover { color:#ff5555; }
</style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-header"><h2>Admin Panel</h2></div>
  <div class="sidebar-menu">
      <ul>
         <li><a href="home.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
          <li><a href="user.php"><i class="fas fa-users"></i> Pengguna</a></li>
          <li><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
          <li class="active"><a href="verifikasi_pesanan.php"><i class="fas fa-check-circle"></i> Verifikasi</a></li>
          <li><a href="pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
          <li><a href="ulasan.php"><i class="fas fa-comments"></i> Ulasan</a></li>
          <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
      </ul>
  </div>
</div>

<div class="main-content">
<h2 class="page-title"><i class="fas fa-check-circle"></i> Verifikasi Pembayaran</h2>

<table>
<thead>
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>Alamat</th>
  <th>No Telp</th>
  <th>Metode Bayar</th>
  <th>Daerah</th>
  <th>Bukti Bayar</th>
  <th>Tanggal</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($result)) { 
    $statusClass = 'select-menunggu';
    if($row['status']=='Diterima') $statusClass='select-diterima';
    if($row['status']=='Ditolak') $statusClass='select-ditolak';
?>
<tr>
  <td><?= $row['id_verifikasi'] ?></td>
  <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
  <td><?= htmlspecialchars($row['alamat']) ?></td>
  <td><?= htmlspecialchars($row['no_telp']) ?></td>
  <td><?= htmlspecialchars($row['metode_bayar']) ?></td>
  <td><?= htmlspecialchars($row['daerah']) ?></td>
  <td>
    <a href="#modal<?= $row['id_verifikasi'] ?>">
      <img src="../Beranda/bukti/<?= htmlspecialchars($row['bukti_bayar']) ?>" class="bukti-img">
    </a>
    <div id="modal<?= $row['id_verifikasi'] ?>" class="modal">
      <a href="#" class="close-btn">&times;</a>
      <img src="../Beranda/bukti/<?= htmlspecialchars($row['bukti_bayar']) ?>">
    </div>
  </td>

  <td><?= htmlspecialchars($row['tanggal']) ?></td>
  <td>
    <form method="post">
        <input type="hidden" name="id_verifikasi" value="<?= $row['id_verifikasi'] ?>">
        <select name="status" class="<?= $statusClass ?>" onchange="this.form.submit()">
            <option value="Menunggu Verifikasi" <?= $row['status']=='Menunggu Verifikasi'?'selected':'' ?>>Menunggu Verifikasi</option>
            <option value="Diterima" <?= $row['status']=='Diterima'?'selected':'' ?>>Diterima</option>
            <option value="Ditolak" <?= $row['status']=='Ditolak'?'selected':'' ?>>Ditolak</option>
        </select>
    </form>
  </td>
  <td>
    <a href="?aksi=hapus&id=<?= $row['id_verifikasi'] ?>" class="action-btn btn-delete" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
      <a href="detail_verifikasi_item.php?id=<?= $row['id_verifikasi'] ?>" 
     class="action-btn" 
     style="background:#17a2b8;">
     <i class="fas fa-info-circle"></i> Detail
  </a>
  </td>
</tr>
<?php } ?>
</tbody>
</table>
