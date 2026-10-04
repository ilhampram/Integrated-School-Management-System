# Integrated School Management System

Aplikasi manajemen sekolah berbasis Laravel untuk mengelola data akademik, jadwal, materi, tugas, presensi, dan nilai.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL 8+ atau MariaDB (di Laragon bisa dikelola melalui phpMyAdmin)

## Instalasi Lokal

### 1. Clone repository

Ganti `<nama-repository>` dengan nama repository GitHub yang dibuat.

```bash
git clone https://github.com/ilhampram/<nama-repository>.git
cd <nama-repository>
```

Di Windows, perintah `cd` juga bisa memakai path folder hasil clone, misalnya:

```powershell
cd C:\laragon\www\Integrated-School-Management-System
```

### 2. Install dependency Laravel

```bash
composer install
npm install
```

### 3. Salin dan konfigurasi file environment

PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Buat database MySQL

Jalankan MySQL dari Laragon, buka phpMyAdmin, lalu buat database bernama `integrated_school_management` dengan collation `utf8mb4_unicode_ci`.

Edit bagian database dalam `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=integrated_school_management
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` jika MySQL Anda memakai akun/kata sandi berbeda. Jangan unggah `.env` ke GitHub.

### 6. Jalankan database migration dan data demo

```bash
php artisan migrate --seed
```

### 7. Build asset frontend

```bash
npm run build
```

### 8. Jalankan server lokal

Terminal pertama:

```bash
php artisan serve
```

Terminal kedua untuk perubahan frontend langsung:

```bash
npm run dev
```

Buka <http://127.0.0.1:8000>.

## Akun Demo

Seeder membuat akun berikut dengan kata sandi awal `password`:

| Role  | Email               |
| ----- | ------------------- |
| Admin | `admin@school.test` |
| Guru  | `guru@school.test`  |
| Siswa | `siswa@school.test` |

Akun ini hanya untuk pengembangan lokal. Ganti/hapus akun dan kata sandi demo sebelum aplikasi digunakan sungguhan atau dibuka ke internet.

## Fitur

- **Admin:** dashboard ringkasan, CRUD pengguna/kelas/mata pelajaran, serta pengaturan jadwal.
- **Guru:** jadwal mengajar, unggah materi, pengelolaan tugas, presensi siswa, dan penilaian submission.
- **Siswa:** Study Planner, jadwal dan ruang kelas, unduh materi, pengumpulan tugas, serta rekap presensi dan nilai.

## Menjalankan Tes

```bash
php artisan test
```

## Catatan Keamanan

- `.env` dan kredensial database tidak boleh di-commit. `.env` sudah tercantum di `.gitignore`.
- Sebelum deployment publik, gunakan database dan kredensial khusus, ubah semua akun demo, set `APP_DEBUG=false`, dan aktifkan HTTPS.
- Jangan menggunakan konfigurasi MySQL `root` tanpa kata sandi di server publik.
