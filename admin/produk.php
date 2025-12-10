<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="home.css">

    <style>
        body {
            background-color: #f4f6f8;
            font-family: "Poppins", sans-serif;
            color: #333;
        }

        /* ===== TABEL PRODUK ===== */
        table {
            width: 95%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 10px 15px;
            text-align: left;
            font-size: 17px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }

        th {
            background: #007BFF;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #f1f7ff;
        }

        /* ===== GAMBAR PRODUK ===== */
        td img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }

        /* ===== TOMBOL ===== */
        .btn-tambah {
            display: inline-block;
            padding: 10px 18px;
            margin: 15px;
            background-color: #28a745;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
        }

        .btn-tambah:hover {
            background-color: #218838;
        }

        /* Tombol aksi */
        .aksi {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .btn-edit,
        .btn-hapus {
            padding: 6px 14px;
            border-radius: 6px;
            color: #fff;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .btn-edit {
            background-color: #3498db;
        }

        .btn-edit:hover {
            background-color: #217dbb;
        }

        .btn-hapus {
            background-color: #e74c3c;
        }

        .btn-hapus:hover {
            background-color: #c0392b;
        }

        /* ===== HEADER & JUDUL ===== */
        h1, h2.page-title {
            text-align: center;
            color: #007BFF;
            margin-top: 20px;
        }

        .table-container {
            padding: 10px 30px;
        }

        @media (max-width: 768px) {
            table {
                width: 100%;
                font-size: 12px;
            }
            .aksi {
                flex-direction: column;
                gap: 5px;
            }
            td img {
                width: 60px;
                height: 60px;
            }
        }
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
                <li class="active"><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="verifikasi_pesanan.php"><i class="fas fa-check-circle"></i> Verifikasi</a></li>
                <li><a href="pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
                <li><a href="ulasan.php"><i class="fas fa-comments"></i> Ulasan</a></li>
                <li><a href="logout_admin.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <h2>Menu Makanan</h2>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <img src="../logo/logo.png" alt="">
                    <span>Admin</span>
                </div>
            </div>
        </div>

        <h2 class="page-title">Data Produk</h2>
        <div class="table-container">
            <a href="tambah_produk.php" class="btn-tambah">+ Tambah Produk</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $query = "SELECT * FROM menu ORDER BY id_menu ASC";
                        $result = mysqli_query($koneksi, $query);
                        if (!$result) {
                            die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
                        }
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama_menu']; ?></td>
                        <td>Rp<?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['deskripsi_menu']; ?></td>
                        <td><img src="../image/<?php echo $row['gambar_menu']; ?>" alt="Menu"></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>
                            <div class="aksi">
                                <a href="edit_produk.php?id_menu=<?php echo $row['id_menu']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="hapus_produk.php?id_menu=<?php echo $row['id_menu']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="fas fa-trash-alt"></i> Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
