<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");

    if (!$result) {
        die("Query error: " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($result);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['idUser'] = $data['idUser'];
        $_SESSION['fullname'] = $data['fullname'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: home.php");
        } else {
            header("Location: dashboard.php");
        }
        
    } else {
        echo "Login gagal. <a href='login.php'>Coba lagi</a>";
    }
}
?>
