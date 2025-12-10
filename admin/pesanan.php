<?php 
include "koneksi.php";

// Ambil semua data pesanan (gabung dengan users)
$query = "
    SELECT 
        p.id_pesanan, 
        u.id_users, 
        p.nama_lengkap, 
        p.no_telp, 
        p.pengiriman, 
        p.daerah, 
        p.alamat, 
        p.status,
        p.metode_bayar,
        p.bukti_bayar
    FROM pesanan p
    LEFT JOIN users u ON p.id_users = u.id_users
    ORDER BY p.id_pesanan DESC
";
$result = mysqli_query($koneksi, $query);
if (!$result) {
    die('Query Error: ' . mysqli_errno($koneksi) . ' - ' . mysqli_error($koneksi));
}

// Warna status (opsional)
$statusColors = [
    "Menunggu Konfirmasi" => "#f39c12",
    "Diproses" => "#007bff",
    "Dikirim" => "#17a2b8",
    "Selesai" => "#28a745",
    "Dibatalkan" => "#dc3545"
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pesanan - Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="home.css">
<style>
body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin:0; padding:0; }
table { margin:20px auto; border-collapse: collapse; width:95%; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.1); border-radius:8px; overflow:hidden; font-size:14px;}
th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #e0e0e0; vertical-align:middle; max-width:220px; word-wrap:break-word;}
th { background:#007bff; color:#fff; font-weight:600; text-transform:uppercase; font-size:13px;}
tr:nth-child(even){background:#f9f9f9;}
tr:hover{background:#f1f1f1;}
td a { display:inline-block; padding:6px 10px; border-radius:4px; font-size:13px; text-decoration:none; margin:0 3px; transition:0.2s ease;}
td a.edit { background:#3498db; color:#fff;}
td a.delete { background:#e74c3c; color:#fff;}
td a.detail { background:#2ecc71; color:#fff;}
td a:hover {opacity:0.9; transform:scale(1.05);}
img.bukti-img { width:80px;height:80px; object-fit:cover; border-radius:6px; border:1px solid #ccc; cursor:pointer; transition:transform 0.2s ease;}
img.bukti-img:hover {transform:scale(1.1);}
.modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.7);}
.modal-content { margin:5% auto; display:block; width:80%; max-width:500px; border-radius:8px;}
.close { position:absolute; top:20px; right:35px; color:white; font-size:40px; font-weight:bold; cursor:pointer;}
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
            <li><a href="verifikasi_pesanan.php"><i class="fas fa-check-circle"></i> Verifikasi</a></li>
            <li class="active"><a href="pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
            <li><a href="ulasan.php"><i class="fas fa-comments"></i> Ulasan</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
        </ul>
    </div>
</div>

<div class="main-content">
    <h2 class="page-title" style="margin-left:20px;">Data Pesanan</h2>
    <button style="margin-left:20px;">
        <a href="tambahPesanan.php" style="background:#007bff;color:white;padding:8px 12px;border-radius:4px;text-decoration:none;">Tambah Pesanan</a>
    </button>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>ID User</th>
                <th>Nama Lengkap</th>
                <th>No Telp</th>
                <th>Pengiriman</th>
                <th>Daerah</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_pesanan']) ?></td>
                    <td><?= htmlspecialchars($row['id_users'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['no_telp'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['pengiriman'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['daerah'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                  <td>
    <?php if ($row['status'] == 'Selesai') : ?>

        <!-- Tampilkan teks saja (tanpa dropdown) -->
        <span style="
            padding:6px 70px;
            border-radius:6px;
            font-weight:bold;
            color:white;
            background:<?= $statusColors['Selesai'] ?>;
            display:inline-block;
        ">
            Selesai
        </span>

    <?php else : ?>

        <!-- Dropdown untuk status selain Selesai -->
        <form method="POST" action="update_status.php" style="margin:0;">
            <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
            <select name="status" onchange="this.form.submit()"
                style="padding:6px 10px; border-radius:6px; font-weight:bold; border:none; color:white;
                background:<?= $statusColors[$row['status']] ?>">
                
                <option value="Menunggu Konfirmasi" <?= $row['status']=='Menunggu Konfirmasi'?'selected':'' ?>>Menunggu Konfirmasi</option>
                <option value="Diproses" <?= $row['status']=='Diproses'?'selected':'' ?>>Diproses</option>
                <option value="Dikirim" <?= $row['status']=='Dikirim'?'selected':'' ?>>Dikirim</option>
                <option value="Selesai" <?= $row['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                <option value="Dibatalkan" <?= $row['status']=='Dibatalkan'?'selected':'' ?>>Dibatalkan</option>
            </select>
        </form>

    <?php endif; ?>
</td>

                    <td>

                        <?php if ($row['status'] == 'Selesai') : ?>

                            <a href="detail_pesanan.php?id_pesanan=<?= $row['id_pesanan'] ?>" class="detail">Detail</a>

                        <?php else : ?>

                            <a href="edit_pesanan.php?id_pesanan=<?= $row['id_pesanan'] ?>" class="edit">Edit</a>

                            <a href="hapus_pesanan.php?id_pesanan=<?= $row['id_pesanan'] ?>"
                            class="delete"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </a>

                            <a href="detail_pesanan.php?id_pesanan=<?= $row['id_pesanan'] ?>" class="detail">Detail</a>

                        <?php endif; ?>

                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="imgModal" class="modal">
  <span class="close" onclick="document.getElementById('imgModal').style.display='none'">&times;</span>
  <img class="modal-content" id="imgPreview">
</div>

<script>
function showModal(src){
    const modal=document.getElementById('imgModal');
    const img=document.getElementById('imgPreview');
    modal.style.display='block';
    img.src=src;
}
window.onclick=function(event){
    const modal=document.getElementById('imgModal');
    if(event.target===modal){ modal.style.display='none'; }
}
</script>

</body>
</html>
