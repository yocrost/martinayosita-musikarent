<?php
require '../session.php';
include '../Database/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga_sewa_per_hari'];
    $jumlah = $_POST['jumlah_unit_tersedia'];
    $foto = $_POST['nama_foto'];

    try {
        $stmt = $conn->prepare("INSERT INTO alat_musiks (nama, jenis, harga_sewa_per_hari, jumlah_unit_tersedia, foto)
                               VALUES (:nama, :jenis, :harga, :jumlah, :foto)");
        $stmt->execute([
            ':nama' => $nama,
            ':jenis' => $jenis,
            ':harga' => $harga,
            ':jumlah' => $jumlah,
            ':foto' => $foto
        ]);
        header("Location: alat_musik.php?status=success");
        exit;
    } catch (PDOException $e) {
        echo "Gagal menyimpan data: " . $e->getMessage();
    }
} else {
    header("Location: alat_musik_create.php");
    exit;
}
?>
