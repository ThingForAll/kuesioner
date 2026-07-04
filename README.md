# Sistem Kuesioner UAT (User Acceptance Testing) — Skala Likert

Website kuesioner UAT profesional dengan PHP 8+, MySQL, Bootstrap 5, Chart.js,
PhpSpreadsheet (export Excel), dan Dompdf (export PDF).

## 📁 Struktur Project

```
uat_kuesioner/
├── admin/
│   ├── dashboard.php
│   ├── responden.php
│   ├── responden_detail.php
│   ├── pertanyaan.php
│   ├── statistik.php
│   └── logout.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/ (taruh logo.png di sini untuk PDF)
├── config/
│   ├── config.php
│   ├── database.php
│   └── .htaccess
├── includes/
│   ├── functions.php
│   ├── header_public.php
│   ├── footer_public.php
│   ├── header_admin.php
│   ├── footer_admin.php
│   └── .htaccess
├── export/
│   ├── export_excel.php
│   └── export_pdf.php
├── index.php              (form identitas responden)
├── kuesioner.php           (halaman pertanyaan Likert)
├── submit_kuesioner.php    (proses simpan jawaban)
├── terima_kasih.php
├── login.php               (login admin)
├── install.php             (buat akun admin pertama kali)
├── database.sql
├── composer.json
└── README.md
```

## 🚀 Langkah Instalasi di XAMPP

### 1. Salin Project
Salin seluruh folder project ini ke:
```
C:\xampp\htdocs\uat_kuesioner\
```

### 2. Buat Database
1. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`.
3. Buat database baru (atau langsung import — database akan dibuat otomatis
   karena file SQL memakai `CREATE DATABASE IF NOT EXISTS`).
4. Import file `database.sql` melalui tab **Import** di phpMyAdmin.

### 3. Buat Akun Admin
Karena hash password harus digenerate langsung oleh PHP (`password_hash()`)
agar valid, buka di browser:
```
http://localhost/uat_kuesioner/install.php
```
Ini akan otomatis membuat akun admin:
- **Username:** `admin`
- **Password:** `admin123`

**⚠️ PENTING:** Setelah berhasil, **hapus file `install.php`** dari server untuk keamanan.

### 4. Install Library PHP (Composer)
Buka terminal/CMD di folder project, lalu jalankan:
```bash
composer require phpoffice/phpspreadsheet
composer require dompdf/dompdf
```
Jika belum punya Composer, download di https://getcomposer.org/

Jika Composer belum diinstall, fitur **Export Excel** dan **Export PDF**
akan menampilkan pesan instruksi instalasi secara otomatis (tidak error fatal).

### 5. Konfigurasi Database (Opsional)
Jika username/password MySQL Anda berbeda dari default XAMPP, edit:
```
config/database.php
```

### 6. Jalankan Aplikasi
- **Halaman Responden (isi kuesioner):**
  `http://localhost/uat_kuesioner/index.php`
- **Halaman Login Admin:**
  `http://localhost/uat_kuesioner/login.php`

### 7. (Opsional) Logo Kampus untuk PDF
Taruh file logo dengan nama `logo.png` di folder:
```
assets/images/logo.png
```
Logo ini akan otomatis muncul di laporan PDF.

## 🎨 Fitur Utama

- ✅ Form identitas responden wajib (Nama, NIM, Kelas, Prodi)
- ✅ 15 pertanyaan Skala Likert (1-5) dengan radio button
- ✅ Progress bar pengisian kuesioner real-time
- ✅ Perhitungan otomatis: Total Skor, Persentase, Kategori Kelayakan
- ✅ Dashboard admin: statistik, grafik batang & pie (Chart.js)
- ✅ Manajemen Responden (lihat detail, hapus)
- ✅ Manajemen Pertanyaan (CRUD lengkap, aktif/nonaktif)
- ✅ Export Excel (.xlsx) lengkap dengan seluruh kolom jawaban
- ✅ Export PDF laporan lengkap dengan kesimpulan otomatis
- ✅ Dark Mode (tersimpan di localStorage)
- ✅ Toast Notification & Loading Overlay
- ✅ Fully Responsive (mobile & desktop), bottom navigation untuk mobile
- ✅ Tema hijau-putih ala Google Form

