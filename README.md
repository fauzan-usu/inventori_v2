# SIMBADA — Sistem Informasi Manajemen Barang Daerah

**Versi:** 1.0.0 | **PHP:** 8.x | **Database:** MySQL 8.x | **Framework:** Native MVC

> Aplikasi inventaris aset pemerintah daerah skala enterprise, dirancang untuk Pemerintah Daerah, Dinas, Kecamatan, Kelurahan, Kampus Negeri, Rumah Sakit Pemerintah, dan seluruh instansi pemerintahan di Indonesia.

---

## Daftar Isi

1. [Fitur Utama](#fitur-utama)
2. [Persyaratan Sistem](#persyaratan-sistem)
3. [Instalasi di XAMPP](#instalasi-di-xampp)
4. [Konfigurasi Database](#konfigurasi-database)
5. [Akun Default](#akun-default)
6. [Struktur Folder](#struktur-folder)
7. [Modul Sistem](#modul-sistem)
8. [Role dan Hak Akses](#role-dan-hak-akses)
9. [REST API](#rest-api)
10. [Keamanan](#keamanan)
11. [Backup & Restore](#backup--restore)
12. [Deployment ke VPS](#deployment-ke-vps)
13. [Troubleshooting](#troubleshooting)

---

## Fitur Utama

SIMBADA menyediakan seperangkat fitur yang mencakup seluruh siklus hidup aset pemerintah, mulai dari pengadaan hingga penghapusan.

**Manajemen Aset** mencakup pendataan aset lengkap sesuai Permendagri 108/2016, termasuk kode barang, nomor register otomatis, merk, tipe, nomor seri, spesifikasi teknis, nilai perolehan, penyusutan garis lurus, dan upload foto serta dokumen pendukung. Sistem mendukung pengelolaan foto majemuk dan berbagai jenis dokumen (BAST, SPK, BPKB, STNK, sertifikat).

**Workflow Lengkap** meliputi mutasi aset antar ruangan, gedung, dan OPD; peminjaman dengan sistem approval berlevel; pengembalian dengan pencatatan kondisi; penghapusan aset dengan dasar hukum SK; serta stock opname fisik untuk rekonsiliasi data sistem dengan kondisi lapangan.

**Dashboard dan Laporan** menampilkan statistik real-time, grafik trend pengadaan 5 tahun, distribusi kondisi aset, dan laporan yang dapat diekspor ke CSV/Excel untuk delapan jenis laporan berbeda.

**Keamanan Enterprise** mencakup CSRF protection, XSS prevention melalui output escaping, SQL injection prevention via PDO prepared statements, password hashing bcrypt dengan cost factor 12, session security dengan regenerasi ID, activity logging lengkap, dan audit trail berbasis trigger database.

---

## Persyaratan Sistem

| Komponen | Minimum | Direkomendasikan |
|----------|---------|-----------------|
| PHP | 8.1 | 8.3 |
| MySQL | 8.0 | 8.0+ |
| Web Server | Apache 2.4 | Apache 2.4 / Nginx |
| RAM | 512 MB | 2 GB+ |
| Storage | 2 GB | 10 GB+ |
| PHP Extensions | PDO, PDO_MySQL, GD, fileinfo, mbstring, json, openssl | Semua extension PHP standar |

**Ekstensi PHP yang wajib aktif:** `pdo`, `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `json`, `openssl`, `curl`, `zip`

---

## Instalasi di XAMPP

### Langkah 1: Persiapan XAMPP

Unduh dan pasang XAMPP versi terbaru dari [apachefriends.org](https://www.apachefriends.org). Setelah terpasang, aktifkan modul Apache dan MySQL melalui XAMPP Control Panel. Pastikan kedua layanan berstatus "Running" (warna hijau).

### Langkah 2: Salin File Proyek

Salin seluruh folder `simbada` ke direktori `C:\xampp\htdocs\` (Windows) atau `/opt/lampp/htdocs/` (Linux). Struktur akhirnya menjadi `htdocs/simbada/`.

### Langkah 3: Aktifkan mod_rewrite Apache

Buka file `C:\xampp\apache\conf\httpd.conf`, cari baris `#LoadModule rewrite_module modules/mod_rewrite.so`, dan hapus tanda `#` di awalnya. Kemudian cari blok `<Directory "C:/xampp/htdocs">` dan ubah `AllowOverride None` menjadi `AllowOverride All`. Simpan file dan restart Apache.

### Langkah 4: Konfigurasi File

Salin `.env.example` menjadi `.env` dan sesuaikan nilai-nilainya, terutama parameter database. Buka `config/config.php` dan pastikan konstanta `BASE_URL` mengarah ke `http://localhost/simbada/`.

### Langkah 5: Import Database

Buka phpMyAdmin melalui `http://localhost/phpmyadmin`. Klik tab **Import**, pilih file `database/simbada_complete.sql`, dan klik **Go**. Proses ini akan membuat database `simbada_db` beserta seluruh tabel, view, trigger, stored procedure, dan data dummy secara otomatis.

### Langkah 6: Tes Akses

Buka browser dan navigasikan ke `http://localhost/simbada`. Anda seharusnya melihat halaman login SIMBADA. Jika muncul error 404, pastikan mod_rewrite sudah aktif dan file `.htaccess` berada di folder root proyek.

---

## Konfigurasi Database

File konfigurasi database berada di `config/config.php`. Parameter yang perlu disesuaikan adalah:

```php
define('DB_HOST',  'localhost');   // Host MySQL
define('DB_PORT',  '3306');        // Port MySQL
define('DB_NAME',  'simbada_db');  // Nama database
define('DB_USER',  'root');        // Username MySQL
define('DB_PASS',  '');            // Password MySQL (kosong untuk XAMPP default)
```

Jika menggunakan file `.env`, nilai-nilai ini akan dibaca secara otomatis melalui `getenv()`.

### Membuat User MySQL Khusus (Direkomendasikan untuk Production)

Jalankan perintah berikut di phpMyAdmin atau MySQL CLI untuk membuat user dengan hak akses terbatas:

```sql
CREATE USER 'simbada_user'@'localhost' IDENTIFIED BY 'password_kuat_anda';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, 
      EXECUTE, CREATE VIEW, SHOW VIEW, TRIGGER
ON simbada_db.* TO 'simbada_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## Akun Default

Semua akun demo menggunakan password: **`Admin@1234`**

| Username | Role | Deskripsi |
|----------|------|-----------|
| `superadmin` | Super Admin | Akses penuh, lintas semua OPD |
| `admin.bkad` | Admin OPD | Admin BKAD, kelola aset OPD sendiri |
| `operator.diknas` | Operator Barang | Input dan update data aset |
| `auditor.01` | Auditor | Akses baca dan audit, tidak bisa ubah data |
| `pimpinan.bkad` | Pimpinan | Approval dan akses laporan |
| `pegawai.01` | Pegawai | Lihat aset dan ajukan peminjaman |

**Penting:** Segera ubah semua password default sebelum sistem digunakan di lingkungan produksi.

---

## Struktur Folder

```
simbada/
├── assets/                  # Aset frontend statis
│   ├── css/
│   │   └── simbada.css      # Design system utama
│   ├── js/
│   │   └── simbada.js       # JavaScript inti
│   └── img/                 # Logo, ikon, gambar statis
│
├── config/
│   ├── config.php           # Konfigurasi aplikasi & konstanta
│   └── database.php         # Kelas Database PDO Singleton
│
├── controllers/             # Business logic per modul
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── AssetController.php
│   ├── CategoryController.php
│   ├── BorrowingController.php
│   ├── MutationController.php
│   ├── DisposalController.php
│   ├── ReportController.php
│   ├── UserController.php
│   ├── AuditController.php
│   └── SettingController.php
│
├── database/
│   ├── simbada_complete.sql # SQL lengkap: tabel, view, trigger, seeder
│   ├── migrations/          # File migrasi per versi (opsional)
│   └── seeders/             # Seeder data terpisah
│
├── helpers/
│   ├── functions.php        # Fungsi utilitas umum
│   └── security.php         # Fungsi keamanan & autentikasi
│
├── logs/                    # Log PHP error dan aktivitas
│
├── middleware/              # Middleware (rate limiting, dll.)
│
├── models/                  # Model aktif (opsional, saat ini via Database class)
│
├── public/
│   ├── index.php            # Front controller (entry point)
│   └── manifest.json        # PWA manifest
│
├── uploads/                 # File upload (foto aset, dokumen)
│   ├── assets/photos/
│   ├── assets/documents/
│   └── temp/
│
├── views/                   # Template HTML (PHP)
│   ├── assets/
│   ├── auth/
│   ├── borrowings/
│   ├── categories/
│   ├── dashboard/
│   ├── errors/
│   ├── partials/            # Komponen reusable (head, sidebar, topbar, footer)
│   └── reports/
│
├── .env.example             # Template konfigurasi environment
├── .htaccess                # Konfigurasi Apache (mod_rewrite, keamanan)
└── README.md                # Dokumentasi ini
```

---

## Modul Sistem

### Dashboard
Halaman utama yang menampilkan ringkasan statistik: total aset, nilai perolehan, nilai buku, aset dipinjam, aset rusak, trend pengadaan 5 tahun (grafik batang + garis), distribusi kondisi aset (grafik donat), distribusi per kategori (progress bar), timeline aktivitas terbaru, dan notifikasi sistem.

### Manajemen Aset (CRUD)
Pendataan aset lengkap dengan dukungan 30+ field, upload foto majemuk, upload dokumen pendukung, QR code label, nomor register otomatis, dan sistem approval dua langkah. Mendukung filter multidimensi, pencarian teks, pagination server-side, dan export CSV.

### Peminjaman
Alur peminjaman dari pengajuan oleh pegawai → approval oleh admin/pimpinan → peminjaman aktif → pengembalian dengan verifikasi kondisi. Sistem otomatis mendeteksi dan menandai peminjaman yang terlambat, serta mengirim notifikasi ke peminjam.

### Mutasi
Pengelolaan perpindahan aset antar ruangan (dalam gedung sama), antar gedung (dalam OPD sama), antar OPD, serta hibah masuk dan keluar. Setiap mutasi memerlukan approval dan menghasilkan riwayat perpindahan yang tersimpan permanen.

### Penghapusan
Proses penghapusan aset formal sesuai regulasi: pengajuan dengan alasan dan nilai sisa → upload SK penghapusan → approval pimpinan → eksekusi (soft delete dengan audit trail lengkap).

### Stock Opname
Modul inventarisasi fisik periodik: buat sesi opname → assign petugas ke ruangan → checklist fisik per aset → rekonsiliasi antara data sistem dan kondisi lapangan → laporan hasil opname.

### Laporan
Delapan jenis laporan: per kategori, per kondisi, per ruangan, per tahun, peminjaman, mutasi, penghapusan, dan audit. Semua laporan dapat diekspor ke CSV/Excel dan dicetak langsung dari browser.

---

## Role dan Hak Akses

Sistem menggunakan RBAC (Role-Based Access Control) yang dikonfigurasi melalui tabel `roles`, `permissions`, dan `role_permissions`.

**Super Admin** memiliki seluruh hak akses tanpa pembatasan OPD. Ini adalah satu-satunya role yang dapat mengelola OPD, role, permission, dan pengaturan sistem global.

**Admin OPD** mengelola seluruh data dalam lingkup OPD-nya sendiri, termasuk semua CRUD aset, persetujuan peminjaman dan mutasi, serta kelola pengguna di OPD tersebut.

**Operator Barang** bertanggung jawab atas input dan pembaruan data aset sehari-hari, termasuk tambah aset, edit, upload foto/dokumen, input peminjaman dan pengembalian. Operator tidak dapat menyetujui pengajuan.

**Auditor** memiliki hak baca penuh terhadap semua data dan laporan, serta dapat membuat laporan audit resmi. Auditor tidak dapat mengubah data apapun.

**Pimpinan** memiliki akses laporan lengkap dan hak approval untuk peminjaman, mutasi, dan penghapusan. Pimpinan tidak dapat input data operasional.

**Pegawai** hanya dapat melihat daftar aset dan mengajukan peminjaman untuk aset yang statusnya aktif. Pegawai tidak dapat melihat data keuangan atau laporan.

---

## REST API

SIMBADA menyediakan endpoint API sederhana untuk integrasi dengan sistem eksternal. Semua request API menggunakan JSON dan memerlukan autentikasi via API token.

### Autentikasi API

```http
POST /simbada/api/auth/token
Content-Type: application/json

{
  "username": "superadmin",
  "password": "Admin@1234"
}
```

Response:
```json
{
  "success": true,
  "data": {
    "token": "eyJhbGciOiJIUzI1NiJ9...",
    "expires_at": "2026-06-03 08:00:00"
  }
}
```

### Endpoint Tersedia

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/v1/assets` | Daftar aset (dengan filter & pagination) |
| GET | `/api/v1/assets/{id}` | Detail aset berdasarkan ID |
| POST | `/api/v1/assets` | Tambah aset baru |
| PUT | `/api/v1/assets/{id}` | Update aset |
| GET | `/api/v1/categories` | Daftar kategori |
| GET | `/api/v1/borrowings` | Daftar peminjaman |
| GET | `/api/v1/stats/summary` | Statistik ringkasan |
| GET | `/api/v1/public-stats` | Statistik publik (tanpa auth) |

### Contoh Request

```bash
# Ambil daftar aset
curl -H "Authorization: Bearer TOKEN_ANDA" \
     "http://localhost/simbada/api/v1/assets?page=1&limit=10"

# Statistik ringkasan
curl -H "Authorization: Bearer TOKEN_ANDA" \
     "http://localhost/simbada/api/v1/stats/summary"
```

---

## Keamanan

### CSRF Protection
Setiap form POST menyertakan token CSRF tersembunyi yang divalidasi di server. Token diregenerasi setelah setiap penggunaan (Double Submit Pattern).

### XSS Prevention
Semua output ke HTML melewati fungsi `e()` yang memanggil `htmlspecialchars()` dengan flag `ENT_QUOTES | ENT_HTML5`. Template tidak pernah menggunakan `echo` langsung tanpa sanitasi.

### SQL Injection Prevention
Seluruh query database menggunakan PDO prepared statements. Tidak ada interpolasi string langsung ke query SQL di seluruh codebase.

### Password Security
Password di-hash menggunakan bcrypt dengan cost factor 12. Sistem otomatis melakukan rehash jika cost factor berubah. Akun dikunci otomatis setelah 5 kali gagal login (durasi kunci: 30 menit).

### Session Security
Session menggunakan cookie HttpOnly + SameSite=Strict. Session ID diregenerasi setiap 30 menit dan setiap kali login untuk mencegah session fixation. Session otomatis berakhir setelah 120 menit tidak aktif.

### Activity Logging
Setiap aksi pengguna (login, logout, CRUD, export) dicatat ke tabel `activity_logs` beserta timestamp, IP address, user agent, dan URL. Perubahan data aset dicatat otomatis via database trigger ke tabel `asset_history`.

---

## Backup & Restore

### Backup Manual via phpMyAdmin
Buka phpMyAdmin → pilih database `simbada_db` → klik tab **Export** → pilih format SQL → centang "Add DROP TABLE" → klik **Go**. File SQL akan terunduh ke komputer Anda.

### Backup via Command Line

```bash
# Backup lengkap
mysqldump -u root -p simbada_db > backup_simbada_$(date +%Y%m%d_%H%M%S).sql

# Backup terkompresi
mysqldump -u root -p simbada_db | gzip > backup_simbada_$(date +%Y%m%d).sql.gz
```

### Restore Database

```bash
# Restore dari file SQL
mysql -u root -p simbada_db < backup_simbada_20260602.sql

# Restore dari file terkompresi
gunzip < backup_simbada_20260602.sql.gz | mysql -u root -p simbada_db
```

### Backup Otomatis (Linux/VPS)
Tambahkan cron job berikut untuk backup harian otomatis:

```bash
# Edit crontab
crontab -e

# Tambahkan baris ini (backup setiap hari pukul 02:00)
0 2 * * * mysqldump -u simbada_user -p'password' simbada_db | gzip > /var/backups/simbada/simbada_$(date +\%Y\%m\%d).sql.gz

# Hapus backup lebih dari 30 hari
0 3 * * * find /var/backups/simbada/ -name "*.sql.gz" -mtime +30 -delete
```

---

## Deployment ke VPS Linux

### Prasyarat
Server Ubuntu 22.04/24.04 dengan Apache, PHP 8.2+, MySQL 8.0+.

### Langkah Instalasi

```bash
# 1. Update sistem
sudo apt update && sudo apt upgrade -y

# 2. Pasang LAMP Stack
sudo apt install apache2 mysql-server php8.2 php8.2-mysql \
     php8.2-mbstring php8.2-gd php8.2-curl php8.2-zip \
     php8.2-fileinfo libapache2-mod-php8.2 -y

# 3. Aktifkan mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2

# 4. Salin file proyek
sudo cp -r simbada/ /var/www/html/
sudo chown -R www-data:www-data /var/www/html/simbada/
sudo chmod -R 755 /var/www/html/simbada/
sudo chmod -R 775 /var/www/html/simbada/uploads/
sudo chmod -R 775 /var/www/html/simbada/logs/

# 5. Konfigurasi Apache Virtual Host
sudo nano /etc/apache2/sites-available/simbada.conf
```

Isi file konfigurasi Virtual Host:

```apache
<VirtualHost *:80>
    ServerName simbada.instansi.go.id
    DocumentRoot /var/www/html/simbada

    <Directory /var/www/html/simbada>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/simbada_error.log
    CustomLog ${APACHE_LOG_DIR}/simbada_access.log combined
</VirtualHost>
```

```bash
# 6. Aktifkan site
sudo a2ensite simbada.conf
sudo systemctl reload apache2

# 7. Import database
mysql -u root -p < /var/www/html/simbada/database/simbada_complete.sql

# 8. Konfigurasi .env
cp /var/www/html/simbada/.env.example /var/www/html/simbada/.env
nano /var/www/html/simbada/.env
```

---

## Troubleshooting

### Error 404 pada Semua Halaman
Pastikan mod_rewrite Apache sudah aktif (`sudo a2enmod rewrite`), `AllowOverride All` sudah diset pada direktori aplikasi, dan file `.htaccess` ada di root folder proyek.

### Error "Koneksi Database Gagal"
Periksa apakah layanan MySQL berjalan. Verifikasi kredensial di `config/config.php` atau file `.env`. Pastikan database `simbada_db` sudah diimport dan user MySQL memiliki hak akses yang cukup.

### Upload File Gagal
Periksa izin folder `uploads/` (minimal 755, idealnya 775 dengan owner www-data). Pastikan `upload_max_filesize` dan `post_max_size` di `php.ini` cukup besar (minimal 10M). Konfirmasi ekstensi `fileinfo` PHP sudah aktif.

### Halaman Tidak Tampil Benar (CSS/JS Tidak Termuat)
Pastikan nilai `BASE_URL` di `config/config.php` sudah tepat dan sesuai dengan URL akses aplikasi. Bersihkan cache browser dengan Ctrl+Shift+R.

### Session Tiba-tiba Berakhir
Periksa pengaturan `session.gc_maxlifetime` di `php.ini`. Pastikan folder `session.save_path` dapat ditulis oleh PHP. Pada hosting shared, pertimbangkan menggunakan session berbasis database.

### Error "Token CSRF Tidak Valid"
Biasanya terjadi saat session berakhir di tengah pengisian form. Muat ulang halaman dan coba lagi. Jika masalah berlanjut, periksa apakah ada proxy atau load balancer yang mengubah cookie.

---

## Lisensi dan Kontribusi

SIMBADA dikembangkan sebagai sistem open-source untuk mendukung digitalisasi tata kelola aset pemerintah Indonesia. Penggunaan, modifikasi, dan distribusi diperbolehkan dengan menyebutkan kredit pengembang asal.

Untuk laporan bug, permintaan fitur, atau kontribusi kode, silakan buat issue atau pull request melalui repositori resmi.

---

*Dokumentasi ini terakhir diperbarui pada Juni 2026. Versi terbaru dokumentasi selalu tersedia di repositori proyek.*
