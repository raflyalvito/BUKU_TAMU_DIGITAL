<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanExcel
{
    /** @param array<int, array<int, string>> $rows */
    public static function buat(array $rows, string $tanggalDari, string $tanggalSampai): string
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator('PCJL Site BGP')->setTitle('Laporan Kunjungan Tamu Digital')->setSubject('Laporan kunjungan tamu');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kunjungan');
        $headers = ['Kode QR', 'Tanggal Kunjungan', 'Waktu Daftar', 'Nama Tamu', 'Instansi / Perusahaan', 'Nomor Identitas', 'Nomor HP', 'Area Tujuan', 'Area Awal', 'Pihak yang Dituju', 'Tujuan Kunjungan', 'Status', 'Pos Verifikasi', 'Petugas Verifikasi', 'Waktu Verifikasi', 'Catatan Verifikasi', 'Waktu Keluar Area Operasional', 'Waktu Check-out Final'];

        $sheet->mergeCells('A1:R1')->setCellValue('A1', 'LAPORAN KUNJUNGAN TAMU DIGITAL');
        $sheet->mergeCells('A2:R2')->setCellValue('A2', 'PCJL Site BGP · Periode '.self::formatDate($tanggalDari).' s.d. '.self::formatDate($tanggalSampai));
        $sheet->mergeCells('A3:R3')->setCellValue('A3', 'Total data: '.count($rows).' kunjungan · Diekspor: '.now()->format('d/m/Y H:i').' WIB');
        $sheet->fromArray($headers, null, 'A4');
        if ($rows !== []) { $sheet->fromArray($rows, null, 'A5'); }

        $lastRow = max(4, count($rows) + 4);
        $sheet->freezePane('A5');
        $sheet->setAutoFilter('A4:R'.$lastRow);
        $sheet->getSheetView()->setZoomScale(85);
        $sheet->getStyle('A1:R1')->applyFromArray(['font' => ['name' => 'Aptos Display', 'bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '7F1D1D']], 'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]]);
        $sheet->getStyle('A2:R2')->applyFromArray(['font' => ['name' => 'Aptos', 'size' => 10, 'color' => ['rgb' => '475569']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'FEE2E2']], 'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]]);
        $sheet->getStyle('A3:R3')->applyFromArray(['font' => ['name' => 'Aptos', 'size' => 10, 'color' => ['rgb' => '64748B']], 'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]]);
        $sheet->getStyle('A4:R4')->applyFromArray(['font' => ['name' => 'Aptos', 'bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'B42318']], 'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true], 'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '991B1B']]]]);
        if ($rows !== []) {
            $sheet->getStyle('A5:R'.$lastRow)->applyFromArray(['font' => ['name' => 'Aptos', 'size' => 10, 'color' => ['rgb' => '1E293B']], 'alignment' => ['vertical' => Alignment::VERTICAL_CENTER], 'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]]]);
            foreach (['E', 'K', 'P'] as $column) { $sheet->getStyle($column.'5:'.$column.$lastRow)->getAlignment()->setWrapText(true); }
        }
        $sheet->getRowDimension(1)->setRowHeight(28); $sheet->getRowDimension(2)->setRowHeight(20); $sheet->getRowDimension(3)->setRowHeight(18); $sheet->getRowDimension(4)->setRowHeight(34);
        for ($row = 5; $row <= $lastRow; $row++) { $sheet->getRowDimension($row)->setRowHeight(30); }
        $widths = ['A' => 25, 'B' => 19, 'C' => 20, 'D' => 25, 'E' => 28, 'F' => 20, 'G' => 18, 'H' => 20, 'I' => 20, 'J' => 25, 'K' => 42, 'L' => 15, 'M' => 23, 'N' => 23, 'O' => 20, 'P' => 42, 'Q' => 26, 'R' => 26];
        foreach ($widths as $column => $width) { $sheet->getColumnDimension($column)->setWidth($width); }

        $path = tempnam(sys_get_temp_dir(), 'laporan-buku-tamu-').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();
        return $path;
    }

    private static function formatDate(string $date): string { return date('d/m/Y', strtotime($date)); }
}
