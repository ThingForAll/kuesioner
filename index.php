<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getConnection();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($conn, $_POST['nama_lengkap'] ?? '');
    $nim = sanitize($conn, $_POST['nim'] ?? '');
    $kelas = sanitize($conn, $_POST['kelas'] ?? '');
    $prodi = sanitize($conn, $_POST['program_studi'] ?? '');

    if (empty($nama)) $errors[] = 'Nama Lengkap wajib diisi.';
    if (empty($nim)) $errors[] = 'NIM wajib diisi.';
    if (empty($kelas)) $errors[] = 'Kelas wajib diisi.';
    if (empty($prodi)) $errors[] = 'Program Studi wajib diisi.';

    if (empty($errors)) {
        $_SESSION['responden_data'] = [
            'nama_lengkap' => $nama,
            'nim' => $nim,
            'kelas' => $kelas,
            'program_studi' => $prodi
        ];
        header('Location: kuesioner.php');
        exit;
    }
}

$pageTitle = 'Isi Identitas';
include __DIR__ . '/includes/header_public.php';
?>

<div class="container" style="max-width: 700px;">
    <div class="card form-header-card p-4 p-md-5 mb-4 fade-in">
        <h2 class="fw-bold text-success mb-2"><i class="bi bi-clipboard2-data-fill me-2"></i>Kuesioner User Acceptance Testing (UAT)</h2>
        <p class="text-muted mb-0">
            Kuesioner ini bertujuan untuk mengukur tingkat penerimaan pengguna terhadap sistem yang telah dikembangkan.
            Mohon isi identitas Anda dengan lengkap dan benar sebelum melanjutkan ke pertanyaan kuesioner.
        </p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger fade-in">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card p-4 p-md-5 fade-in">
        <form method="POST" data-loading="false" novalidate>
            <div class="mb-4">
                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control form-control-lg" placeholder="Masukkan nama lengkap Anda" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                <input type="text" name="nim" class="form-control form-control-lg" placeholder="Masukkan NIM Anda" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                <input type="text" name="kelas" class="form-control form-control-lg" placeholder="Contoh: IM24B" value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                <input type="text" name="program_studi" class="form-control form-control-lg" placeholder="Contoh: Informatika" value="<?= htmlspecialchars($_POST['program_studi'] ?? '') ?>" required>
            </div>
            <button type="submit" class="btn btn-green btn-lg w-100">
                Lanjutkan ke Kuesioner <i class="bi bi-arrow-right-circle ms-1"></i>
            </button>
        </form>
    </div>

    <div class="text-center mt-4">
        <a href="login.php" class="text-muted small"><i class="bi bi-shield-lock me-1"></i>Login Admin</a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer_public.php'; ?>
