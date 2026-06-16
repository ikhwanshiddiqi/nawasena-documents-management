# Nawasena - Sistem Informasi Perkara Pengadilan

Aplikasi web CodeIgniter 4 untuk manajemen dan publikasi perkara pengadilan (civil & criminal cases), berita, dan informasi pengadilan secara komprehensif.

## Fitur Utama

### Frontend (Public)

- Halaman utama dengan berita terkini
- Daftar putusan pengadilan (perkara perdata & pidana)
- Pencarian putusan berdasarkan jenis perkara
- Publikasi berita dan artikel
- Halaman profil/tentang kami
- Halaman kontak
- Kategori dan tag untuk organisasi konten

### Backend (Admin)

- Sistem login & autentikasi
- Manajemen profile admin
- Manajemen kategori & sub-kategori perkara
- CRUD perkara (perdata & pidana)
- Manajemen dokumen perkara
- Manajemen artikel/berita
- Pengaturan umum (logo, favicon, social media)
- Export data ke PDF
- Dashboard dengan chart data

## Persyaratan

- PHP 8.0 atau lebih baru
- Composer
- MySQL 5.7+ atau MariaDB
- XAMPP atau local development environment serupa

## Instalasi

1. Tempatkan project di web root (xampp/htdocs)
2. Jalankan `composer install` di folder project
3. Copy file `env` menjadi `.env`
4. Konfigurasi database di `.env`:

```env
database.default.hostname = localhost
database.default.database = nawasena
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

5. Konfigurasi `app.baseURL` di file `.env`:

```env
app.baseURL = 'http://localhost/nawasena/'
```

6. Jalankan migrasi database (jika diperlukan):

```bash
php spark migrate
```

7. Buka browser dan akses project

## Struktur Project

```
app/
  ├── Config/           - Konfigurasi aplikasi
  ├── Controllers/      - Business logic
  │   ├── AdminController.php    - Backend admin
  │   ├── AuthController.php     - Login & autentikasi
  │   ├── BlogController.php     - Frontend public
  ├── Models/           - Database models
  ├── Views/            - Template views
  │   ├── frontend/     - Tampilan public
  │   └── backend/      - Tampilan admin
  └── Libraries/        - Custom libraries (Auth, Hash)

public/
  ├── index.php         - Entry point
  ├── frontend/         - Assets frontend (css, js, images)
  └── backend/          - Assets backend
```

## Penggunaan

### Akses Frontend (Public)

- URL: `http://localhost/nawasena/`
- Berisi halaman berita, putusan, profil, dll

### Akses Backend (Admin)

- URL: `http://localhost/nawasena/admin/login`
- Login dengan kredensial admin
- Kelola semua konten dari dashboard

## Catatan Penting

- Jangan commit file `.env` ke repository
- Gunakan `php spark serve` untuk development (port 8080 default)
- Upload file media diorganisir dalam folder `public/uploads/`
- Backup database secara berkala sebelum update
