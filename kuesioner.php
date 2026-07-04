<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!isset($_SESSION['responden_data'])) {
    header('Location: index.php');
    exit;
}

$conn = getConnection();
$pertanyaanList = getAllPertanyaan($conn);
$responden = $_SESSION['responden_data'];

$pageTitle = 'Kuesioner';
include __DIR__ . '/includes/header_public.php';

$skalaLabels = [
    1 => 'Sangat Tidak Setuju',
    2 => 'Tidak Setuju',
    3 => 'Netral',
    4 => 'Setuju',
    5 => 'Sangat Setuju'
];
?>

<div class="container" style="max-width: 800px;">
    <div class="card form-header-card p-4 mb-4 fade-in">
        <h4 class="fw-bold text-success mb-1"><i class="bi bi-list-check me-2"></i>Pertanyaan Kuesioner</h4>
        <p class="text-muted mb-3">
            Responden: <strong><?= htmlspecialchars($responden['nama_lengkap']) ?></strong>
            (<?= htmlspecialchars($responden['nim']) ?> — <?= htmlspecialchars($responden['kelas']) ?>, <?= htmlspecialchars($responden['program_studi']) ?>)
        </p>
        <div class="progress mb-2">
            <div id="formProgressBar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
        </div>
        <small id="formProgressText" class="text-muted">0 / <?= count($pertanyaanList) ?> pertanyaan terjawab (0%)</small>
    </div>

    <form method="POST" action="submit_kuesioner.php" onsubmit="return validateKuesionerForm(event)">
        <?php foreach ($pertanyaanList as $index => $p): ?>
            <div class="card likert-card p-4 mb-3" style="animation-delay: <?= $index * 0.03 ?>s;">
                <p class="fw-semibold mb-3">
                    <span class="badge bg-success me-2"><?= $p['nomor'] ?></span>
                    <?= htmlspecialchars($p['teks_pertanyaan']) ?>
                </p>
                <div class="likert-options">
                    <?php foreach ($skalaLabels as $value => $label): ?>
                        <div class="likert-option">
                            <input type="radio" name="jawaban[<?= $p['id'] ?>]" id="q<?= $p['id'] ?>_<?= $value ?>" value="<?= $value ?>" required>
                            <label for="q<?= $p['id'] ?>_<?= $value ?>">
                                <strong><?= $value ?></strong><br>
                                <span style="font-size:0.75rem;"><?= $label ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="d-grid mt-4 mb-5">
            <button type="submit" class="btn btn-green btn-lg">
                <i class="bi bi-send-check-fill me-1"></i> Kirim Jawaban
            </button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer_public.php'; ?>
