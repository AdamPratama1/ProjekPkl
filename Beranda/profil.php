<?php
session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Resto Kami</title>
    <style>
        body {
            background-image: url('wpl.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .profile-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .profile-header { text-align: center; margin-bottom: 2rem; }
        .profile-info { margin-bottom: 1rem; }
        .profile-info label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        input[type="text"], input[type="email"] {
            padding: 8px;
            width: 60%;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .button-container {
            text-align: center;
            margin-top: 2rem;
        }
        .logout-btn, .beranda-btn, .save-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0.5rem;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            color: white;
        }
        .logout-btn { background-color: #dc3545; }
        .logout-btn:hover { background-color: #c82333; }
        .beranda-btn { background-color: #28a745; }
        .beranda-btn:hover { background-color: #218838; }
        .save-btn { background-color: #007bff; }
        .save-btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <h1>Profil Pengguna</h1>
        </div>

        <!-- Pesan notifikasi -->
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <p style="color: green; text-align:center;">✅ Profil berhasil diperbarui!</p>
            <?php elseif ($_GET['status'] == 'failed'): ?>
                <p style="color: red; text-align:center;">❌ Tidak ada perubahan atau terjadi kesalahan.</p>
            <?php endif; ?>
        <?php endif; ?>

        <form action="proses_ubah_profil.php" method="post">
            <div class="profile-info">
                <label>Username:</label>
                <span><?= htmlspecialchars($user['username']); ?></span>
            </div>

            <div class="profile-info">
                <label>Nama:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="profile-info">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="button-container">
                <button type="submit" class="save-btn">Simpan Perubahan</button>
                <a href="beranda.php" class="beranda-btn">Beranda</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </form>
    </div>
</body>
</html>
