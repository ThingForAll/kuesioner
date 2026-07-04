<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Manajemen Pertanyaan';

$conn = getConnection();

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    requireLogin();
    $nomor = (int) $_POST['nomor'];
    $aspek = sanitize($conn, $_POST['aspek']);
    $teks = sanitize($conn, $_POST['teks_pertanyaan']);

    if (empty($aspek) || empty($teks)) {
        flashMessage('danger', 'Aspek dan teks pertanyaan wajib diisi.');
    } else {
        $stmt = $conn->prepare("INSERT INTO pertanyaan (nomor, aspek, teks_pertanyaan) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $nomor, $aspek, $teks);
        if ($stmt->execute()) {
            flashMessage('success', 'Pertanyaan berhasil ditambahkan.');
        } else {
            flashMessage('danger', 'Gagal menambahkan pertanyaan.');
        }
    }
    header('Location: pertanyaan.php');
    exit;
}

// Handle Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    requireLogin();
    $id = (int) $_POST['id'];
    $nomor = (int) $_POST['nomor'];
    $aspek = sanitize($conn, $_POST['aspek']);
    $teks = sanitize($conn, $_POST['teks_pertanyaan']);

    $stmt = $conn->prepare("UPDATE pertanyaan SET nomor = ?, aspek = ?, teks_pertanyaan = ? WHERE id = ?");
    $stmt->bind_param("issi", $nomor, $aspek, $teks, $id);
    if ($stmt->execute()) {
        flashMessage('success', 'Pertanyaan berhasil diperbarui.');
    } else {
        flashMessage('danger', 'Gagal memperbarui pertanyaan.');
    }
    header('Location: pertanyaan.php');
    exit;
}

// Handle Toggle Status
if (isset($_GET['toggle'])) {
    requireLogin();
    $id = (int) $_GET['toggle'];
    $stmt = $conn->prepare("UPDATE pertanyaan SET status = IF(status='aktif','nonaktif','aktif') WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    flashMessage('success', 'Status pertanyaan berhasil diubah.');
    header('Location: pertanyaan.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    requireLogin();
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM pertanyaan WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        flashMessage('success', 'Pertanyaan berhasil dihapus.');
    } else {
        flashMessage('danger', 'Gagal menghapus pertanyaan (mungkin sudah memiliki jawaban terkait).');
    }
    header('Location: pertanyaan.php');
    exit;
}

include __DIR__ . '/../includes/header_admin.php';
$pertanyaanList = getAllPertanyaan($conn, false);
$nextNomor = 1;
foreach ($pertanyaanList as $p) {
    if ($p['nomor'] >= $nextNomor) $nextNomor = $p['nomor'] + 1;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-question-circle-fill me-2"></i>Manajemen Pertanyaan</h3>
    <button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pertanyaan
    </button>
</div>

<div class="card p-3 fade-in">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Aspek</th>
                    <th>Pertanyaan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pertanyaanList)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pertanyaan.</td></tr>
                <?php else: ?>
                    <?php foreach ($pertanyaanList as $p): ?>
                        <tr>
                            <td><?= $p['nomor'] ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($p['aspek']) ?></span></td>
                            <td><?= htmlspecialchars($p['teks_pertanyaan']) ?></td>
                            <td>
                                <span class="badge bg-<?= $p['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-green" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-id="<?= $p['id'] ?>"
                                        data-nomor="<?= $p['nomor'] ?>"
                                        data-aspek="<?= htmlspecialchars($p['aspek']) ?>"
                                        data-teks="<?= htmlspecialchars($p['teks_pertanyaan']) ?>">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <a href="pertanyaan.php?toggle=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning" title="Toggle Status">
                                        <i class="bi bi-toggle2-on"></i>
                                    </a>
                                    <a href="pertanyaan.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus pertanyaan ini?')">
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

<!-- Modal Add -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pertanyaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Urut</label>
                        <input type="number" name="nomor" class="form-control" value="<?= $nextNomor ?>" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Aspek</label>
                        <input type="text" name="aspek" class="form-control" placeholder="Contoh: Fungsionalitas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teks Pertanyaan</label>
                        <textarea name="teks_pertanyaan" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pertanyaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Urut</label>
                        <input type="number" name="nomor" id="editNomor" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Aspek</label>
                        <input type="text" name="aspek" id="editAspek" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teks Pertanyaan</label>
                        <textarea name="teks_pertanyaan" id="editTeks" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('modalEdit').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    document.getElementById('editId').value = button.getAttribute('data-id');
    document.getElementById('editNomor').value = button.getAttribute('data-nomor');
    document.getElementById('editAspek').value = button.getAttribute('data-aspek');
    document.getElementById('editTeks').value = button.getAttribute('data-teks');
});
</script>

<?php include __DIR__ . '/../includes/footer_admin.php'; ?>
