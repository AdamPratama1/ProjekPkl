<?php
include "koneksi.php";

// Cek beberapa kemungkinan nama parameter GET supaya lebih toleran
$id_menu = null;
if (isset($_GET['idMenu'])) {
    $id_menu = intval($_GET['idMenu']);
} elseif (isset($_GET['id_menu'])) {
    $id_menu = intval($_GET['id_menu']);
} elseif (isset($_GET['idProduk'])) {
    $id_menu = intval($_GET['idProduk']);
} elseif (isset($_GET['id'])) {
    $id_menu = intval($_GET['id']);
}

if ($id_menu === null || $id_menu <= 0) {
    echo "<script>alert('ID menu tidak ditemukan di URL!'); window.location='produk.php';</script>";
    exit;
}

// NOTE: gunakan nama kolom primary key yang benar di tabel menu.
// Saya asumsikan kolom primary key bernama `id_menu`.
// Jika di database kolomnya `idMenu` atau `idMenu` lainnya, ubah query berikut.
$query = "SELECT * FROM menu WHERE id_menu = $id_menu LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Error : ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data menu tidak ditemukan!'); window.location='produk.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <style type="text/css">
        * { font-family: "Trebuchet MS"; }
        h1 { text-transform: uppercase; color: salmon; }
        .base { width: 455px; padding: 30px; margin-left:auto; margin-right:auto; background:#ededed; }
        label{ margin-top:20px; float:left; text-align:left; width:100%; }
        input, textarea { padding:8px; width:100%; box-sizing:border-box; border:2px solid #ccc; outline-color:salmon; }
        button{ background:blue; color:#fff; padding:10px; font-size:12px; border:0; margin-top:20px; }
        a{ color:#fff; text-decoration:none; }
        img.current { width:120px; float:left; margin-bottom:5px; margin-right:10px; }
    </style>
</head>
<body>
    <center><h1>Edit Menu <?php echo htmlspecialchars($data['nama_menu'] ?? $data['namaMenu'] ?? ''); ?></h1></center>
    <form method="post" action="proses_edit.php" enctype="multipart/form-data">
        <section class="base">
            <!-- Gunakan name yang sesuai dengan proses edit -->
            <input type="hidden" name="id_menu" value="<?php echo $id_menu; ?>" />

            <div>
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" value="<?php echo htmlspecialchars($data['nama_menu'] ?? $data['namaMenu'] ?? ''); ?>" required />
            </div>

            <div>
                <label>Harga Menu</label>
                <input type="number" name="harga" value="<?php echo htmlspecialchars($data['harga'] ?? $data['hargaMenu'] ?? '0'); ?>" required />
            </div>

            <div>
                <label>Deskripsi Menu</label>
                <textarea name="deskripsi_menu" rows="5" required><?php echo htmlspecialchars($data['deskripsi_menu'] ?? $data['deskripsiMenu'] ?? ''); ?></textarea>
            </div>

            <div>
                <label>Gambar Menu</label>
                <?php
                // pastikan nama kolom gambar sesuai (contoh: 'gambar' atau 'gambar_menu')
                $gambar_now = $data['gambar'] ?? $data['gambar_menu'] ?? '';
                if (!empty($gambar_now)) {
                    // path relatif dari file ini ke folder image (kamu pakai ../image/)
                    echo '<img class="current" src="../image/' . htmlspecialchars($gambar_now) . '" alt="gambar">';
                }
                ?>
                <input type="file" name="gambar" />
                <i style="float:left;font-size:11px;color:red">Abaikan jika tidak mengubah gambar menu</i>
            </div>

            <div style="clear:both">
                <label>Stok</label>
                <input type="number" name="stok" value="<?php echo htmlspecialchars($data['stok'] ?? '0'); ?>" required />
            </div>

            <div>
                <button type="submit">Simpan Menu</button>
                <button><a href="produk.php">Kembali ke Daftar Menu</a></button>
            </div>
        </section>
    </form>
</body>
</html>
