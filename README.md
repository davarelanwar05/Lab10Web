# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: class & object, class library (`Form`, `Database`), serta
kerangka aplikasi modular dengan front controller, routing whitelist, template, dan URL rewrite.
Aplikasi CRUD dari **Lab9Web** (PDO + routing `?page=`) diintegrasikan ke struktur OOP + modular ini.

| Keterangan      | Data                          |
| --------------- | ----------------------------- |
| **Nama**        | Davarel Radivan Anwar         |
| **Kelas**       | I251D                         |
| **NIM**         | 312510384                     |
| **Mata Kuliah** | Pemrograman Web               |
| **Dosen**       | Agung Nugroho, S.Kom., M.Kom. |

## Deskripsi Project

- Semua request masuk lewat `index.php` (front controller) dan diarahkan oleh router ke modul.
- Class library `Form` membangun form dinamis (text, textarea, select, radio, checkbox, password, date, email),
  mendukung atribut `required`, nilai `default`, pengisian ulang nilai, dan pesan error per field.
- Class library `Database` (MySQLi) mengelola koneksi dan operasi data dengan prepared statement.
- Modul **artikel** (CRUD baru) dan modul **user** (CRUD dari Lab9Web), plus modul home, profil, kontak, dan auth.
- Route tambah/ubah/hapus dilindungi login. Form dilindungi token CSRF.

## Kebutuhan Perangkat

