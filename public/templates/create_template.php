<?php
require __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Font;

// Create new spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Buku Register');

// Define headers
$headers = [
    'Nomor Register',
    'Nama Pemohon',
    'Asal Pemohon',
    'Kontak Pemohon',
    'Kategori Informasi',
    'Informasi yang Diminta',
    'Tujuan Permintaan Informasi',
    'Waktu Permintaan Informasi',
    'Waktu dan Tanggapan Permohonan',
    'Waktu Penyelesaian Permintaan Informasi (Hari)',
    'Waktu Penerimaan Keberatan',
    'Alasan Pengajuan Keberatan',
    'Waktu Pemberian dan Tanggapan dan Keberatan',
    'Waktu Penyelesaian Keberatan (Hari)',
    'Komisi Informasi',
    'PTUN (Banding)',
    'MA (Kasasi)',
    'Status Permohonan'
];

// Set headers
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $col++;
}

// Style for headers
$headerRange = 'A1:R1';
$sheet->getStyle($headerRange)->applyFromArray([
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
        'size' => 11,
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '4472C4'],
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
        'wrapText' => true,
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000'],
        ],
    ],
]);

// Set header row height
$sheet->getRowDimension(1)->setRowHeight(30);

// Add sample data
$sampleData = [
    '001/REG/2024',
    'John Doe',
    'Jakarta',
    '081234567890',
    'Informasi Berkala',
    'Data Anggaran Tahun 2024',
    'Untuk penelitian akademik',
    '01-01-2024',
    '02-01-2024',
    '10',
    '15-01-2024',
    'Informasi tidak lengkap',
    '16-01-2024',
    '5',
    '-',
    '-',
    '-',
    'Selesai'
];

$col = 'A';
foreach ($sampleData as $data) {
    $sheet->setCellValue($col . '2', $data);
    $col++;
}

// Auto-size columns
foreach (range('A', 'R') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Add borders to sample data
$sheet->getStyle('A2:R2')->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'CCCCCC'],
        ],
    ],
]);

// Save file
$writer = new Xlsx($spreadsheet);
$writer->save(__DIR__ . '/template-buku-register.xlsx');

echo "Template created successfully: template-buku-register.xlsx\n";
