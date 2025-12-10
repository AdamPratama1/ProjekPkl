<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $role     = 'user'; // role default

    // Validasi input sederhana
    if (empty($username) || empty($password) || empty($name) || empty($email)) {
        echo '<script>alert("Semua field wajib diisi.");</script>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Format email tidak valid.");</script>';
    } else {
        // ✅ Cek username/email sudah digunakan di tabel users
        $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo '<script>alert("Username atau Email sudah dipakai, silakan pilih yang lain.");</script>';
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // ✅ Insert user baru ke tabel users
            $stmt = $koneksi->prepare("INSERT INTO users (username, email, password, name, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $email, $hashedPassword, $name, $role);

            if ($stmt->execute()) {
                echo '<script>alert("Registrasi berhasil! Silakan login."); location.href="login.php";</script>';
            } else {
                echo '<script>alert("Terjadi kesalahan saat registrasi.");</script>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <style>
  /* Desain tetap sama */
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-image: url('design/restogam.jpg');
    background-size: cover;
    background-position: center;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: fadeIn 1s ease-in-out;
  }
  @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
  .register-container {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px);
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    width: 380px;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }
  .register-container h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #fff;
  }
  .input-group { margin-bottom: 18px; }
  .input-group label { display:block; margin-bottom:6px; color:#fff; }
  .input-group input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.15);
    color: white;
  }
  .input-group input::placeholder { color: rgba(255,255,255,0.7); }
  .input-group input:focus {
    border-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
    outline: none;
  }
  button {
    width: 100%;
    padding: 12px;
    background-color: rgba(102, 126, 234, 0.8);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
  }
  button:hover { background-color: rgba(90,103,216,0.9); }
  .login-link {
    margin-top: 15px;
    text-align: center;
    font-size: 14px;
  }
  .login-link a {
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
  }
  .login-link a:hover { color: #c3bfff; }
  </style>
</head>
<body>
<div class="register-container">
  <h3>Register</h3>
  <form method="post" action="">
    <div class="input-group">
      <label for="name">Nama Lengkap</label>
      <input type="text" name="name" id="name" placeholder="Masukkan nama lengkap" required>
    </div>
    <div class="input-group">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" placeholder="Masukkan username" required>
    </div>
    <div class="input-group">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" placeholder="Masukkan email" required>
    </div>
    <div class="input-group">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" placeholder="Masukkan password" required>
    </div>
    <button type="submit">Register</button>
    <div class="login-link">
      Sudah punya akun? <a href="login.php">Login!</a>
    </div>
  </form>
</div>
</body>
</html>
