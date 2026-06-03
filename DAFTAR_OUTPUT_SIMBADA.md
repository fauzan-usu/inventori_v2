# SIMBADA — Daftar Output yang Dihasilkan

## Source Code
- **SIMBADA_SourceCode_v1.0.zip** — Seluruh source code PHP, CSS, JS, views, controllers, helpers, config

## Database
- **simbada_complete.sql** — SQL lengkap: 22 tabel, 5 view, 5 trigger, 3 stored procedure, data dummy

## Buku Panduan Pengguna (6 role)
- **Panduan_SIMBADA_SuperAdmin.docx** — Super Admin (akses penuh lintas OPD)
- **Panduan_SIMBADA_AdminOPD.docx** — Admin OPD (kelola aset OPD sendiri)
- **Panduan_SIMBADA_OperatorBarang.docx** — Operator Barang (input & update data)
- **Panduan_SIMBADA_Auditor.docx** — Auditor (baca & audit data)
- **Panduan_SIMBADA_Pimpinan.docx** — Pimpinan (approval & laporan)
- **Panduan_SIMBADA_Pegawai.docx** — Pegawai (lihat aset & ajukan peminjaman)

## Struktur Source Code

```
simbada/
├── assets/css/simbada.css          # Design system enterprise
├── assets/js/simbada.js            # JavaScript inti (sidebar, dark mode, AJAX)
├── config/config.php               # Konfigurasi aplikasi & konstanta
├── config/database.php             # Database PDO Singleton
├── controllers/                    # 10 controller (Auth, Dashboard, Asset, dll.)
├── helpers/functions.php           # Utilitas: format, upload, log, notifikasi
├── helpers/security.php            # CSRF, XSS, autentikasi, session
├── views/auth/login.php            # Halaman login enterprise
├── views/dashboard/index.php       # Dashboard dengan Chart.js
├── views/assets/index.php          # Daftar aset dengan filter & pagination
├── views/assets/form.php           # Form tambah/edit aset
├── views/categories/index.php      # CRUD kategori (modal AJAX)
├── views/borrowings/index.php      # Manajemen peminjaman
├── views/reports/index.php         # Menu laporan
├── views/reports/by-category.php   # Laporan per kategori + chart
├── views/reports/borrowing.php     # Laporan peminjaman
├── views/users/index.php           # Manajemen pengguna
├── views/partials/                 # sidebar, topbar, head, footer
├── views/errors/                   # 403, 404
├── database/simbada_complete.sql   # SQL lengkap
├── public/index.php                # Front controller
├── .htaccess                       # Apache mod_rewrite + security headers
├── .env.example                    # Template konfigurasi environment
└── README.md                       # Dokumentasi lengkap

```

## Akun Default (Password: Admin@1234)
| Username | Role |
|----------|------|
| superadmin | Super Admin |
| admin.bkad | Admin OPD |
| operator.diknas | Operator Barang |
| auditor.01 | Auditor |
| pimpinan.bkad | Pimpinan |
| pegawai.01 | Pegawai |
