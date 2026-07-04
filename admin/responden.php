<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Manajemen Responden';
include __DIR__ . '/../includes/header_admin.php';

$conn = getConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM responden WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        flashMessage('success', 'Data responden berhasil dihapus.');
    } else {
        flashMessage('danger', 'Gagal menghapus data responden.');
    }
    header('Location: responden.php');
    exit;
}

$search = trim($_GET['search'] ?? '');
$respondenList = getAllResponden($conn, $search);
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Manajemen Responden</h3>
    <a href="../export/export_excel.php" class="btn btn-green">
        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
    </a>
</div>

<div class="card p-3 mb-3 fade-in">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Cari nama, NIM, kelas, atau prodi..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-green"><i class="bi bi-search"></i></button>
        <?php if ($search): ?>
            <a href="responden.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
    </form>
</div>

<div class="card p-3 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Kelas</th>
                    <th>Prodi</th>
                    <th>Skor</th>
                    <th>Persentase</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($respondenList)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">Tidak ada data responden.</td></tr>
                <?php else: ?>
                    <?php foreach ($respondenList as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($r['nim']) ?></td>
                            <td><?= htmlspecialchars($r['kelas']) ?></td>
                            <td><?= htmlspecialchars($r['program_studi']) ?></td>
                            <td><?= $r['total_skor'] ?>/<?= $r['skor_ideal'] ?></td>
                            <td><?= number_format($r['persentase'], 2) ?>%</td>
                            <td><span class="badge badge-kategori bg-<?= getKategoriColor($r['persentase']) ?>"><?= htmlspecialchars($r['kategori']) ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="responden_detail.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-green" title="Lihat Detail">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="responden.php?delete=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus data responden ini beserta seluruh jawabannya?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer_admin.php'; ?>
