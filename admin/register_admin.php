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
    $role     = $_POST['role']; // role diambil dari form

    // Validasi input sederhana
    if (empty($username) || empty($password) || empty($name) || empty($email) || empty($role)) {
        echo '<script>alert("Semua field wajib diisi.");</script>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Format email tidak valid.");</script>';
    } else {
        // Cek username/email sudah dipakai atau belum
        $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo '<script>alert("Username atau Email sudah dipakai, silakan pilih yang lain.");</script>';
        } else {
            // Hash password sebelum disimpan
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user baru
            $stmt = $koneksi->prepare("INSERT INTO users (username, email, password, name, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $email, $hashedPassword, $name, $role);

            if ($stmt->execute()) {
                echo '<script>alert("Registrasi berhasil! Silakan login."); location.href="login_admin.php";</script>';
            } else {
                echo "Error: " . $stmt->error;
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
  body {
    font-family: Arial, sans-serif;
    background-image: url('design1/restogam.jpg');
    background-size: cover;
    background-position: center;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .register-container {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px);
    padding: 35px 25px;
    border-radius: 16px;
    width: 400px;
    color: #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.2);
  }

  .register-container h3 {
    text-align: center;
    margin-bottom: 20px;
  }

  .input-group {
    margin-bottom: 15px;
  }

  .input-group label {
    display: block;
    margin-bottom: 6px;
  }

  .input-group input,
  .input-group select {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: rgba(255,255,255,0.2);
    color: white;
  }

  .input-group input::placeholder {
    color: rgba(255,255,255,0.7);
  }

  button {
    width: 100%;
    padding: 12px;
    background-color: rgba(102, 126, 234, 0.8);
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    color: #fff;
  }

  button:hover {
    background-color: rgba(90, 103, 216, 0.9);
  }

  .login-link {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
  }

  .login-link a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
  }

  .login-link a:hover {
    color: #c3bfff;
  }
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
    <div class="input-group">
      <label for="role">Role</label>
      <select name="role" id="role" required>
        <option value="">-- Pilih Role --</option>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>
    <button type="submit">Register</button>
    <div class="login-link">
      Sudah punya akun? <a href="login_admin.php">Login!</a>
    </div>
  </form>
</div>

</body>
</html>
