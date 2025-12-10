<?php  
include "koneksi.php";

if (!isset($_GET['id_ulasan'])) {
    echo "<script>alert('ID ulasan tidak ditemukan'); window.location='ulasan.php';</script>";
    exit;
}

$id_ulasan = intval($_GET['id_ulasan']); 
$query = mysqli_query($koneksi, "SELECT * FROM ulasan WHERE id_ulasan='$id_ulasan'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data ulasan tidak ditemukan'); window.location='ulasan.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ulasan</title>
    <style>
        * { font-family: "Trebuchet MS"; }
        body { background-color: #f5f5f5; }
        h1 { text-transform: uppercase; color: #007bff; }
        .base {
            width: 400px;
            padding: 20px;
            margin: 30px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            margin-top: 10px;
            display: block;
            text-align: left;
            font-weight: bold;
        }
        input, textarea {
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
            border: 2px solid #ccc;
            border-radius: 4px;
            outline-color: #007bff;
        }
        button {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            font-size: 13px;
            border: none;
            border-radius: 4px;
            margin-top: 15px;
            cursor: pointer;
        }
        button:hover { background-color: #0056b3; }
        a.btn-back {
            display: inline-block;
            background-color: #6c757d;
            color: #fff;
            padding: 10px 15px;
            border-radius: 4px;
            text-decoration: none;
            margin-top: 10px;
        }
        a.btn-back:hover { background-color: #5a6268; }
    </style>
</head>
<body>
    <center><h1>Edit Ulasan <?= htmlspecialchars($data['nama']) ?></h1></center> 

    <form action="proses_editulasan.php" method="post">
        <section class="base">
            <input type="hidden" name="id_ulasan" value="<?= $data['id_ulasan'] ?>" />

            <div>
                <label>Nama</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>

            <div>
                <label>No. Telepon</label>
                <input type="number" name="no_telp" value="<?= htmlspecialchars($data['no_telp']) ?>" required>
            </div>

            <div>
                <label>Komentar</label>
                <textarea name="komentar" rows="5" required><?= htmlspecialchars($data['komentar']) ?></textarea>
            </div>

            <div>
                <button type="submit">💾 Simpan Perubahan</button>
                <a href="ulasan.php" class="btn-back">⬅ Kembali</a>
            </div>
        </section>
    </form>
</body>
</html>
