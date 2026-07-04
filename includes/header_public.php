<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Loading Overlay -->
    <div id="loadingOverlay">
        <div class="spinner-border spinner-green" role="status"></div>
        <p class="mt-3 fw-semibold">Memproses...</p>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

    <div class="top-banner"></div>

    <nav class="navbar navbar-expand navbar-uat px-3 py-2 mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-success" href="index.php">
                <i class="bi bi-clipboard2-check-fill me-1"></i> <?= APP_SHORT ?>
            </a>
            <button class="theme-toggle-btn" onclick="toggleTheme()" title="Ganti Tema">
                <i id="themeIcon" class="bi bi-moon-stars-fill"></i>
            </button>
        </div>
    </nav>
