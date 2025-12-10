<?php
include "koneksi.php";

$idPesanan = $_POST['idPesanan'];
$targetDir = "bukti_pembayaran/"; // Pastikan folder ini sudah ada dan writable
$fileName = basename($_FILES["bukti-dana"]["name"]);
$targetFilePath = $targetDir . $fileName;
$fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

// Validasi tipe file (opsional tapi disarankan)
$allowTypes = array('jpg', 'jpeg', 'png', 'pdf');

if(in_array(strtolower($fileType), $allowTypes)) {
    if(move_uploaded_file($_FILES["bukti-dana"]["tmp_name"], $targetFilePath)) {
        // Update ke database
        $stmt = $koneksi->prepare("UPDATE pesanan SET buktiPembayaran = ? WHERE idPesanan = ?");
        $stmt->bind_param("si", $fileName, $idPesanan);
        if($stmt->execute()) {
            echo "Bukti pembayaran berhasil diunggah.";
        } else {
            echo "Gagal menyimpan ke database.";
        }
        $stmt->close();
    } else {
        echo "Gagal mengupload file.";
    }
} else {
    echo "Hanya file JPG, PNG, atau PDF yang diperbolehkan.";
}

$koneksi->close();
?>
