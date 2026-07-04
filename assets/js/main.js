/**
 * Main JS - Dark Mode, Loading Overlay, Toast Notification, Form Progress
 */

// ================= DARK MODE =================
(function initTheme() {
    const savedTheme = localStorage.getItem('uat_theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
})();

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('uat_theme', next);
    updateThemeIcon(next);
}

function updateThemeIcon(theme) {
    const icon = document.getElementById('themeIcon');
    if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    updateThemeIcon(document.documentElement.getAttribute('data-theme'));
});

// ================= LOADING OVERLAY =================
function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'flex';
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'none';
}

// Show loading automatically on form submit
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-loading="true"]').forEach(function (form) {
        form.addEventListener('submit', function () {
            showLoading();
        });
    });
});

// ================= TOAST NOTIFICATION =================
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) return;

    const bgClass = {
        success: 'text-bg-success',
        error: 'text-bg-danger',
        warning: 'text-bg-warning',
        info: 'text-bg-info'
    }[type] || 'text-bg-success';

    const icon = {
        success: 'bi-check-circle-fill',
        error: 'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info: 'bi-info-circle-fill'
    }[type] || 'bi-check-circle-fill';

    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center ${bgClass} border-0`;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi ${icon} me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    toastContainer.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// ================= LIKERT FORM PROGRESS =================
function updateLikertProgress() {
    const totalQuestions = document.querySelectorAll('.likert-card').length;
    const answered = new Set();
    document.querySelectorAll('.likert-card input[type="radio"]:checked').forEach(function (input) {
        answered.add(input.name);
    });
    const percent = totalQuestions > 0 ? Math.round((answered.size / totalQuestions) * 100) : 0;

    const progressBar = document.getElementById('formProgressBar');
    const progressText = document.getElementById('formProgressText');
    if (progressBar) {
        progressBar.style.width = percent + '%';
        progressBar.setAttribute('aria-valuenow', percent);
    }
    if (progressText) {
        progressText.textContent = `${answered.size} / ${totalQuestions} pertanyaan terjawab (${percent}%)`;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.likert-card input[type="radio"]').forEach(function (input) {
        input.addEventListener('change', updateLikertProgress);
    });
    updateLikertProgress();
});

// ================= VALIDATE LIKERT FORM BEFORE SUBMIT =================
function validateKuesionerForm(event) {
    const totalQuestions = document.querySelectorAll('.likert-card').length;
    const answered = new Set();
    document.querySelectorAll('.likert-card input[type="radio"]:checked').forEach(function (input) {
        answered.add(input.name);
    });

    if (answered.size < totalQuestions) {
        event.preventDefault();
        showToast('Mohon jawab semua pertanyaan sebelum mengirim!', 'warning');
        const firstUnanswered = document.querySelector('.likert-card:not(:has(input:checked))');
        if (firstUnanswered) {
            firstUnanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return false;
    }
    showLoading();
    return true;
}