## 📊 Rumus Perhitungan

```
Skor Ideal = Jumlah Pertanyaan × 5
Persentase = (Total Skor / Skor Ideal) × 100

Kategori:
81–100  = Sangat Layak
61–80   = Layak
41–60   = Cukup Layak
21–40   = Kurang Layak
0–20    = Tidak Layak
```

## 🔒 Keamanan

- Password admin di-hash dengan bcrypt (`password_hash`)
- Query database menggunakan prepared statements (anti SQL Injection)
- Input di-sanitize dengan `htmlspecialchars`
- Folder `config/` dan `includes/` diproteksi `.htaccess`
- Session-based authentication untuk area admin

## 🛠️ Requirement

- PHP >= 8.0
- MySQL >= 5.7 / MariaDB
- Apache (XAMPP)
- Composer (untuk fitur export Excel & PDF)
- Ekstensi PHP: `mysqli`, `gd`, `mbstring` (biasanya sudah aktif default di XAMPP)

## 🚂 Deploy ke Railway (PHP + MySQL, Gratis & Cepat)

Railway mendukung PHP native lewat Docker dan menyediakan MySQL sebagai
plugin dalam satu project — jauh lebih stabil dan cepat dibanding
shared hosting gratis seperti InfinityFree.

### Langkah-langkah:

1. **Buat akun** di https://railway.app (bisa login pakai GitHub)

2. **Push project ini ke GitHub**
   ```bash
   git init
   git add .
   git commit -m "Initial commit - UAT Kuesioner"
   git remote add origin https://github.com/username/uat-kuesioner.git
   git push -u origin main
   ```

3. **Buat project baru di Railway**
   - Klik **New Project** → **Deploy from GitHub repo**
   - Pilih repository yang barusan di-push
   - Railway otomatis mendeteksi `Dockerfile` dan mulai build

4. **Tambahkan MySQL**
   - Di dalam project yang sama, klik **New** → **Database** → **Add MySQL**
   - Railway otomatis membuat variabel: `MYSQLHOST`, `MYSQLUSER`,
     `MYSQLPASSWORD`, `MYSQLDATABASE`, `MYSQLPORT`
   - File `config/database.php` sudah dikonfigurasi untuk otomatis
     membaca variabel ini — **tidak perlu edit apapun**

5. **Import database.sql ke MySQL Railway**
   - Klik service MySQL yang baru dibuat → tab **Data** atau **Connect**
   - Gunakan tombol **Query** di Railway, atau connect lewat MySQL client
     (contoh: DBeaver, TablePlus, atau `mysql` CLI) dengan kredensial
     yang tertera di tab **Variables**
   - Jalankan isi file `database.sql`

6. **Generate domain publik**
   - Di service PHP (bukan MySQL), buka tab **Settings** → **Networking**
   - Klik **Generate Domain** → Railway kasih URL seperti
     `https://uat-kuesioner-production.up.railway.app`

7. **Jalankan install.php**
   - Buka `https://domainmu.up.railway.app/install.php`
   - Ini membuat akun admin (`admin` / `admin123`)
   - Setelah sukses, hapus file `install.php`, commit & push ulang
     supaya Railway redeploy tanpa file itu

8. **Selesai!** Akses:
   - Kuesioner: `https://domainmu.up.railway.app/index.php`
   - Admin: `https://domainmu.up.railway.app/login.php`

### Catatan Railway
- Free tier Railway punya limit jam pemakaian per bulan (cek halaman
  pricing terbaru mereka), tapi jauh lebih stabil dan cepat daripada
  shared hosting gratis biasa.
- `Dockerfile` sudah termasuk `composer install` otomatis saat build,
  jadi PhpSpreadsheet & Dompdf langsung aktif tanpa langkah tambahan.
- Session PHP (`session_start()`) aman dipakai selama project hanya
  jalan di 1 instance (default Railway), yang cukup untuk skala tugas
  kuliah/kecil seperti ini.

## 📝 Catatan Custom Domain/Path

Jika project diletakkan bukan di root `htdocs` langsung (misal di subfolder
lain), tidak perlu ubah apapun karena semua path menggunakan relative path.
