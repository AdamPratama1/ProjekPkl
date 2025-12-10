<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Cek user
    $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

        // Cocokkan password
        if (password_verify($password, $data['password'])) {

            // ===========================
            // SESSION DISAMAKAN DENGAN KERANJANG
            // ===========================
            $_SESSION['id_users'] = $data['id_users'];  // ← WAJIB
            $_SESSION['user']     = $data;
            $_SESSION['role']     = $data['role'];
            $_SESSION['name']     = $data['name'];
            $_SESSION['username'] = $data['username'];

            // Redirect berdasarkan role
            if ($data['role'] === 'admin' || $data['role'] === 'Admin') {
                echo '<script>alert("Selamat Datang, '.$data['name'].'!"); location.href="admin/home.php";</script>';
            } else {
                echo '<script>alert("Selamat Datang, '.$data['name'].'!"); location.href="beranda.php";</script>';
            }

        } else {
            echo '<script>alert("Password salah.");</script>';
        }

    } else {
        echo '<script>alert("Username tidak ditemukan.");</script>';
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
  /* Desain TIDAK DIUBAH */
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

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

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  .login-container {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    width: 350px;
    animation: slideUp 0.8s ease-out;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  @keyframes slideUp {
    from {
      transform: translateY(60px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  .login-container h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #fff;
  }

  .input-group {
    margin-bottom: 20px;
  }

  .input-group label {
    display: block;
    margin-bottom: 6px;
    color: #fff;
  }

  .input-group input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.15);
    color: white;
    transition: border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  .input-group input::placeholder {
    color: rgba(255, 255, 255, 0.7);
  }

  .input-group input:focus {
    border-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
    outline: none;
    background-color: rgba(255, 255, 255, 0.2);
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
    transition: background 0.3s ease, transform 0.2s ease;
  }

  button:hover {
    background-color: rgba(90, 103, 216, 0.9);
    transform: translateY(-2px);
  }

  .register-link {
    margin-top: 15px;
    text-align: center;
    font-size: 14px;
  }

  .register-link a {
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s;
  }

  .register-link a:hover {
    color: #c3bfff;
  }
  </style>
</head>
<body>

<div class="login-container">
  <h3>Login</h3>
  <form method="post" action="">
    <div class="input-group">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" placeholder="Masukkan Username" required>
    </div>
    <div class="input-group">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" placeholder="Masukkan Password" required>
    </div>
    <button type="submit">Login</button>
    <div class="register-link">
      Belum punya akun? <a href="register.php">Register!</a>
    </div>
  </form>
</div>

</body>
</html>
