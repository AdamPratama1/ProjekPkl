<?php
include "koneksi.php";

if (!isset($_GET['idUser'])) {
    die("ID User tidak ditemukan.");
}

$idUser = $_GET['idUser'];
$query = "SELECT * FROM user WHERE idUser = '$idUser'";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Data user tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f4f4;
            padding: 30px;
        }

        .container {
            background: #fff;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 10px;
        }

        input, select {
            padding: 10px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
        }

        a {
            display: block;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Akun</h2>
    <form method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="<?= $user['name']; ?>" required>

        <label>Username</label>
        <input type="text" name="username" value="<?= $user['username']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $user['email']; ?>" required>

        <label>Role</label>
        <select name="role" required>
            <option value="User" <?= $user['role'] == 'User' ? 'selected' : '' ?>>User</option>
            <option value="Admin" <?= $user['role'] == 'Admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
    <a href="user.php">← Kembali</a>

    <?php
    if (isset($_POST['update'])) {
        $name = $_POST['name'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $role = $_POST['role'];

        $updateQuery = "UPDATE user SET name='$name', username='$username', email='$email', role='$role'
                        WHERE idUser='$idUser'";
        $updateResult = mysqli_query($koneksi, $updateQuery);

        if ($updateResult) {
            echo "<p style='color:green;'>Data berhasil diperbarui!</p>";
        } else {
            echo "<p style='color:red;'>Gagal memperbarui data: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</div>
</body>
</html>
