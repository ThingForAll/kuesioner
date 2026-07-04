<?php
/**
 * INSTALL SCRIPT — Jalankan SATU KALI setelah import database.sql
 * untuk membuat akun admin default dengan password ter-hash secara benar.
 * SETELAH BERHASIL, HAPUS FILE INI DARI SERVER.
 */
require_once __DIR__ . '/config/database.php';

$conn = getConnection();

$username = 'admin';
$password = 'admin123';
$nama     = 'Administrator';

$hash = password_hash($password, PASSWORD_BCRYPT);

$check = $conn->query("SELECT id FROM admin WHERE username = '" . $conn->real_escape_string($username) . "'");

$message = '';
$success = false;

if ($check && $check->num_rows > 0) {
    // Update existing admin password instead of duplicating
    $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hash, $username);
    if ($stmt->execute()) {
        $success = true;
        $message = "Akun admin sudah ada. Password telah direset ulang ke default.";
    } else {
        $message = "Gagal update: " . $conn->error;
    }
} else {
    $stmt = $conn->prepare("INSERT INTO admin (username, password, nama_lengkap) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hash, $nama);
    if ($stmt->execute()) {
        $success = true;
        $message = "Akun admin berhasil dibuat.";
    } else {
        $message = "Gagal membuat akun: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Instalasi - Sistem Kuesioner UAT</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
<div class="card shadow-sm p-4" style="max-width:500px;">
    <div class="card-body text-center">
        <?php if ($success): ?>
            <div class="text-success mb-3"><i class="bi bi-check-circle" style="font-size:3rem;"></i></div>
            <h4 class="mb-3 text-success">✔ Instalasi Berhasil</h4>
            <p><?= htmlspecialchars($message) ?></p>
            <div class="alert alert-info text-start">
                <strong>Username:</strong> admin<br>
                <strong>Password:</strong> admin123
            </div>
            <div class="alert alert-warning">
                <strong>PENTING:</strong> Hapus file <code>install.php</code> ini dari server sekarang untuk keamanan!
            </div>
            <a href="login.php" class="btn btn-success w-100">Lanjut ke Halaman Login</a>
        <?php else: ?>
            <h4 class="mb-3 text-danger">✘ Instalasi Gagal</h4>
            <p><?= htmlspecialchars($message) ?></p>
            <p class="text-muted small">Pastikan database <code>uat_kuesioner</code> sudah diimport dari file <code>database.sql</code>.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
