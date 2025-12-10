<?php  
include "koneksi.php"; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Ulasan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="home.css">
    <style>
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 98%;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 10px 20px;
            border-bottom: 1px solid #f0f0f0;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
            font-weight: 500;
        }
        tr:hover { background-color: #f5f5f5; }
        tr:nth-child(even) { background-color: #f9f9f9; }

        td a {
            display: inline-block;
            padding: 6px 12px;
            margin: 0 3px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85em;
            transition: all 0.3s ease;
        }
        td a:first-child { background-color: #3498db; color: white; }
        td a:last-child { background-color: #e74c3c; color: white; }
        td a:hover { opacity: 0.9; transform: translateY(-1px); }

        button a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        button {
            border: none;
            background: none;
            margin-left: 20px;
            cursor: pointer;
        }
        button a:hover { background-color: #27ae60; }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="home.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="user.php"><i class="fas fa-users"></i> Pengguna</a></li>
                <li><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="verifikasi_pesanan.php"><i class="fas fa-check-circle"></i> Verifikasi</a></li>
                <li><a href="pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
                <li class="active"><a href="ulasan.php"><i class="fas fa-comments"></i> Ulasan</a></li>
                <li><a href="logout_admin.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <h2>Data Ulasan</h2>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <img src="../logo/logo.png" alt="">
                    <span>Admin</span>
                </div>
            </div>
        </div>

        <button><a href="tambah_ulasan.php">+ Tambah Ulasan</a></button>
        <br><br>

        <table>
            <thead>
                <tr>
                    <th>ID Ulasan</th>
                    <th>ID User</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No Telp</th>
                    <th>Komentar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                $query = "SELECT * FROM ulasan ORDER BY id_ulasan ASC";
                $result = mysqli_query($koneksi, $query);

                if (!$result) {
                    die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
                }

                while ($row = mysqli_fetch_assoc($result)) { 
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_ulasan']); ?></td>
                    <td><?= htmlspecialchars($row['id_users']); ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['no_telp']); ?></td>
                    <td><?= htmlspecialchars($row['komentar']); ?></td>
                    <td>
                        <a href="edit_ulasan.php?id_ulasan=<?= $row['id_ulasan']; ?>">Edit</a>
                        <a href="hapus_ulasan.php?id_ulasan=<?= $row['id_ulasan']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
