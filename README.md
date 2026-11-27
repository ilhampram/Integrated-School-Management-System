# Integrated School Management System (SMP Negeri 2 Tangerang)

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-8.x-646CFF?style=for-the-badge&logo=vite)](https://vitejs.dev)
[![Tests](https://img.shields.io/badge/PHPUnit-44%20Passed-success?style=for-the-badge&logo=phpunit)](https://phpunit.de)

**Integrated School Management System** adalah aplikasi sistem informasi dan portal pembelajaran akademik terpadu berbasis web yang dikembangkan menggunakan **Laravel 13**, **Tailwind CSS v4**, dan **Vite**. Sistem ini dirancang untuk mendigitalisasi seluruh ekosistem akademik sekolah tingkat menengah (SMP Negeri 2 Kota Tangerang), mulai dari portal informasi publik, manajemen data master sekolah, distribusi materi dan video ajar, penugasan digital, evaluasi Computer-Based Test (CBT) berbatas waktu untuk Kuis, UTS, dan UAS dengan *realtime countdown timer*, presensi harian, hingga pencetakan lembar raport resmi siswa.

Proyek ini dibangun sebagai implementasi tugas akhir mata kuliah **Pemrograman Web** dengan menerapkan arsitektur MVC modern, *Role-Based Access Control* (RBAC), validasi server-side yang aman, ekspor/impor data spreadsheet (CSV/Excel), serta pengujian otomatis (*automated testing*).

---

## Daftar Isi
1. [Fitur Unggulan Sistem](#1-fitur-unggulan-sistem)
2. [Hak Akses Peran (Multi-Role RBAC)](#2-hak-akses-peran-multi-role-rbac)
3. [Arsitektur & Teknologi](#3-arsitektur--teknologi)
4. [Persyaratan Sistem](#4-persyaratan-sistem)
5. [Panduan Instalasi & Menjalankan Proyek](#5-panduan-instalasi--menjalankan-proyek)
6. [Kredensial Akun Pengujian](#6-kredensial-akun-pengujian)
7. [Pengujian Otomatis (Automated Testing)](#7-pengujian-otomatis-automated-testing)
8. [Struktur Direktori Proyek](#8-struktur-direktori-proyek)
9. [Keamanan & Integritas Data](#9-keamanan--integritas-data)

---

## 1. Fitur Unggulan Sistem

### A. Portal Publik Sekolah (Landing Page Modern)
- **Desain Institusional Profesional:** Dilengkapi logo vektor resmi emblem SMP Negeri 2 Tangerang, navigasi interaktif, dan galeri foto siswa SMP Indonesia (*royalty-free/open-source*).
- **Statistik Sekolah Real-time:** Menampilkan jumlah siswa aktif, guru tersertifikasi, rombongan belajar (rombel), dan tingkat kelulusan.
- **Showcase Akademik:** Informasi pelaksanaan kurikulum, pilar ujian online CBT, visi, misi, dan kontak operasional sekolah.

### B. Computer-Based Test (CBT) — Kuis, UTS, dan UAS
- **Fleksibilitas Kategori Evaluasi:** Guru dapat menerbitkan evaluasi dengan tipe **Kuis Harian**, **Ujian Tengah Semester (UTS)**, maupun **Ujian Akhir Semester (UAS)**.
- **Batas Waktu Ditentukan oleh Guru:** Guru menetapkan tanggal & jam batas akhir pengumpulan (*deadline datetime*) serta alokasi durasi ujian dalam menit.
- **Sticky Live Countdown Timer:** Siswa dipandu oleh timer hitung mundur realtime di bagian atas layar. Indikator berubah warna menjadi merah saat sisa waktu kurang dari 5 menit, dan sistem secara otomatis mengumpulkan lembar jawaban saat waktu habis (*auto-submit on timeout*).
- **Koreksi & Kalkulasi Otomatis:** Sistem langsung menghitung skor perolehan siswa (skala 0–100) dan mencatatnya ke rekapitulasi hasil belajar siswa.

### C. Study Planner & Ruang Kelas Siswa
- **Jadwal Belajar Harian Terfokus:** Siswa melihat jadwal kelas aktif pada hari tersebut.
- **Radar Deadline Tugas:** Notifikasi tugas-tugas terdekat yang belum melewati batas waktu pengumpulan.
- **Pustaka Materi & Streaming Video:** Siswa dapat mengunduh dokumen modul (PDF, Word, PPT) serta memutar video pembelajaran langsung melalui pemutar video terintegrasi.
- **Pengumpulan Tugas Online:** Siswa dapat mengunggah berkas jawaban tugas (PDF, Office, gambar, ZIP maksimal 20 MB) dan mengirim revisi sebelum batas waktu berakhir.

### D. Rekapitulasi Presensi & Cetak Raport Resmi
- **Pencatatan Presensi Per Jam:** Guru mencatat kehadiran siswa (Hadir, Izin, Sakit, Alpa) per pertemuan jadwal mata pelajaran.
- **Lembar Cetak Raport (Print-Ready View):** Halaman rekapitulasi siswa dilengkapi tombol **Cetak / Simpan PDF** dengan format standar raport sekolah:
  - Kop Surat resmi Dinas Pendidikan Kota Tangerang & SMP Negeri 2 Tangerang.
  - Data identitas siswa, kelas, dan tanggal cetak.
  - Ringkasan dan riwayat kehadiran kumulatif.
  - Tabel transkrip nilai tugas dan nilai evaluasi (Kuis, UTS, UAS).
  - Kolom tanda tangan resmi Kepala Sekolah / Wali Kelas dan Orang Tua / Wali Siswa.

### E. Manajemen Penugasan & Ekspor Nilai (Guru)
- Guru dapat memantau progres pengumpulan tugas kelas secara berkala.
- Input dan pembaruan nilai tugas siswa secara langsung.
- Fitur **Ekspor Nilai Tugas ke CSV** untuk memudahkan pelaporan nilai ke kurikulum sekolah.

### F. Manajemen Data Master & Impor/Ekspor CSV (Admin)
- **CRUD Pengguna:** Pengelolaan akun Administrator, Guru, dan Siswa dengan penetapan kelas.
- **Import & Export Akun Massal:** Fitur ekspor seluruh data pengguna ke CSV serta impor massal data siswa/guru melalui format spreadsheet template yang disediakan.
- **CRUD Kelas & Mata Pelajaran:** Manajemen nama rombel, tahun ajaran aktif, kode mapel, dan nama mapel.
- **Plotting Jadwal Pelajaran:** Mengatur jadwal harian per kelas, mata pelajaran, guru pengampu, serta jam mulai dan jam selesai.

### G. Profil & Keamanan Akun Mandiri
- Setiap pengguna dapat memperbarui nama tampilan dan alamat email.
- Penggantian kata sandi mandiri dengan validasi kata sandi saat ini (`current_password`) dan konfirmasi kata sandi baru minimal 8 karakter.

---

## 2. Hak Akses Peran (Multi-Role RBAC)

Aplikasi menerapkan pengamanan *Role-Based Access Control* (RBAC) ketat berbasis middleware Laravel:

| Modul / Fitur | Administrator | Guru Pengajar | Siswa |
|---|:---:|:---:|:---:|
| Akses Landing Page & Login | ✅ | ✅ | ✅ |
| Dashboard Ringkasan Data Master | ✅ | ❌ | ❌ |
| Kelola Pengguna (CRUD & Import/Export) | ✅ | ❌ | ❌ |
| Kelola Kelas & Mata Pelajaran | ✅ | ❌ | ❌ |
| Kelola Jadwal Pelajaran Sekolah | ✅ | ❌ | ❌ |
| Dashboard Jadwal Mengajar | ❌ | ✅ | ❌ |
| Unggah Materi & Video Ajar | ❌ | ✅ | ❌ |
| Buat Tugas & Input Nilai Tugas | ❌ | ✅ | ❌ |
| Ekspor Nilai Tugas (CSV) | ❌ | ✅ | ❌ |
| Buat Kuis, UTS, dan UAS (CBT) | ❌ | ✅ | ❌ |
| Input Presensi Pertemuan Siswa | ❌ | ✅ | ❌ |
| Akses Study Planner Harian | ❌ | ❌ | ✅ |
| Unduh Materi & Putar Video Ajar | ❌ | ❌ | ✅ |
| Kumpulkan Berkas Tugas | ❌ | ❌ | ✅ |
| Kerjakan Kuis, UTS, UAS (Timer) | ❌ | ❌ | ✅ |
| Lihat & Cetak Transkrip Raport (PDF) | ❌ | ❌ | ✅ |
| Ubah Profil & Kata Sandi Mandiri | ✅ | ✅ | ✅ |

---

## 3. Arsitektur & Teknologi

- **Backend Framework:** [Laravel 13](https://laravel.com) (PHP 8.3+)
- **Frontend Engine:** Blade Templating Engine & [Tailwind CSS v4](https://tailwindcss.com)
- **Build Tool:** [Vite 8](https://vitejs.dev)
- **Database:** MySQL / MariaDB (kompatibel penuh dengan SQLite untuk pengujian lokal)
- **Spreadsheet Processing:** [PhpSpreadsheet 2.0](https://github.com/PHPOffice/PhpSpreadsheet)
- **Testing Suite:** [PHPUnit 12](https://phpunit.de) (44 Automated Feature Tests)
- **Code Styler:** [Laravel Pint](https://laravel.com/docs/pint) (PSR-12 standard)

---

## 4. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat Anda telah terpasang:
- **PHP** >= 8.3 (dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `zip`)
- **Composer** >= 2.x
- **Node.js** >= 18.x dan **npm**
- **Database Server:** MySQL 8.0+ / MariaDB 10.4+ (misal via Laragon, XAMPP, atau Docker)

---

## 5. Panduan Instalasi & Menjalankan Proyek

### Langkah 1: Clone Repository
```bash
git clone https://github.com/ilhampram/Integrated-School-Management-System.git
cd Integrated-School-Management-System
```

### Langkah 2: Pasang Dependensi
```bash
# Pasang dependensi backend PHP
composer install

# Pasang dependensi frontend JavaScript
npm install
```

### Langkah 3: Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```powershell
# Windows PowerShell:
Copy-Item .env.example .env
```
```bash
# Linux / macOS:
cp .env.example .env
```

Generate application encryption key:
```bash
php artisan key:generate
```

### Langkah 4: Pengaturan Database
Buat database baru di MySQL dengan nama `integrated_school_management`. Sesuaikan kredensial di file `.env`:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=integrated_school_management
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 5: Jalankan Migrasi & Seeder Data Lengkap
Jalankan migrasi tabel beserta seeder data demo komprehensif (membuat 9 kelas rombel, 10 mapel, 10 guru, 100+ siswa, jadwal penuh Senin–Jumat, materi, tugas, UTS, UAS, dan presensi):
```bash
php artisan migrate:fresh --seed
```

### Langkah 6: Kompilasi Aset Frontend
```bash
npm run build
```

### Langkah 7: Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser dan akses aplikasi pada alamat: **<http://127.0.0.1:8000>**

*(Opsional untuk mode pengembangan frontend dengan live-reload):*
```bash
npm run dev
```

---

## 6. Kredensial Akun Pengujian

Database seeder telah menyiapkan akun siap pakai untuk menguji seluruh skenario hak akses. Semua akun menggunakan kata sandi awal: `password`.

| Peran | Alamat Email | Kata Sandi | Skenario Pengujian |
|---|---|---|---|
| **Administrator** | `admin@school.test` | `password` | Pengelolaan data master seluruh sekolah, akun, plotting jadwal, dan ekspor/impor CSV. |
| **Guru Pengajar** | `guru@school.test` | `password` | Guru Budi Santoso, S.Pd (mengajar Matematika di 7A, 7B, 8A, dsb. dengan fitur UTS/UAS & presensi). |
| **Siswa (Kelas 7B)** | `JonatanHitam@gmail.com` | `password` | Akun siswa Jonathan dengan jadwal lengkap Senin–Jumat, riwayat presensi, tugas, evaluasi, dan cetak raport. |
| **Siswa (Kelas 7A)** | `siswa@school.test` | `password` | Akun siswa kelas 7A untuk pengujian sudut pandang siswa di rombel 7A. |

---

## 7. Pengujian Otomatis (Automated Testing)

Aplikasi memiliki **44 automated feature tests** yang mencakup pengujian autentikasi, proteksi middleware peranan, fungsi manajemen admin, aktivitas pengajaran guru, study planner siswa, alur CBT UTS/UAS berbatas waktu, dan pembaruan profil pengguna.

Jalankan seluruh test suite dengan perintah:
```bash
php artisan test
```

Hasil pengujian:
```text
Pass: 44 tests, 234 assertions (Duration: ~3.5s)
```

Untuk memformat kode sesuai standar PSR-12:
```bash
vendor/bin/pint --format agent
```

---

## 8. Struktur Direktori Proyek

```text
Integrated-School-Management-System/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/                  # UserController, SchoolClassController, SubjectController, ScheduleController, UserImportExportController
│   │   ├── Guru/                   # DashboardController, MaterialController, AssignmentController, SubmissionController, QuizController, QuizSubmissionController, AttendanceController, GradeExportController
│   │   ├── Siswa/                  # StudentDashboardController, StudentMaterialController, StudentAssignmentController, StudentQuizController, StudentReportController
│   │   ├── Auth/                   # AuthenticatedSessionController (Login & Logout)
│   │   ├── DashboardController.php # Role redirector controller
│   │   └── ProfileController.php   # Edit profil & ganti kata sandi mandiri
│   ├── Models/                     # User, SchoolClass, Subject, Schedule, Material, Assignment, Submission, Quiz, QuizQuestion, QuizOption, QuizSubmission, Attendance
│   └── View/Composers/             # NavigationComposer (pengatur menu sidebar & role badge dinamis)
├── database/
│   ├── migrations/                 # Migrasi skema database (termasuk kolom type UTS/UAS)
│   └── seeders/                    # DatabaseSeeder & DemoDataSeeder komprehensif
├── public/
│   └── images/                     # Logo SVG resmi SMPN 2 dan aset foto siswa open-source
├── resources/
│   ├── css/                        # app.css (Tailwind CSS v4 config)
│   └── views/
│       ├── admin/                  # Blade views area administrator (dashboard, data master, import/export)
│       ├── guru/                   # Blade views area guru (kelas, materi, tugas, UTS/UAS, presensi, penilaian)
│       ├── siswa/                  # Blade views area siswa (study planner, ruang materi/tugas, CBT timer, raport)
│       ├── auth/                   # login.blade.php
│       ├── profile/                # edit.blade.php
│       ├── layouts/                # app.blade.php (Main responsive layout)
│       └── welcome.blade.php       # Landing page resmi SMP Negeri 2 Tangerang
├── routes/
│   ├── web.php                     # Rute aplikasi terproteksi role middleware
│   └── console.php                 # Rute artisan command
└── tests/
    └── Feature/                    # Test suite PHPUnit (Admin, Guru, Siswa, ExamUtsUas, Profile, Auth)
```

---

## 9. Keamanan & Integritas Data

- **Penyimpanan Kredensial:** Seluruh kata sandi di-hash menggunakan algoritma **Bcrypt** secara satu arah.
- **Proteksi Penetrasi Web:**
  - Token **CSRF** (*Cross-Site Request Forgery*) aktif pada seluruh transaksi formulir mutasi data (`POST`, `PUT`, `PATCH`, `DELETE`).
  - Pembatasan laju percobaan login (*Rate Limiting*) menggunakan `throttle:6,1` untuk mencegah serangan brute force.
  - Sanitasi dan validasi ekstensi berkas unggahan pada server untuk mencegah eksekusi skrip berbahaya.
- **Perlindungan Berkas Sensitif:** Konfigurasi `.env`, memori AI lokal, dan berkas database lokal SQLite secara ketat terdaftar di `.gitignore` agar tidak bocor ke publik.

---

**SMP Negeri 2 Kota Tangerang** — *Berkarakter, Berakhlak Mulia, dan Berprestasi Digital.*  
Dibuat untuk kebutuhan evaluasi akademik mata kuliah Pemrograman Web.