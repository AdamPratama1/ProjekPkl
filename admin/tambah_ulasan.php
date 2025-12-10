<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
    <style type="text/css">
        * {
            font-family: "Trebuchet MS";
            box-sizing: border-box;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f9f9f9;
        }
        h1 {
            text-transform: uppercase;
            color: salmon;
            text-align: center;
        }
        .base {
            width: 400px;
            padding: 20px;
            background-color: #ededed;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            margin-top: 10px;
            display: block;
            text-align: left;
        }
        input, select, textarea {
            padding: 6px;
            width: 100%;
            margin-top: 5px;
            border: 2px solid #ccc;
            outline-color: salmon;
            border-radius: 5px;
        }
        button {
            background-color: blue;
            color: #fff;
            padding: 10px;
            font-size: 14px;
            border: 0;
            border-radius: 5px;
            margin-top: 20px;
            width: 100%;
            cursor: pointer;
        }
        a {
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="base">
        <h1>Tambah Ulasan</h1>
        <form action="proses_ulasan.php" method="POST">
            <label>idUser:</label>
            <input type="number" name="idUser" required>

            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>No Telp:</label>
            <input type="text" name="noTelp" required>

            <label>Komentar:</label>
            <textarea name="komentar" rows="4"></textarea>

            <button type="submit">Simpan Ulasan</button>
        </form>
    </div>
</body>
</html>
