<?php  include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
    <style  type="text/css">
       *{
            font-family: "Trebuchet MS";
        }
        h1{
            text-transform: uppercase;
            color: salmon;
        }
        .base{
            width: 400px;
            padding: 20px;
            margin-left: auto;
            margin-right: auto;
            background-color: #ededed;
        }
        label{
            margin-top: 10px;
            float: left;
            text-align: left;
            width: 100%;
        }
        input{
            padding: 6px;
            width: 100%;
            box-sizing: border-box;
            border: 2px solid #ccc;
            outline-color: salmon;
        }
        button{
            background-color: blue;
            color: #fff;
            padding: 10px;
            font-size: 12px;
            border: 0;
            margin-top: 20px;
        }
        a{
          color: #fff;
          text-decoration: none;
        }
    </style>
</head>
<body>
    <center><h1>Tambah Produk</h1></center>
    <form action="proses_tambah.php" method="post" enctype="multipart/form-data">
     <section class="base">
              <div>
                <label for="">Nama Menu</label>
                <input type="text" name="namaProduk"  required=""/>
              </div>
              <div>
                <label for="">Harga Menu</label>
                <input type="text" name="hargaProduk" required=""/>
              </div>
              <div>
                <label for="">Deskripsi Menu</label>
                <textarea name="deskripsiProduk" rows="5" cols="57" required></textarea><br><br>
              </div>
              <div>
                <label for="">Gambar Menu</label>
                <input type="file" name="gambar" required=""/>
              </div>
              <div>
                <label for="">Stok</label>
                <input type="text" name="stok" required=""/>
              </div>
              <div>
                      <button type="submit">Simpan Menu</button> <button><a href="produk.php">Kembali ke Daftar Menu</a></button>
              </div>
             
     </section>
     </form>
</body>
</html>