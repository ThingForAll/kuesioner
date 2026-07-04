<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>Admin - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body>
    <div id="loadingOverlay">
        <div class="spinner-border spinner-green" role="status"></div>
        <p class="mt-3 fw-semibold">Memproses...</p>
    </div>

    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

    <?php $flash = getFlash(); if ($flash): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast(<?= json_encode($flash['message']) ?>, <?= json_encode($flash['type'] === 'danger' ? 'error' : $flash['type']) ?>);
        });
    </script>
    <?php endif; ?>

    <nav class="navbar navbar-expand navbar-uat px-3 py-2">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-success" href="dashboard.php">
                <i class="bi bi-clipboard2-check-fill me-1"></i> <?= APP_SHORT ?> — Admin
            </a>
            <div class="d-flex align-items-center gap-2">
                <button class="theme-toggle-btn" onclick="toggleTheme()" title="Ganti Tema">
                    <i id="themeIcon" class="bi bi-moon-stars-fill"></i>
                </button>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'responden.php' ? 'active' : '' ?>" href="responden.php">
                            <i class="bi bi-people-fill me-2"></i>Manajemen Responden
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'pertanyaan.php' ? 'active' : '' ?>" href="pertanyaan.php">
                            <i class="bi bi-question-circle-fill me-2"></i>Manajemen Pertanyaan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'statistik.php' ? 'active' : '' ?>" href="statistik.php">
                            <i class="bi bi-bar-chart-fill me-2"></i>Statistik
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="../export/export_excel.php">
                            <i class="bi bi-file-earmark-excel-fill me-2 text-success"></i>Export Excel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../export/export_pdf.php" target="_blank">
                            <i class="bi bi-file-earmark-pdf-fill me-2 text-danger"></i>Export PDF
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-12 col-md-9 col-lg-10 py-4">
