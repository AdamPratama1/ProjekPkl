<?php
session_start();
include "koneksi.php"; // koneksi ke database

// Pastikan user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user dari session
$id_users = $_SESSION['user']['id_users']; // ✅ sesuai kolom di database
$name = trim($_POST['name']);
$email = trim($_POST['email']);

// Validasi input
if (empty($name) || empty($email)) {
    echo "Nama dan email tidak boleh kosong.";
    exit;
}

// Update data user di database
$query = "UPDATE users SET name = ?, email = ? WHERE id_users = ?";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query error: " . mysqli_error($koneksi));
}

// Binding parameter ke query
mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id_users);
mysqli_stmt_execute($stmt);

// Cek apakah ada baris yang terpengaruh
if (mysqli_stmt_affected_rows($stmt) > 0) {
    // Update juga session agar data terbaru langsung tampil
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;

    header("Location: profil.php?status=success");
    exit;
} else {
    header("Location: profil.php?status=failed");
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
