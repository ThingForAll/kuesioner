<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!isset($_SESSION['responden_data']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$conn = getConnection();
$responden = $_SESSION['responden_data'];
$jawabanPost = $_POST['jawaban'] ?? [];

$pertanyaanList = getAllPertanyaan($conn);
$jumlahPertanyaan = count($pertanyaanList);

// Validasi: semua pertanyaan harus terjawab
if (count($jawabanPost) < $jumlahPertanyaan) {
    flashMessage('warning', 'Mohon jawab semua pertanyaan sebelum mengirim.');
    header('Location: kuesioner.php');
    exit;
}

// Validasi nilai jawaban 1-5
$totalSkor = 0;
$validJawaban = [];
foreach ($pertanyaanList as $p) {
    $pid = $p['id'];
    if (!isset($jawabanPost[$pid])) {
        flashMessage('danger', 'Terdapat pertanyaan yang belum terjawab.');
        header('Location: kuesioner.php');
        exit;
    }
    $nilai = (int) $jawabanPost[$pid];
    if ($nilai < 1 || $nilai > 5) {
        flashMessage('danger', 'Nilai jawaban tidak valid.');
        header('Location: kuesioner.php');
        exit;
    }
    $validJawaban[$pid] = $nilai;
    $totalSkor += $nilai;
}

$skorIdeal = $jumlahPertanyaan * SKALA_MAX;
$persentase = round(($totalSkor / $skorIdeal) * 100, 2);
$kategori = getKategori($persentase);

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("INSERT INTO responden (nama_lengkap, nim, kelas, program_studi, total_skor, skor_ideal, persentase, kategori)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "ssssiids",
        $responden['nama_lengkap'],
        $responden['nim'],
        $responden['kelas'],
        $responden['program_studi'],
        $totalSkor,
        $skorIdeal,
        $persentase,
        $kategori
    );
    $stmt->execute();
    $respondenId = $conn->insert_id;

    $stmtJawaban = $conn->prepare("INSERT INTO jawaban (responden_id, pertanyaan_id, nilai) VALUES (?, ?, ?)");
    foreach ($validJawaban as $pertanyaanId => $nilai) {
        $stmtJawaban->bind_param("iii", $respondenId, $pertanyaanId, $nilai);
        $stmtJawaban->execute();
    }

    $conn->commit();

    unset($_SESSION['responden_data']);
    $_SESSION['hasil_submit'] = [
        'nama' => $responden['nama_lengkap'],
        'total_skor' => $totalSkor,
        'skor_ideal' => $skorIdeal,
        'persentase' => $persentase,
        'kategori' => $kategori
    ];

    header('Location: terima_kasih.php');
    exit;
} catch (Exception $e) {
    $conn->rollback();
    flashMessage('danger', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
    header('Location: kuesioner.php');
    exit;
}
