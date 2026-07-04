-- ============================================================
-- DATABASE: uat_kuesioner
-- Sistem Kuesioner User Acceptance Testing (UAT) - Skala Likert
-- ============================================================
-- CATATAN UNTUK HOSTING SHARED (InfinityFree, dsb):
-- Baris CREATE DATABASE/USE di bawah ini SENGAJA dihapus dari versi ini
-- karena hosting shared biasanya tidak izinkan membuat database lewat query.
-- Buat database terlebih dahulu lewat cPanel/Control Panel hosting,
-- lalu pilih database tersebut di phpMyAdmin sebelum menjalankan file ini.
-- ============================================================

-- ------------------------------------------------------------
-- Tabel: admin
-- ------------------------------------------------------------
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- PENTING: Akun admin default TIDAK dibuat lewat file SQL ini,
-- karena hash password bcrypt harus digenerate langsung oleh PHP agar valid.
-- Setelah import database.sql ini, buka file install.php SATU KALI di browser
-- (contoh: http://localhost/uat_kuesioner/install.php) untuk membuat akun admin:
--   Username : admin
--   Password : admin123
-- Setelah berhasil, HAPUS file install.php dari server untuk keamanan.

-- ------------------------------------------------------------
-- Tabel: pertanyaan
-- ------------------------------------------------------------
CREATE TABLE pertanyaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor INT NOT NULL,
    aspek VARCHAR(100) NOT NULL,
    teks_pertanyaan TEXT NOT NULL,
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO pertanyaan (nomor, aspek, teks_pertanyaan) VALUES
(1, 'Fungsionalitas', 'Sistem dapat berjalan sesuai dengan kebutuhan pengguna.'),
(2, 'Fungsionalitas', 'Fitur yang tersedia pada sistem dapat digunakan dengan baik.'),
(3, 'Fungsionalitas', 'Sistem mampu menghasilkan informasi yang sesuai dengan kebutuhan.'),
(4, 'Fungsionalitas', 'Proses input, proses, dan output sistem berjalan dengan baik.'),
(5, 'Kemudahan Penggunaan', 'Sistem mudah dipelajari oleh pengguna baru.'),
(6, 'Kemudahan Penggunaan', 'Menu dan navigasi pada sistem mudah dipahami.'),
(7, 'Kemudahan Penggunaan', 'Pengguna tidak mengalami kesulitan saat mengoperasikan sistem.'),
(8, 'Kemudahan Penggunaan', 'Sistem membantu pengguna menyelesaikan pekerjaan dengan lebih cepat.'),
(9, 'Tampilan/Antarmuka', 'Tampilan antarmuka sistem menarik dan rapi.'),
(10, 'Tampilan/Antarmuka', 'Warna, huruf, ikon, dan tata letak sistem nyaman dilihat.'),
(11, 'Tampilan/Antarmuka', 'Informasi yang ditampilkan pada sistem mudah dibaca dan dipahami.'),
(12, 'Manfaat', 'Sistem memberikan manfaat dalam mendukung aktivitas pengguna.'),
(13, 'Manfaat', 'Sistem mempermudah proses pengolahan data atau informasi.'),
(14, 'Manfaat', 'Sistem layak digunakan dalam kegiatan operasional.'),
(15, 'Kepuasan Keseluruhan', 'Secara keseluruhan, saya puas menggunakan sistem ini.');

-- ------------------------------------------------------------
-- Tabel: responden
-- ------------------------------------------------------------
CREATE TABLE responden (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(150) NOT NULL,
    nim VARCHAR(50) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    program_studi VARCHAR(100) NOT NULL,
    total_skor INT DEFAULT 0,
    skor_ideal INT DEFAULT 0,
    persentase DECIMAL(5,2) DEFAULT 0,
    kategori VARCHAR(30) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: jawaban
-- ------------------------------------------------------------
CREATE TABLE jawaban (
    id INT AUTO_INCREMENT PRIMARY KEY,
    responden_id INT NOT NULL,
    pertanyaan_id INT NOT NULL,
    nilai TINYINT NOT NULL CHECK (nilai BETWEEN 1 AND 5),
    FOREIGN KEY (responden_id) REFERENCES responden(id) ON DELETE CASCADE,
    FOREIGN KEY (pertanyaan_id) REFERENCES pertanyaan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Index tambahan untuk performa
-- ------------------------------------------------------------
CREATE INDEX idx_jawaban_responden ON jawaban(responden_id);
CREATE INDEX idx_jawaban_pertanyaan ON jawaban(pertanyaan_id);
