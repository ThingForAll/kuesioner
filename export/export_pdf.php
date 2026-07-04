<?php
/**
 * EXPORT PDF menggunakan Dompdf
 * Install via Composer:
 *   composer require dompdf/dompdf
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('
        <div style="font-family:sans-serif; padding:40px; max-width:600px; margin:auto;">
        <h3 style="color:#d93025;">Dompdf belum terinstall</h3>
        <p>Untuk mengaktifkan fitur Export PDF, jalankan perintah berikut di terminal
        pada folder root project ini:</p>
        <pre style="background:#f1f1f1; padding:15px; border-radius:8px;">composer require dompdf/dompdf</pre>
        <p>Setelah instalasi selesai, folder <code>vendor/</code> akan otomatis muncul dan fitur export akan berfungsi.</p>
        <a href="../admin/dashboard.php">&larr; Kembali ke Dashboard</a>
        </div>
    ');
}

require_once $autoloadPath;

use Dompdf\Dompdf;
use Dompdf\Options;

$conn = getConnection();
$jumlahResponden = getJumlahResponden($conn);
$rataRataPersen = getRataRataSkor($conn);
$persentasePerPertanyaan = getPersentaseTiapPertanyaan($conn);
$rataAspek = getRataRataPerAspek($conn);
$distribusiKategori = getDistribusiKategori($conn);
$kesimpulan = generateKesimpulan($rataRataPersen, $jumlahResponden);
$kategoriUmum = getKategori($rataRataPersen);
$tanggalCetak = date('d F Y, H:i') . ' WIB';

// Logo kampus (opsional) - taruh file di assets/images/logo.png
$logoPath = __DIR__ . '/../assets/images/logo.png';
$logoBase64 = '';
if (file_exists($logoPath)) {
    $logoData = file_get_contents($logoPath);
    $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
}

// Bulatkan warna berdasarkan kategori untuk badge
function pdfKategoriColor($kategori) {
    return match ($kategori) {
        'Sangat Layak' => '#0f9d58',
        'Layak' => '#4285f4',
        'Cukup Layak' => '#fbbc05',
        'Kurang Layak' => '#ff8c00',
        default => '#ea4335',
    };
}

ob_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #202124; }
    .header-table { width: 100%; margin-bottom: 15px; }
    .header-table td { vertical-align: middle; }
    .logo { width: 60px; }
    h1 { color: #0f9d58; font-size: 20px; margin-bottom: 2px; }
    .subtitle { color: #5f6368; font-size: 11px; margin-top: 0; }
    .divider { border-bottom: 3px solid #0f9d58; margin: 10px 0 20px 0; }
    .summary-box { display: inline-block; width: 30%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; margin-right: 1%; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table.data th { background-color: #0f9d58; color: #fff; padding: 6px; font-size: 10px; text-align: center; }
    table.data td { border: 1px solid #e0e0e0; padding: 5px; font-size: 9.5px; }
    .bar-bg { background-color: #e0e0e0; height: 12px; border-radius: 6px; width: 100%; }
    .bar-fill { background-color: #0f9d58; height: 12px; border-radius: 6px; }
    .badge { padding: 3px 10px; border-radius: 10px; color: #fff; font-size: 10px; font-weight: bold; }
    .section-title { color: #0f9d58; font-size: 14px; margin-top: 20px; margin-bottom: 8px; border-left: 4px solid #0f9d58; padding-left: 8px; }
    .footer-note { font-size: 9px; color: #9aa0a6; margin-top: 30px; text-align: center; }
</style>
</head>
<body>

<table class="header-table">
    <tr>
        <?php if ($logoBase64): ?>
        <td style="width: 70px;"><img src="<?= $logoBase64 ?>" class="logo"></td>
        <?php endif; ?>
        <td>
            <h1>Laporan Hasil User Acceptance Testing (UAT)</h1>
            <p class="subtitle"><?= htmlspecialchars(KAMPUS_NAME) ?></p>
            <p class="subtitle">Tanggal Cetak: <?= $tanggalCetak ?></p>
        </td>
    </tr>
</table>
<div class="divider"></div>

<div class="section-title">Ringkasan Hasil</div>
<table style="width:100%;">
<tr>
    <td class="summary-box">
        <strong>Jumlah Responden</strong><br>
        <span style="font-size:18px; font-weight:bold;"><?= $jumlahResponden ?></span>
    </td>
    <td class="summary-box">
        <strong>Rata-rata Persentase</strong><br>
        <span style="font-size:18px; font-weight:bold;"><?= number_format($rataRataPersen, 2) ?>%</span>
    </td>
    <td class="summary-box">
        <strong>Kategori Kelayakan</strong><br>
        <span class="badge" style="background-color: <?= pdfKategoriColor($kategoriUmum) ?>;"><?= htmlspecialchars($kategoriUmum) ?></span>
    </td>
</tr>
</table>

<div class="section-title">Rata-rata Skor per Aspek</div>
<table class="data">
    <tr><th>Aspek</th><th>Rata-rata Nilai</th><th>Visualisasi</th><th>Persentase</th></tr>
    <?php foreach ($rataAspek as $a): ?>
    <tr>
        <td><?= htmlspecialchars($a['aspek']) ?></td>
        <td style="text-align:center;"><?= $a['rata_nilai'] ?> / 5</td>
        <td style="width:40%;">
            <div class="bar-bg"><div class="bar-fill" style="width: <?= $a['persentase'] ?>%;"></div></div>
        </td>
        <td style="text-align:center;"><?= $a['persentase'] ?>%</td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="section-title">Persentase Jawaban per Pertanyaan</div>
<table class="data">
    <tr><th style="width:5%;">No</th><th style="width:35%;">Pertanyaan</th><th>Rata-rata</th><th style="width:25%;">Visualisasi</th><th>Persentase</th></tr>
    <?php foreach ($persentasePerPertanyaan as $p): ?>
    <tr>
        <td style="text-align:center;"><?= $p['nomor'] ?></td>
        <td><?= htmlspecialchars($p['teks_pertanyaan']) ?></td>
        <td style="text-align:center;"><?= $p['rata_nilai'] ?> / 5</td>
        <td>
            <div class="bar-bg"><div class="bar-fill" style="width: <?= $p['persentase'] ?>%;"></div></div>
        </td>
        <td style="text-align:center;"><?= $p['persentase'] ?>%</td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="section-title">Distribusi Kategori Kelayakan Responden</div>
<table class="data">
    <tr><th>Kategori</th><th>Jumlah Responden</th></tr>
    <?php foreach ($distribusiKategori as $kategori => $jumlah): ?>
    <tr>
        <td><span class="badge" style="background-color: <?= pdfKategoriColor($kategori) ?>;"><?= htmlspecialchars($kategori) ?></span></td>
        <td style="text-align:center;"><?= $jumlah ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="section-title">Kesimpulan</div>
<p style="text-align: justify; line-height: 1.6;"><?= htmlspecialchars($kesimpulan) ?></p>

<div class="footer-note">
    Laporan ini digenerate secara otomatis oleh <?= APP_NAME ?> pada <?= $tanggalCetak ?>.
</div>

</body>
</html>
<?php
$html = ob_get_clean();

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = 'Laporan_UAT_' . date('Ymd_His') . '.pdf';
$dompdf->stream($filename, ['Attachment' => false]);
exit;
