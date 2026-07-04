<?php
/**
 * EXPORT EXCEL (.xlsx) menggunakan PhpSpreadsheet
 * Pastikan sudah install via Composer:
 *   composer require phpoffice/phpspreadsheet
 * Lalu file vendor/autoload.php akan otomatis tersedia.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('
        <div style="font-family:sans-serif; padding:40px; max-width:600px; margin:auto;">
        <h3 style="color:#d93025;">PhpSpreadsheet belum terinstall</h3>
        <p>Untuk mengaktifkan fitur Export Excel, jalankan perintah berikut di terminal
        pada folder root project ini:</p>
        <pre style="background:#f1f1f1; padding:15px; border-radius:8px;">composer require phpoffice/phpspreadsheet</pre>
        <p>Setelah instalasi selesai, folder <code>vendor/</code> akan otomatis muncul dan fitur export akan berfungsi.</p>
        <a href="../admin/dashboard.php">&larr; Kembali ke Dashboard</a>
        </div>
    ');
}

require_once $autoloadPath;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

$conn = getConnection();
$pertanyaanList = getAllPertanyaan($conn);
$respondenList = getAllResponden($conn);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Hasil UAT');

// ---------- HEADER ----------
$headers = ['No', 'Nama', 'NIM', 'Kelas', 'Program Studi'];
foreach ($pertanyaanList as $p) {
    $headers[] = 'Q' . $p['nomor'];
}
$headers[] = 'Total Skor';
$headers[] = 'Persentase';
$headers[] = 'Kategori';
$headers[] = 'Tanggal';

$col = 1;
foreach ($headers as $h) {
    $cell = $sheet->getCellByColumnAndRow($col, 1);
    $cell->setValue($h);
    $cell->getStyle()->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
    $cell->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0F9D58');
    $cell->getStyle()->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
    $col++;
}
$sheet->getRowDimension(1)->setRowHeight(24);

// ---------- DATA ----------
$rowIndex = 2;
foreach ($respondenList as $i => $r) {
    $jawabanList = getJawabanByResponden($conn, $r['id']);
    $jawabanMap = [];
    foreach ($jawabanList as $j) {
        $jawabanMap[$j['nomor']] = $j['nilai'];
    }

    $col = 1;
    $rowData = [
        $i + 1,
        $r['nama_lengkap'],
        $r['nim'],
        $r['kelas'],
        $r['program_studi']
    ];
    foreach ($pertanyaanList as $p) {
        $rowData[] = $jawabanMap[$p['nomor']] ?? '';
    }
    $rowData[] = $r['total_skor'];
    $rowData[] = round($r['persentase'], 2) . '%';
    $rowData[] = $r['kategori'];
    $rowData[] = date('d/m/Y H:i', strtotime($r['created_at']));

    foreach ($rowData as $val) {
        $sheet->getCellByColumnAndRow($col, $rowIndex)->setValue($val);
        $sheet->getStyle($sheet->getCellByColumnAndRow($col, $rowIndex)->getCoordinate())
              ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $col++;
    }
    $rowIndex++;
}

// ---------- STYLE: Border & Auto width ----------
$lastCol = count($headers);
$lastRow = $rowIndex - 1;
$lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastCol);

if ($lastRow >= 1) {
    $sheet->getStyle("A1:{$lastColLetter}{$lastRow}")
          ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
}

foreach (range(1, $lastCol) as $c) {
    $letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
    $sheet->getColumnDimension($letter)->setAutoSize(true);
}
$sheet->getColumnDimension('B')->setWidth(25);

// ---------- OUTPUT ----------
$filename = 'Hasil_UAT_Kuesioner_' . date('Ymd_His') . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
