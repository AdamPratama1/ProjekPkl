<?php
include 'koneksi.php';
session_start();

// if(!isset($_SESSION['user'])) {
//     header('location:login.php?pessanloginDuluBro');
// }

$query = "SELECT COUNT(*) as total_produk FROM menu";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();
$total_produk = $data['total_produk'];

$query = "SELECT COUNT(*) as total_user FROM users";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();
$total_user = $data['total_user'];

$query = "SELECT COUNT(*) as total_pesanan FROM pesanan";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();
$total_pesanan = $data['total_pesanan'];

// Ambil 10 pesanan terbaru dengan item
$queryPesanan = "
SELECT p.id_pesanan, p.nama_lengkap, p.no_telp, p.metode_bayar, p.pengiriman, p.status, p.tgl_pesanan,
       GROUP_CONCAT(i.nama_menu SEPARATOR ', ') AS daftar_menu,
       GROUP_CONCAT(i.quantity SEPARATOR ', ') AS jumlah
FROM pesanan p
LEFT JOIN item_pesanan i ON p.id_pesanan = i.id_pesanan
GROUP BY p.id_pesanan
ORDER BY p.tgl_pesanan DESC
LIMIT 10
";
$resultPesanan = $koneksi->query($queryPesanan);

?>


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
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

table {
    margin: 20px auto;
    border-collapse: collapse;
    width: 95%;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
    font-size: 14px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
    vertical-align: middle;
    word-wrap: break-word;
    max-width: 200px;
}

th {
    background-color: #007bff;
    color: #ffffff;
    font-weight: 600;
    font-size: 14px;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

td a {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 4px;
    font-size: 13px;
    text-decoration: none;
    margin: 0 3px;
    transition: 0.2s ease;
}

td a:first-child {
    background-color: #3498db;
    color: white;
}

td a:last-child {
    background-color: #e74c3c;
    color: white;
}

td a:hover {
    opacity: 0.9;
    transform: scale(1.05);
}

button a {
    background-color: #2ecc71;
    color: white;
    padding: 10px 15px;
    border-radius: 4px;
    font-size: 14px;
    text-decoration: none;
    transition: 0.3s ease;
}

button {
    border: none;
    background: none;
    margin-left: 20px;
    margin-bottom: 10px;
    cursor: pointer;
}

button a:hover {
    background-color: #27ae60;
}

select {
    padding: 6px 10px;
    font-size: 13px;
    border-radius: 4px;
    border: 1px solid #ccc;
    background-color: #fff;
}

@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }

    th {
        text-align: right;
        background-color: #007bff;
        color: #fff;
    }

    td {
        text-align: left;
        padding-left: 50%;
        position: relative;
    }

    td::before {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: bold;
    }


    td:nth-of-type(1)::before { content: "No"; }
    td:nth-of-type(2)::before { content: "IdUser"; }
    td:nth-of-type(3)::before { content: "Nama"; }
    td:nth-of-type(4)::before { content: "Alamat"; }
    td:nth-of-type(5)::before { content: "NoTelp"; }
    td:nth-of-type(6)::before { content: "Metode Pembayaran"; }
    td:nth-of-type(7)::before { content: "Pengiriman"; }
    td:nth-of-type(8)::before { content: "Tanggal Pesanan"; }
    td:nth-of-type(9)::before { content: "Status"; }
    td:nth-of-type(10)::before { content: "Aksi"; }
}
select[class^="status-"] {
 border-bottom: 20px;
    color: #000;
    transition: all 0.3s ease;
}


.status-menunggu-pembayaran {
    background-color: blue; 
}

.status-diproses {
    background-color: yellow; 
}

.status-dikirim {
    background-color: orange;
}

.status-selesai {
    background-color: green; 
}

.status-dibatalkan {
    background-color: red;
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
                <li class="active"><a href="home.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="user.php"><i class="fas fa-users"></i> Pengguna</a></li>
                <li><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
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
                <h2>Dashboard</h2>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <a href="halo.html">
                    <img src="../logo/logo.png" alt="">
                    </a>
                    <span>Admin</span>
                </div>
            </div>
        </div>

        
        <div class="content-wrapper">
            <h1 class="page-title">Selamat Datang, Admin</h1>
            
            <div class="card-container">
                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Total Pengguna</span>
                        <div class="card-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div><h1><?php echo $total_user; ?></h1> <small>+3% bulan ini</small></div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <span  class="card-title">Total Pesanan</span>
                        <div class="card-icon orders">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                     <div><h1><?php echo $total_pesanan; ?></h1> <small>+3 pesanan saat ini</small></div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Total Produk</span>
                       <div class="card-icon products"> 
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                    <div><h1><?php echo $total_produk; ?></h1> <small>+3 produk baru</small></div>
                </div>
            </div>
            
            <!-- <h2 class="page-title">Pesanan Terbaru</h2>
            <div class="table-container"> -->
               
            </div>
           
</body>
</html>

