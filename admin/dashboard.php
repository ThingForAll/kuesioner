<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header_admin.php';

$conn = getConnection();
$jumlahResponden = getJumlahResponden($conn);
$jumlahPertanyaan = getJumlahPertanyaan($conn);
$rataRataPersen = getRataRataSkor($conn);
$distribusiKategori = getDistribusiKategori($conn);
$rataAspek = getRataRataPerAspek($conn);
$respondenTerbaru = array_slice(getAllResponden($conn), 0, 5);
?>

<h3 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h3>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-stat card-hover-effect p-3 fade-in">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Jumlah Responden</div>
                    <div class="fs-3 fw-bold"><?= $jumlahResponden ?></div>
                </div>
                <i class="bi bi-people-fill fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat card-hover-effect p-3 fade-in">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Jumlah Pertanyaan</div>
                    <div class="fs-3 fw-bold"><?= $jumlahPertanyaan ?></div>
                </div>
                <i class="bi bi-question-circle-fill fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat card-hover-effect p-3 fade-in">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Rata-rata Persentase</div>
                    <div class="fs-3 fw-bold"><?= number_format($rataRataPersen, 1) ?>%</div>
                </div>
                <i class="bi bi-graph-up-arrow fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat card-hover-effect p-3 fade-in">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Kategori Umum</div>
                    <div class="fs-5 fw-bold"><?= htmlspecialchars(getKategori($rataRataPersen)) ?></div>
                </div>
                <i class="bi bi-award-fill fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Export Buttons -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="../export/export_excel.php" class="btn btn-green">
        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (.xlsx)
    </a>
    <a href="../export/export_pdf.php" target="_blank" class="btn btn-outline-green">
        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
    </a>
</div>

<!-- Grafik -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card p-4 fade-in">
            <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill me-2 text-success"></i>Rata-rata Skor per Aspek</h6>
            <canvas id="chartAspek" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4 fade-in">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill me-2 text-success"></i>Distribusi Kategori Kelayakan</h6>
            <canvas id="chartKategori" height="220"></canvas>
        </div>
    </div>
</div>

<!-- Responden Terbaru -->
<div class="card p-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-success"></i>Responden Terbaru</h6>
        <a href="responden.php" class="btn btn-sm btn-outline-green">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Kelas</th>
                    <th>Persentase</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($respondenTerbaru)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada responden.</td></tr>
                <?php else: ?>
                    <?php foreach ($respondenTerbaru as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($r['nim']) ?></td>
                            <td><?= htmlspecialchars($r['kelas']) ?></td>
                            <td><?= number_format($r['persentase'], 2) ?>%</td>
                            <td><span class="badge badge-kategori bg-<?= getKategoriColor($r['persentase']) ?>"><?= htmlspecialchars($r['kategori']) ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const aspekLabels = <?= json_encode(array_column($rataAspek, 'aspek')) ?>;
const aspekData = <?= json_encode(array_column($rataAspek, 'persentase')) ?>;

new Chart(document.getElementById('chartAspek'), {
    type: 'bar',
    data: {
        labels: aspekLabels,
        datasets: [{
            label: 'Persentase (%)',
            data: aspekData,
            backgroundColor: '#0f9d58',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, max: 100 } }
    }
});

const kategoriLabels = <?= json_encode(array_keys($distribusiKategori)) ?>;
const kategoriData = <?= json_encode(array_values($distribusiKategori)) ?>;

new Chart(document.getElementById('chartKategori'), {
    type: 'pie',
    data: {
        labels: kategoriLabels,
        datasets: [{
            data: kategoriData,
            backgroundColor: ['#0f9d58', '#4285f4', '#fbbc05', '#ff8c00', '#ea4335']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

<?php include __DIR__ . '/../includes/footer_admin.php'; ?>
