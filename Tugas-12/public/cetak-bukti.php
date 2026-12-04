<?php

require dirname(__DIR__) . '/app/functions.php';
require dirname(__DIR__) . '/app/pdf.php';

$student = find_student(id_from($_GET['id'] ?? null));
$number = registration_number($student);
$pdf = new ReportPDF('P', 'mm', 'A4');
$pdf->heading = 'BUKTI PENDAFTARAN MAHASISWA';
$pdf->SetTitle('Bukti Pendaftaran ' . $number);
$pdf->SetAuthor('Nusa');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();
$pdf->SetFont('Times', '', 11);
$pdf->Cell(0, 7, 'DATA YANG TELAH KAMI TERIMA', 0, 1, 'C');
$pdf->Ln(5);

$dataTop = $pdf->GetY();
$photoX = 158;
$photoWidth = 35;
$photoHeight = 47;
$pdf->Rect($photoX, $dataTop, $photoWidth, $photoHeight);

if ($student['ada_foto']) {
    $query = db()->prepare('SELECT foto, foto_mime FROM pendaftar WHERE id = ?');
    $query->execute([$student['id']]);
    $photo = $query->fetch();
    $size = getimagesizefromstring($photo['foto']);
    $scale = min(($photoWidth - 2) / $size[0], ($photoHeight - 2) / $size[1]);
    $width = $size[0] * $scale;
    $height = $size[1] * $scale;
    $pdf->Image(
        'data://application/octet-stream;base64,' . base64_encode($photo['foto']),
        $photoX + ($photoWidth - $width) / 2,
        $dataTop + ($photoHeight - $height) / 2,
        $width,
        $height,
        $photo['foto_mime'] === 'image/jpeg' ? 'JPG' : 'PNG'
    );
} else {
    $pdf->SetXY($photoX, $dataTop + 16);
    $pdf->SetFont('Times', '', 9);
    $pdf->MultiCell($photoWidth, 6, "Pas foto 3 x 4\nBelum diunggah", 0, 'C');
}

$pdf->SetXY(14, $dataTop);
$pdf->SetFont('Times', '', 11);
foreach ([
    'Nomor pendaftaran' => $number,
    'Nama lengkap' => $student['nama'],
    'Tanggal lahir' => display_date($student['tanggal_lahir']),
    'Jenis kelamin' => $student['jenis_kelamin'],
    'Alamat lengkap' => preg_replace('/\s+/u', ' ', $student['alamat']),
    'Telepon / WA' => $student['telepon'],
    'Alamat email' => $student['email'],
    'Tanggal pendaftaran' => $student['tanggal_daftar'] . ' WIB',
] as $label => $value) {
    $y = $pdf->GetY();
    $pdf->SetX(14);
    $pdf->Cell(41, 8, $label);
    $pdf->Cell(4, 8, ':');
    $pdf->SetXY(59, $y);
    $pdf->MultiCell(88, 8, pdf_text($value));
}

$pdf->SetY(max($pdf->GetY(), $dataTop + $photoHeight) + 12);
$pdf->SetX(14);
$pdf->SetFont('Times', '', 10);
$pdf->MultiCell(178, 5, 'Bukti ini menyatakan data pendaftaran telah tersimpan, bukan pernyataan kelulusan seleksi.');
$pdf->Ln(16);
$pdf->SetX(122);
$pdf->SetFont('Times', '', 11);
$pdf->MultiCell(72, 6, 'Dicetak pada ' . date('d-m-Y H:i') . " WIB\nPanitia penerimaan mahasiswa baru", 0, 'L');
$pdf->Ln(23);
$pdf->SetX(122);
$pdf->Cell(72, 6, '(________________________)', 0, 1, 'L');

$destination = ($_GET['download'] ?? '') === '1' ? 'D' : 'I';
$pdf->Output($destination, 'bukti-' . $number . '.pdf');
