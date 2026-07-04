<?php
/**
 * Konfigurasi Koneksi Database
 * UAT Kuesioner System
 *
 * Mendukung 2 cara konfigurasi:
 * 1. ENVIRONMENT VARIABLES (untuk Railway / hosting berbasis Docker)
 *    Railway otomatis menyediakan variabel: MYSQLHOST, MYSQLUSER,
 *    MYSQLPASSWORD, MYSQLDATABASE, MYSQLPORT saat kamu menambahkan
 *    plugin MySQL di project Railway. Tidak perlu edit file ini.
 *
 * 2. HARDCODE (untuk XAMPP lokal / InfinityFree / shared hosting)
 *    Jika environment variable tidak ditemukan, sistem otomatis
 *    memakai nilai default di bawah. Edit sesuai kebutuhan hosting-mu.
 *    - XAMPP: host 'localhost', user 'root', password kosong
 *    - InfinityFree: host 'sqlXXX.infinityfree.com', dst (lihat README)
 */

define('DB_HOST', getenv('MYSQLHOST') ?: 'localhost');
define('DB_USER', getenv('MYSQLUSER') ?: 'root');
define('DB_PASS', getenv('MYSQLPASSWORD') ?: '');
define('DB_NAME', getenv('MYSQLDATABASE') ?: 'uat_kuesioner');
define('DB_PORT', getenv('MYSQLPORT') ?: '3306');

function getConnection() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT);
        if ($conn->connect_error) {
            die("Koneksi database gagal: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
    }
    return $conn;
}
