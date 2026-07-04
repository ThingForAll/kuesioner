<?php
/**
 * Konfigurasi Umum Aplikasi
 */

session_start();

define('APP_NAME', 'Sistem Kuesioner UAT');
define('APP_SHORT', 'UAT Survey');
define('KAMPUS_NAME', 'Universitas Teknologi Sumbawa');

// Jumlah pertanyaan ideal untuk skor
define('SKALA_MAX', 5);

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/database.php';

/**
 * Hitung kategori kelayakan berdasarkan persentase
 */
function getKategori($persen) {
    if ($persen >= 81) return 'Sangat Layak';
    if ($persen >= 61) return 'Layak';
    if ($persen >= 41) return 'Cukup Layak';
    if ($persen >= 21) return 'Kurang Layak';
    return 'Tidak Layak';
}

function getKategoriColor($persen) {
    if ($persen >= 81) return 'success';
    if ($persen >= 61) return 'primary';
    if ($persen >= 41) return 'warning';
    if ($persen >= 21) return 'orange';
    return 'danger';
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function sanitize($conn, $str) {
    return htmlspecialchars($conn->real_escape_string(trim($str)));
}

function flashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
