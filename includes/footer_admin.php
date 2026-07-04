            </div>
        </div>
    </div>

    <!-- Bottom Nav untuk Mobile -->
    <nav class="navbar fixed-bottom navbar-uat d-md-none border-top py-2">
        <div class="container-fluid d-flex justify-content-around">
            <a href="dashboard.php" class="text-center text-decoration-none <?= $currentPage === 'dashboard.php' ? 'text-success' : 'text-muted' ?>">
                <i class="bi bi-speedometer2 fs-5 d-block"></i>
                <span style="font-size: 0.7rem;">Dashboard</span>
            </a>
            <a href="responden.php" class="text-center text-decoration-none <?= $currentPage === 'responden.php' ? 'text-success' : 'text-muted' ?>">
                <i class="bi bi-people-fill fs-5 d-block"></i>
                <span style="font-size: 0.7rem;">Responden</span>
            </a>
            <a href="pertanyaan.php" class="text-center text-decoration-none <?= $currentPage === 'pertanyaan.php' ? 'text-success' : 'text-muted' ?>">
                <i class="bi bi-question-circle-fill fs-5 d-block"></i>
                <span style="font-size: 0.7rem;">Pertanyaan</span>
            </a>
            <a href="statistik.php" class="text-center text-decoration-none <?= $currentPage === 'statistik.php' ? 'text-success' : 'text-muted' ?>">
                <i class="bi bi-bar-chart-fill fs-5 d-block"></i>
                <span style="font-size: 0.7rem;">Statistik</span>
            </a>
        </div>
    </nav>
    <div class="d-md-none" style="height: 70px;"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
