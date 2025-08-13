<?php
require '../vendor/autoload.php';
include '../Database/database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$conn = new mysqli($host, $username, $password, $dbname);
$query = "SELECT p.*, a.nama AS nama_alat FROM peminjaman p
          LEFT JOIN alat_musiks a ON p.alat_musik_id = a.id";
$result = $conn->query($query);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nama Alat');
$sheet->setCellValue('C1', 'Peminjam');
$sheet->setCellValue('D1', 'Tanggal Pinjam');
$sheet->setCellValue('E1', 'Tanggal Kembali');
$sheet->setCellValue('F1', 'Status');
$sheet->setCellValue('G1', 'Created At');
$sheet->setCellValue('H1', 'Updated At');

$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue("A{$rowNum}", $row['id']);
    $sheet->setCellValue("B{$rowNum}", $row['nama_alat']);
    $sheet->setCellValue("C{$rowNum}", $row['peminjam']);
    $sheet->setCellValue("D{$rowNum}", $row['tanggal_pinjam']);
    $sheet->setCellValue("E{$rowNum}", $row['tanggal_kembali']);
    $sheet->setCellValue("F{$rowNum}", $row['status']);
    $sheet->setCellValue("G{$rowNum}", $row['created_at']);
    $sheet->setCellValue("H{$rowNum}", $row['updated_at']);
    $rowNum++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="laporan_peminjaman_MusikaRental.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
