<?php
require '../vendor/autoload.php';
include '../Database/database.php';

use Dompdf\Dompdf;

$conn = new mysqli($host, $username, $password, $dbname);
$query = "SELECT p.*, a.nama AS nama_alat FROM peminjaman p
          LEFT JOIN alat_musiks a ON p.alat_musik_id = a.id";
$result = $conn->query($query);

$html = '<h3>Laporan Peminjaman</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Alat</th>
            <th>Peminjam</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th>Diupdate</th>
        </tr>
    </thead><tbody>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>' . $row['id'] . '</td>
        <td>' . htmlspecialchars($row['nama_alat']) . '</td>
        <td>' . htmlspecialchars($row['peminjam']) . '</td>
        <td>' . $row['tanggal_pinjam'] . '</td>
        <td>' . ($row['tanggal_kembali'] ?? '-') . '</td>
        <td>' . $row['status'] . '</td>
        <td>' . $row['created_at'] . '</td>
        <td>' . $row['updated_at'] . '</td>
    </tr>';
}
$html .= '</tbody></table>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("laporan_peminjaman_MusikaRental.pdf", ["Attachment" => true]);
?>