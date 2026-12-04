<?php

require_once dirname(__DIR__) . '/lib/fpdf/fpdf.php';

function pdf_text(string $text): string
{
    // Font standar FPDF memakai Windows-1252, bukan UTF-8.
    return iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
}

class ReportPDF extends FPDF
{
    public string $heading = '';
    public string $subtitle = '';
    public array $columns = [];
    public array $widths = [];
    public function Header()
    {
        $this->SetTextColor(0);
        $this->SetDrawColor(0);
        $this->SetFillColor(0);
        $this->Rect(16, 14, 5, 5, 'F');
        $this->Rect(22, 20, 5, 5, 'F');
        $this->SetFillColor(140);
        $this->Rect(22, 14, 5, 5, 'F');
        $this->Rect(16, 20, 5, 5, 'F');

        $this->SetXY(36, 11);
        $this->SetFont('Times', 'B', 12);
        $this->Cell($this->GetPageWidth() - 46, 7, 'PANITIA PENERIMAAN MAHASISWA BARU', 0, 1, 'C');
        $this->SetX(36);
        $this->SetFont('Times', 'B', 19);
        $this->Cell($this->GetPageWidth() - 46, 8, 'NUSA', 0, 1, 'C');
        $this->SetX(36);
        $this->SetFont('Times', '', 11);
        $this->Cell($this->GetPageWidth() - 46, 6, 'Administrasi Pendaftaran Mahasiswa', 0, 1, 'C');

        $this->SetLineWidth(0.6);
        $this->Line(10, 35, $this->GetPageWidth() - 10, 35);
        $this->SetLineWidth(0.2);
        $this->Line(10, 36.2, $this->GetPageWidth() - 10, 36.2);
        $this->SetXY(10, 43);
        $this->SetFont('Times', 'B', 14);
        $this->Cell(0, 8, pdf_text($this->heading), 0, 1, 'C');
        if ($this->subtitle !== '') {
            $this->SetFont('Times', '', 10);
            $this->MultiCell(0, 6, pdf_text($this->subtitle), 0, 'C');
        }
        $this->Ln(7);

        if ($this->columns) {
            $this->SetFillColor(225);
            $this->SetFont('Times', 'B', 10);
            foreach ($this->columns as $index => $column) {
                $this->Cell($this->widths[$index], 9, pdf_text($column), 1, 0, 'C', true);
            }
            $this->Ln();
        }
    }

    public function Footer()
    {
        $this->SetY(-13);
        $this->SetTextColor(0);
        $this->SetFont('Times', '', 9);
        $this->Cell(0, 7, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    // Hitung baris berdasarkan metrik font agar sel panjang tidak saling menimpa.
    private function line_count(float $width, string $text): int
    {
        $metrics = $this->CurrentFont['cw'];
        $maximum = (($width - 2 * $this->cMargin) * 1000) / $this->FontSize;
        $text = rtrim(str_replace("\r", '', $text), "\n");
        $separator = -1;
        $start = 0;
        $length = 0;
        $lines = 1;

        for ($index = 0, $count = strlen($text); $index < $count; ) {
            $char = $text[$index];
            if ($char === "\n") {
                $index++;
                $separator = -1;
                $start = $index;
                $length = 0;
                $lines++;
                continue;
            }

            if ($char === ' ') {
                $separator = $index;
            }

            $length += $metrics[$char] ?? 0;
            if ($length > $maximum) {
                if ($separator === -1) {
                    if ($index === $start) {
                        $index++;
                    }
                } else {
                    $index = $separator + 1;
                }

                $separator = -1;
                $start = $index;
                $length = 0;
                $lines++;
            } else {
                $index++;
            }
        }

        return $lines;
    }

    public function table_row(array $values, array $widths): void
    {
        $values = array_map(fn($value) => pdf_text((string) $value), $values);
        $height = 8;

        foreach ($values as $index => $value) {
            $height = max($height, 6 * $this->line_count($widths[$index], $value) + 4);
        }

        if ($this->GetY() + $height > $this->PageBreakTrigger) {
            $this->AddPage();
            $this->SetFont('Times', '', 9);
        }

        $this->SetDrawColor(0);
        $this->SetTextColor(0);

        foreach ($values as $index => $value) {
            $x = $this->GetX();
            $y = $this->GetY();
            $this->Rect($x, $y, $widths[$index], $height);
            $this->SetXY($x, $y + 2);
            $this->MultiCell($widths[$index], 6, $value, 0, 'L');
            $this->SetXY($x + $widths[$index], $y);
        }

        $this->Ln($height);
    }
}
