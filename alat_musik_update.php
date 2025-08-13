<?php
require '../session.php';
include '../Database/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga_sewa_per_hari'];
    $jumlah = $_POST['jumlah_unit_tersedia'];

    try {
        $stmt = $conn->prepare("UPDATE alat_musiks 
                               SET nama = :nama, 
                                   jenis = :jenis, 
                                   harga_sewa_per_hari = :harga, 
                                   jumlah_unit_tersedia = :jumlah 
                               WHERE id = :id");
        $stmt->execute([
            ':nama' => $nama,
            ':jenis' => $jenis,
            ':harga' => $harga,
            ':jumlah' => $jumlah,
            ':id' => $id
        ]);

        header("Location: alat_musik.php?status=updated");
        exit;
    } catch (PDOException $e) {
        echo "Gagal memperbarui data: " . $e->getMessage();
    }
} else {
    header("Location: alat_musik.php");
    exit;
}
?>