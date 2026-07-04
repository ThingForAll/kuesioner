<?php
/**
 * Fungsi-fungsi bantu untuk statistik & pengambilan data
 */

require_once __DIR__ . '/../config/config.php';

function getAllPertanyaan($conn, $onlyActive = true) {
    $sql = "SELECT * FROM pertanyaan";
    if ($onlyActive) $sql .= " WHERE status = 'aktif'";
    $sql .= " ORDER BY nomor ASC";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

function getJumlahResponden($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM responden");
    return $result->fetch_assoc()['total'];
}

function getJumlahPertanyaan($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM pertanyaan WHERE status = 'aktif'");
    return $result->fetch_assoc()['total'];
}

function getRataRataSkor($conn) {
    $result = $conn->query("SELECT AVG(persentase) as avg_persen FROM responden");
    $row = $result->fetch_assoc();
    return $row['avg_persen'] !== null ? round($row['avg_persen'], 2) : 0;
}

function getPersentaseTiapPertanyaan($conn) {
    $sql = "SELECT p.id, p.nomor, p.teks_pertanyaan, p.aspek,
                   AVG(j.nilai) as rata_nilai,
                   (AVG(j.nilai) / 5) * 100 as persentase,
                   COUNT(j.id) as jumlah_jawaban
            FROM pertanyaan p
            LEFT JOIN jawaban j ON p.id = j.pertanyaan_id
            WHERE p.status = 'aktif'
            GROUP BY p.id
            ORDER BY p.nomor ASC";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $row['rata_nilai'] = round($row['rata_nilai'], 2);
        $row['persentase'] = round($row['persentase'], 2);
        $data[] = $row;
    }
    return $data;
}

function getRataRataPerAspek($conn) {
    $sql = "SELECT p.aspek,
                   AVG(j.nilai) as rata_nilai,
                   (AVG(j.nilai) / 5) * 100 as persentase
            FROM pertanyaan p
            LEFT JOIN jawaban j ON p.id = j.pertanyaan_id
            WHERE p.status = 'aktif'
            GROUP BY p.aspek
            ORDER BY MIN(p.nomor) ASC";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $row['rata_nilai'] = round($row['rata_nilai'], 2);
        $row['persentase'] = round($row['persentase'], 2);
        $data[] = $row;
    }
    return $data;
}

function getDistribusiKategori($conn) {
    $sql = "SELECT kategori, COUNT(*) as jumlah FROM responden GROUP BY kategori";
    $result = $conn->query($sql);
    $kategoriList = ['Sangat Layak', 'Layak', 'Cukup Layak', 'Kurang Layak', 'Tidak Layak'];
    $data = array_fill_keys($kategoriList, 0);
    while ($row = $result->fetch_assoc()) {
        if (isset($data[$row['kategori']])) {
            $data[$row['kategori']] = (int)$row['jumlah'];
        }
    }
    return $data;
}

function getDistribusiJawabanPerPertanyaan($conn) {
    // Untuk grafik batang: jumlah jawaban 1-5 tiap pertanyaan
    $sql = "SELECT pertanyaan_id, nilai, COUNT(*) as jumlah
            FROM jawaban
            GROUP BY pertanyaan_id, nilai";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[$row['pertanyaan_id']][$row['nilai']] = (int)$row['jumlah'];
    }
    return $data;
}

function getAllResponden($conn, $search = '') {
    $sql = "SELECT * FROM responden";
    if (!empty($search)) {
        $searchEsc = $conn->real_escape_string($search);
        $sql .= " WHERE nama_lengkap LIKE '%$searchEsc%' OR nim LIKE '%$searchEsc%' OR kelas LIKE '%$searchEsc%' OR program_studi LIKE '%$searchEsc%'";
    }
    $sql .= " ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

function getRespondenById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM responden WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getJawabanByResponden($conn, $respondenId) {
    $stmt = $conn->prepare("SELECT j.*, p.nomor, p.teks_pertanyaan, p.aspek
                             FROM jawaban j
                             JOIN pertanyaan p ON j.pertanyaan_id = p.id
                             WHERE j.responden_id = ?
                             ORDER BY p.nomor ASC");
    $stmt->bind_param("i", $respondenId);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

function generateKesimpulan($rataPersen, $jumlahResponden) {
    $kategori = getKategori($rataPersen);
    $kesimpulan = "Berdasarkan hasil pengujian User Acceptance Testing (UAT) yang telah dilakukan terhadap $jumlahResponden responden, ";
    $kesimpulan .= "diperoleh rata-rata tingkat penerimaan pengguna sebesar " . number_format($rataPersen, 2) . "% ";
    $kesimpulan .= "yang termasuk dalam kategori \"$kategori\". ";

    if ($rataPersen >= 81) {
        $kesimpulan .= "Hal ini menunjukkan bahwa sistem sangat diterima dengan baik oleh pengguna dan layak untuk diimplementasikan secara penuh dalam kegiatan operasional.";
    } elseif ($rataPersen >= 61) {
        $kesimpulan .= "Hal ini menunjukkan bahwa sistem diterima dengan baik oleh pengguna dan layak untuk digunakan, meskipun masih terdapat beberapa aspek yang dapat ditingkatkan.";
    } elseif ($rataPersen >= 41) {
        $kesimpulan .= "Hal ini menunjukkan bahwa sistem cukup layak digunakan, namun diperlukan perbaikan pada beberapa aspek agar penerimaan pengguna dapat meningkat.";
    } elseif ($rataPersen >= 21) {
        $kesimpulan .= "Hal ini menunjukkan bahwa sistem kurang layak digunakan dan memerlukan perbaikan signifikan pada berbagai aspek sebelum dapat diimplementasikan.";
    } else {
        $kesimpulan .= "Hal ini menunjukkan bahwa sistem tidak layak digunakan dalam kondisi saat ini dan memerlukan evaluasi serta perbaikan menyeluruh.";
    }

    return $kesimpulan;
}
