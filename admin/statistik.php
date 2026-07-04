<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Statistik';
include __DIR__ . '/../includes/header_admin.php';

$conn = getConnection();
$jumlahResponden = getJumlahResponden($conn);
$rataRataPersen = getRataRataSkor($conn);
$persentasePerPertanyaan = getPersentaseTiapPertanyaan($conn);
$rataAspek = getRataRataPerAspek($conn);
$distribusiKategori = getDistribusiKategori($conn);
$kesimpulan = generateKesimpulan($rataRataPersen, $jumlahResponden);
?>

<h3 class="fw-bold mb-4"><i class="bi bi-bar-chart-fill me-2"></i>Statistik Hasil UAT</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat p-4 fade-in text-center">
            <div class="text-muted small">Jumlah Responden</div>
            <div class="fs-2 fw-bold"><?= $jumlahResponden ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-4 fade-in text-center">
            <div class="text-muted small">Rata-rata Persentase</div>
            <div class="fs-2 fw-bold"><?= number_format($rataRataPersen, 2) ?>%</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-4 fade-in text-center">
            <div class="text-muted small">Kategori Kelayakan</div>
            <div class="fs-4 fw-bold"><span class="badge bg-<?= getKategoriColor($rataRataPersen) ?>"><?= htmlspecialchars(getKategori($rataRataPersen)) ?></span></div>
        </div>
    </div>
</div>

<div class="card p-4 mb-4 fade-in">
    <h6 class="fw-bold mb-3 text-success"><i class="bi bi-bar-chart-line-fill me-2"></i>Persentase Jawaban Tiap Pertanyaan</h6>
    <canvas id="chartPerPertanyaan" height="300"></canvas>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card p-4 fade-in">
            <h6 class="fw-bold mb-3 text-success"><i class="bi bi-diagram-3-fill me-2"></i>Rata-rata per Aspek</h6>
            <canvas id="chartAspekDetail" height="250"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4 fade-in">
            <h6 class="fw-bold mb-3 text-success"><i class="bi bi-pie-chart-fill me-2"></i>Distribusi Kategori</h6>
            <canvas id="chartKategoriDetail" height="250"></canvas>
        </div>
    </div>
</div>

<div class="card p-4 mb-4 fade-in">
    <h6 class="fw-bold mb-3 text-success"><i class="bi bi-table me-2"></i>Detail Persentase per Pertanyaan</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Aspek</th>
                    <th>Pertanyaan</th>
                    <th>Rata-rata Nilai</th>
                    <th>Persentase</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($persentasePerPertanyaan as $p): ?>
                    <tr>
                        <td><?= $p['nomor'] ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($p['aspek']) ?></span></td>
                        <td><?= htmlspecialchars($p['teks_pertanyaan']) ?></td>
                        <td><?= $p['rata_nilai'] ?> / 5</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:8px;">
                                    <div class="progress-bar" style="width: <?= $p['persentase'] ?>%;"></div>
                                </div>
                                <span class="small fw-semibold"><?= $p['persentase'] ?>%</span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card p-4 fade-in">
    <h6 class="fw-bold mb-3 text-success"><i class="bi bi-file-text-fill me-2"></i>Kesimpulan Otomatis</h6>
    <p class="mb-0"><?= htmlspecialchars($kesimpulan) ?></p>
</div>

<script>
const pLabels = <?= json_encode(array_map(fn($p) => 'Q' . $p['nomor'], $persentasePerPertanyaan)) ?>;
const pData = <?= json_encode(array_column($persentasePerPertanyaan, 'persentase')) ?>;

new Chart(document.getElementById('chartPerPertanyaan'), {
    type: 'bar',
    data: {
        labels: pLabels,
        datasets: [{
            label: 'Persentase (%)',
            data: pData,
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

const aspekLabels2 = <?= json_encode(array_column($rataAspek, 'aspek')) ?>;
const aspekData2 = <?= json_encode(array_column($rataAspek, 'persentase')) ?>;

new Chart(document.getElementById('chartAspekDetail'), {
    type: 'bar',
    data: {
        labels: aspekLabels2,
        datasets: [{
            label: 'Persentase (%)',
            data: aspekData2,
            backgroundColor: '#34a853',
            borderRadius: 6
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, max: 100 } }
    }
});

const katLabels2 = <?= json_encode(array_keys($distribusiKategori)) ?>;
const katData2 = <?= json_encode(array_values($distribusiKategori)) ?>;

new Chart(document.getElementById('chartKategoriDetail'), {
    type: 'pie',
    data: {
        labels: katLabels2,
        datasets: [{
            data: katData2,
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
