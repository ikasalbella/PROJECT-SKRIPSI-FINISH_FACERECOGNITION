<?php
require '../vendor/autoload.php';
require '../include/database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Header kolom
$sheet->setCellValue('A1', 'ID Absensi');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'Tanggal');
$sheet->setCellValue('D1', 'Jam');
$sheet->setCellValue('E1', 'Jenis Absen');

// Ambil data dari DB
$query = mysqli_query($conn, "
    SELECT absensi.id_absensi, 
           karyawan.nama, 
           absensi.tanggal_absensi, 
           TIME(absensi.tanggal_absensi) AS jam,
           absensi.tipe_absensi
    FROM absensi
    JOIN karyawan ON absensi.id_karyawan = karyawan.id_karyawan
") or die(mysqli_error($conn));

// Isi data ke dalam spreadsheet
$i = 2;
while ($data = mysqli_fetch_assoc($query)) {
    $sheet->setCellValue('A' . $i, $data['id_absensi']);
    $sheet->setCellValue('B' . $i, $data['nama']);
    $sheet->setCellValue('C' . $i, date('Y-m-d', strtotime($data['tanggal_absensi'])));
    $sheet->setCellValue('D' . $i, $data['jam']);
    $sheet->setCellValue('E' . $i, $data['tipe_absensi']);
    $i++;
}

// Pastikan folder export_temp ada
$exportFolder = '../export_temp/';
if (!is_dir($exportFolder)) {
    mkdir($exportFolder, 0777, true); // buat folder jika belum ada
}

// Simpan file ke folder export_temp
$filename = 'data_absensi_' . date('Ymd_His') . '.xlsx';
$filepath = '../export_temp/' . $filename;

$writer = new Xlsx($spreadsheet);
$writer->save($filepath);

// Redirect ke dashboard/index.php dengan pesan sukses
header("Location: index.php?export=success&file=" . $filename);
exit;