- PHP 8.1+ (ekstensi `mysqli`, `mbstring`) dan Apache dengan `mod_rewrite` (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi

1. Salin folder repository ke `C:\xampp\htdocs\Lab10Web` (nama folder harus `Lab10Web`).
   Jika memakai nama folder lain, ubah `RewriteBase` di `04_tugas_integrasi_modular/.htaccess`.
2. Aktifkan `mod_rewrite` dan pastikan `AllowOverride All` untuk docroot (default XAMPP sudah aktif).
3. Jalankan Apache dan MySQL, lalu siapkan database (lihat bawah).
4. Latihan 1-3 dibuka langsung, mis. `http://localhost/Lab10Web/01_latihan1_oop/mobil.php`.
   Tugas integrasi dibuka di `http://localhost/Lab10Web/04_tugas_integrasi_modular/`.

## Konfigurasi Database

1. Import `04_tugas_integrasi_modular/database.sql` lewat phpMyAdmin (atau `mysql -u root < database.sql`).
   File ini membuat database `latihan_oop` dengan tabel `users` dan `artikel` beserta data contoh.
   (Latihan 3 memakai `03_latihan3_database/database.sql`, berisi tabel `users` saja pada database yang sama.)
2. Sesuaikan `config.php` di folder latihan/tugas yang dijalankan bila perlu (`host`, `username`, `password`, `db_name`).
3. Akun login: username `admin`, password `admin123` (disimpan sebagai hash `password_hash` di `config.php`).

## Struktur Folder

```
Lab10Web/
├── README.md
├── screenshots/                   # bukti hasil praktikum
├── 01_latihan1_oop/               # Latihan 1: class & object dasar
│   ├── mobil.php
│   ├── Mahasiswa.php
│   └── produk.php                 # pengayaan A
├── 02_latihan2_form/              # Latihan 2: class Form dinamis
│   ├── class/Form.php
│   └── form_input.php
├── 03_latihan3_database/          # Latihan 3: class Database & MySQLi
│   ├── class/Database.php
│   ├── config.php
│   ├── database.sql
│   └── test_db.php
└── 04_tugas_integrasi_modular/    # Tugas integrasi utama (CRUD modular)
    ├── .htaccess                  # URL rewrite ke index.php
    ├── config.php                 # konfigurasi database & akun admin
    ├── database.sql
    ├── index.php                  # front controller + router (whitelist)
    ├── class/                     # Form.php, Database.php
    ├── helpers/functions.php      # e(), url(), redirect(), flash, CSRF (dari Lab9Web)
    ├── module/
    │   ├── home/ profil/ kontak/ auth/
    │   ├── artikel/               # index, tambah, ubah, hapus
    │   └── user/                  # index, tambah, ubah, hapus  <- CRUD dari Lab9Web
    ├── template/                  # header, sidebar, footer, 404
    └── assets/css/style.css
```

## Daftar Route

URL berformat `/Lab10Web/04_tugas_integrasi_modular/<modul>/<halaman>`. Route di luar daftar ini menghasilkan **404**.

| Route               | Keterangan                   | Login |
| ------------------- | ---------------------------- | ----- |
| `home/index`        | Halaman utama (default)      | -     |
| `profil/index`      | Profil mahasiswa             | -     |
| `kontak/index`      | Form kontak (class Form)     | -     |
| `artikel/index`     | Daftar artikel               | -     |
| `artikel/tambah`    | Tambah artikel               | Ya    |
| `artikel/ubah?id=N` | Ubah artikel                 | Ya    |
| `artikel/hapus`     | Hapus artikel (POST + CSRF)  | Ya    |
| `user/index`        | Daftar pengguna              | -     |
| `user/tambah`       | Tambah pengguna              | Ya    |
| `user/ubah?id=N`    | Ubah pengguna                | Ya    |
| `user/hapus`        | Hapus pengguna (POST + CSRF) | Ya    |
| `auth/login`        | Login                        | -     |
| `auth/logout`       | Logout                       | -     |

Latihan 1-3 adalah file PHP biasa yang dibuka langsung, tanpa router.

## Langkah Pengujian

1. `01_latihan1_oop/mobil.php` dan `Mahasiswa.php`: object bersifat independen.
2. `02_latihan2_form/form_input.php`: semua tipe input tampil; kirim form, cek hasil ter-escape dan checkbox multi-nilai.
3. `03_latihan3_database/test_db.php`: muncul "Koneksi database berhasil", insert/delete berhasil.
4. Di folder 04: `/artikel/index` dan `/user/index` tampil tanpa login (tanpa tombol aksi).
5. Buka `/artikel/tambah` tanpa login: diarahkan ke `/auth/login`.
6. Login dengan password salah: muncul pesan error. Login `admin`/`admin123`: berhasil.
7. Artikel: tambah dengan field kosong (error tampil, input tidak hilang), tambah valid, ubah, hapus.
8. User: tambah, tambah email yang sama (pesan "Email sudah terdaftar"), ubah, hapus.
9. Uji input berisi tanda kutip dan `<script>` : tersimpan apa adanya dan tampil ter-escape.
10. Buka `/admin/rahasia`, `/artikel/index/extra`, `/module/artikel/index`: 404 / 403.
11. Logout, lalu akses `/user/tambah`: diarahkan ke login.

## Penjelasan: Mengapa Input Tidak Boleh Langsung Digabung ke SQL

Jika nilai input digabung ke string SQL, pengguna bisa menyisipkan potongan SQL (SQL injection),
misalnya `' OR 1=1 --` atau `'; DROP TABLE users; --`. Dengan prepared statement, struktur query dikirim
terpisah dari datanya sehingga nilai selalu diperlakukan sebagai data. Nama tabel/kolom tidak bisa
di-bind, jadi `Database` memvalidasinya dengan regex dan `get()` hanya menerima urutan `kolom [ASC|DESC]`.

## Perubahan dari Lab9Web

- Routing `index.php?page=user/list` diganti PATH_INFO + `.htaccess`: `/user/index`.
- Akses database dari PDO diganti class `Database` (MySQLi, prepared statement).
- Form HTML manual diganti class `Form` (token CSRF lewat `addHidden`).
- `views/` menjadi `template/` (+ sidebar), `modules/` menjadi `module/`, `config/database.php` menjadi `config.php`.
- Nama route CRUD: `list/add/edit/delete` menjadi `index/tambah/ubah/hapus`.
- Login memakai `password_verify` terhadap hash, ditambah CSRF dan `session_regenerate_id`.

## Kendala dan Solusi

| Kendala                                                                              | Solusi                                                                                               |
| ------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------- |
| Router Lab9 memakai query string `?page=`, sedangkan Praktikum 10 memakai path URL   | Memakai PATH_INFO dan aturan `RewriteRule ^(.*)$ index.php/$1` di `.htaccess`                        |
| `Cannot modify header information` saat `redirect` dipanggil setelah template dimuat | `ob_start()` di `index.php` dan fungsi `redirect()` yang membersihkan buffer sebelum mengirim header |
| Email duplikat menyebabkan error database (kolom `UNIQUE`)                           | Menangkap `mysqli_sql_exception` kode 1062 dan menampilkan pesan pada field email                    |
| URL/CSS rusak jika nama folder berbeda                                               | `BASE_URL` dihitung otomatis dari `SCRIPT_NAME`; `RewriteBase` disesuaikan dengan lokasi folder 04   |
| Password admin tertulis polos di kode Lab9                                           | Disimpan sebagai hash di `config.php`, diverifikasi dengan `password_verify`                         |
