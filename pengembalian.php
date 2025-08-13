<?php
require '../session.php';
include '../Database/database.php';
$conn = new mysqli($host, $username, $password, $dbname);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // 1. Ambil data peminjaman berdasarkan ID
    $sqlPeminjaman = "SELECT * FROM peminjaman WHERE id = $id";
    $resultPeminjaman = $conn->query($sqlPeminjaman);

    if ($resultPeminjaman && $resultPeminjaman->num_rows > 0) {
        $peminjaman = $resultPeminjaman->fetch_assoc();

        // 2. Update status dan tanggal_kembali
        $tanggalKembali = date('Y-m-d H:i:s');
        $updatePeminjaman = "UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali = '$tanggalKembali' WHERE id = $id";
        $conn->query($updatePeminjaman);

        // 3. Tambah kembali jumlah_unit_tersedia alat musik
        $alatMusikId = $peminjaman['alat_musik_id'];
        $updateAlat = "UPDATE alat_musiks SET jumlah_unit_tersedia = jumlah_unit_tersedia + 1 WHERE id = $alatMusikId";
        $conn->query($updateAlat);

        // 4. Redirect ke halaman peminjaman
        header("Location: peminjaman.php");
        exit;
    } else {
        echo "Data peminjaman tidak ditemukan.";
    }
} else {
    echo "Permintaan tidak valid.";
}
?>
