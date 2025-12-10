<?php
session_start();
include "koneksi.php";

// ====== CEK LOGIN ======
if (!isset($_SESSION['id_users']) || empty($_SESSION['id_users'])) {
    header("Location: login.php?pesan=login_dulu");
    exit;
}

$idUser = $_SESSION['id_users'];

// ====== Validasi input ======
if (!isset($_POST['id_menu']) || $_POST['id_menu'] == "") {
    die("ID menu tidak dikirim.");
}

$idMenu = intval($_POST['id_menu']);
$redirect = $_POST['redirect'] ?? 'keranjang';

// ====== Ambil data menu ======
$stmt = $koneksi->prepare("SELECT nama_menu, harga, gambar_menu FROM menu WHERE id_menu=? LIMIT 1");
$stmt->bind_param("i", $idMenu);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Menu tidak ditemukan.");
}

$menu = $result->fetch_assoc();
$namaMenu = $menu['nama_menu'];
$harga = $menu['harga'];
$quantity = 1;
$total = $harga;

// ====== Cek apakah menu sudah ada di keranjang ======
$stmtCek = $koneksi->prepare("SELECT quantity FROM keranjang WHERE id_users=? AND id_menu=?");
$stmtCek->bind_param("ii", $idUser, $idMenu);
$stmtCek->execute();
$cek = $stmtCek->get_result();

if ($cek->num_rows > 0) {

    // ====== Update quantity ======
    $stmtUp = $koneksi->prepare("
        UPDATE keranjang 
        SET quantity = quantity + 1,
            total_harga = total_harga + ?
        WHERE id_users=? AND id_menu=?
    ");
    $stmtUp->bind_param("iii", $harga, $idUser, $idMenu);
    $stmtUp->execute();

} else {

    // ====== Insert item baru ======
    $stmtIn = $koneksi->prepare("
        INSERT INTO keranjang (id_users, id_menu, nama_menu, quantity, total_harga)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmtIn->bind_param("iisii", $idUser, $idMenu, $namaMenu, $quantity, $total);
    $stmtIn->execute();
}

// ====== Redirect ======
if ($redirect === "checkout") {
    header("Location: pesan.php");
} else {
    header("Location: keranjang.php");
}
exit;
?>
