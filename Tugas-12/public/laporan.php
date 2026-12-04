<?php

require dirname(__DIR__) . '/app/functions.php';
require dirname(__DIR__) . '/app/pdf.php';

$students = db()->query(
    'SELECT id, nama, email, telepon, tanggal_lahir, jenis_kelamin, alamat, tanggal_daftar
     FROM pendaftar ORDER BY id DESC'
)->fetchAll();

$pdf = new ReportPDF('L', 'mm', 'A4');
$pdf->heading = 'Laporan Data Mahasiswa';
$pdf->subtitle = 'Total: ' . count($students) . ' mahasiswa | Tanggal cetak: ' . date('d-m-Y H:i') . ' WIB';
$pdf->columns = ['No', 'Registrasi', 'Nama lengkap', 'Email', 'Telepon / WA', 'Tanggal lahir', 'Jenis kelamin', 'Alamat'];
$pdf->widths = [10, 35, 43, 51, 29, 26, 24, 59];
$pdf->SetTitle('Laporan Data Mahasiswa');
$pdf->SetAuthor('Nusa');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();
$pdf->SetFont('Times', '', 9);

foreach ($students as $index => $student) {
    $pdf->table_row([
        $index + 1,
        registration_number($student),
        $student['nama'],
        $student['email'],
        $student['telepon'],
        display_date($student['tanggal_lahir']),
        $student['jenis_kelamin'],
        preg_replace('/\s+/u', ' ', $student['alamat']),
    ], $pdf->widths);
}

if (!$students) {
    $pdf->Cell(277, 12, 'Belum ada data mahasiswa.', 1, 1);
}

$destination = ($_GET['download'] ?? '') === '1' ? 'D' : 'I';
$pdf->Output($destination, 'data-mahasiswa-' . date('Y-m-d') . '.pdf');
