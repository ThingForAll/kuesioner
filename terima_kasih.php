<?php
require_once __DIR__ . '/config/config.php';

if (!isset($_SESSION['hasil_submit'])) {
    header('Location: index.php');
    exit;
}

$hasil = $_SESSION['hasil_submit'];
unset($_SESSION['hasil_submit']);

$pageTitle = 'Terima Kasih';
include __DIR__ . '/includes/header_public.php';

$kategoriColor = getKategoriColor($hasil['persentase']);
?>

<div class="container" style="max-width: 600px;">
    <div class="card p-5 text-center fade-in">
        <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
        </div>
        <h3 class="fw-bold mb-2">Terima Kasih, <?= htmlspecialchars($hasil['nama']) ?>!</h3>
        <p class="text-muted mb-4">Jawaban kuesioner Anda telah berhasil disimpan.</p>

        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="p-3 border rounded-3">
                    <div class="text-muted small">Total Skor</div>
                    <div class="fs-4 fw-bold"><?= $hasil['total_skor'] ?> / <?= $hasil['skor_ideal'] ?></div>
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 border rounded-3">
                    <div class="text-muted small">Persentase</div>
                    <div class="fs-4 fw-bold"><?= number_format($hasil['persentase'], 2) ?>%</div>
                </div>
            </div>
        </div>

        <span class="badge badge-kategori bg-<?= $kategoriColor ?> mb-4 fs-6"><?= htmlspecialchars($hasil['kategori']) ?></span>

        <a href="index.php" class="btn btn-green btn-lg w-100">
            <i class="bi bi-house-fill me-1"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer_public.php'; ?>
