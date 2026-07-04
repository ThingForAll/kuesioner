<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Detail Responden';
include __DIR__ . '/../includes/header_admin.php';

$conn = getConnection();
$id = (int) ($_GET['id'] ?? 0);
$responden = getRespondenById($conn, $id);

if (!$responden) {
    flashMessage('danger', 'Data responden tidak ditemukan.');
    header('Location: responden.php');
    exit;
}

$jawabanList = getJawabanByResponden($conn, $id);
?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="responden.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h3 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2"></i>Detail Responden</h3>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card p-4 fade-in h-100">
            <h6 class="fw-bold mb-3 text-success">Identitas Responden</h6>
            <table class="table table-borderless mb-0">
                <tr><td class="text-muted" style="width:40%;">Nama Lengkap</td><td class="fw-semibold"><?= htmlspecialchars($responden['nama_lengkap']) ?></td></tr>
                <tr><td class="text-muted">NIM</td><td class="fw-semibold"><?= htmlspecialchars($responden['nim']) ?></td></tr>
                <tr><td class="text-muted">Kelas</td><td class="fw-semibold"><?= htmlspecialchars($responden['kelas']) ?></td></tr>
                <tr><td class="text-muted">Program Studi</td><td class="fw-semibold"><?= htmlspecialchars($responden['program_studi']) ?></td></tr>
                <tr><td class="text-muted">Tanggal Mengisi</td><td class="fw-semibold"><?= date('d/m/Y H:i', strtotime($responden['created_at'])) ?></td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 fade-in h-100">
            <h6 class="fw-bold mb-3 text-success">Hasil Perhitungan</h6>
            <table class="table table-borderless mb-0">
                <tr><td class="text-muted" style="width:40%;">Total Skor</td><td class="fw-semibold"><?= $responden['total_skor'] ?> / <?= $responden['skor_ideal'] ?></td></tr>
                <tr><td class="text-muted">Persentase</td><td class="fw-semibold"><?= number_format($responden['persentase'], 2) ?>%</td></tr>
                <tr><td class="text-muted">Kategori</td><td><span class="badge badge-kategori bg-<?= getKategoriColor($responden['persentase']) ?>"><?= htmlspecialchars($responden['kategori']) ?></span></td></tr>
            </table>
        </div>
    </div>
</div>

<div class="card p-4 fade-in">
    <h6 class="fw-bold mb-3 text-success"><i class="bi bi-list-check me-2"></i>Jawaban Kuesioner</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Aspek</th>
                    <th>Pertanyaan</th>
                    <th class="text-center">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jawabanList as $j): ?>
                    <tr>
                        <td><?= $j['nomor'] ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($j['aspek']) ?></span></td>
                        <td><?= htmlspecialchars($j['teks_pertanyaan']) ?></td>
                        <td class="text-center"><span class="badge bg-success fs-6"><?= $j['nilai'] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer_admin.php'; ?>
