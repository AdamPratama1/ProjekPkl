<?php
include "koneksi.php";

// Cek apakah request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $idUser = mysqli_real_escape_string($koneksi, $_POST['idUser']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    $redirect = $_POST['redirect'] ?? 'user.php';

    if (empty($idUser) || empty($role)) {
        header("Location: user.php?status=error&message=Data tidak lengkap");
        exit();
    }
    
    // Validasi role
    if (!in_array($role, ['Admin', 'User'])) {
        header("Location: user.php?status=error&message=Role tidak valid");
        exit();
    }
    
    // Update role di database
    $query = "UPDATE user SET role = '$role' WHERE idUser = '$idUser'";
    $result = mysqli_query($koneksi, $query);
    
    if ($result) {
  
        header("Location: user.php?status=success");
        exit();
    } else {
    
        header("Location: user.php?status=error&message=Gagal mengubah role: " . mysqli_error($koneksi));
        exit();
    }
} else {
  
    header("Location: user.php");
    exit();
}
?>