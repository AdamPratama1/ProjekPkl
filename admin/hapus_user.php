<?php
// hapus_user.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "restoran1";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_GET['id_users'])) {
    $id_users = intval($_GET['id_users']); // Pastikan integer

    // === HAPUS DATA USER ===
    $sql = "DELETE FROM users WHERE id_users = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $id_users);

    if ($stmt->execute()) {
        // Berhasil dihapus
        header("Location: user.php?msg=deleted");
        exit;
    } else {
        echo "Gagal menghapus: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID pengguna tidak ditemukan.";
}

$conn->close();
?>
