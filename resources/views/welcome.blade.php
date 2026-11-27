<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SMP Negeri 2 Tangerang | Portal Akademik & Pembelajaran Terpadu</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">
        {{-- Navigation Bar --}}
        <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.svg') }}" alt="Logo SMP Negeri 2 Tangerang" class="size-11 object-contain drop-shadow-sm">
                    <div>
                        <span class="block text-base font-extrabold tracking-tight text-slate-900 sm:text-lg">SMP Negeri 2 Tangerang</span>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Sistem Informasi Akademik</span>
                    </div>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                    <a href="#tentang" class="transition hover:text-emerald-700">Tentang</a>
                    <a href="#fitur" class="transition hover:text-emerald-700">Fitur Akademik</a>
                    <a href="#cbt-ujian" class="transition hover:text-emerald-700">UTS & UAS</a>
                    <a href="#keunggulan" class="transition hover:text-emerald-700">Keunggulan</a>
                    <a href="#kontak" class="transition hover:text-emerald-700">Kontak</a>
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-800">
                            <span>Buka Dashboard</span>
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-800">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Masuk ke Portal</span>
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Hero Section --}}
        <section class="relative overflow-hidden bg-gradient-to-b from-emerald-50/60 via-white to-slate-50 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-100/60 px-3.5 py-1 text-xs font-semibold text-emerald-800">
                            <span class="size-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            Tahun Ajaran 2026/2027 · Akreditasi A (Unggul)
                        </div>

                        <h1 class="mt-6 text-3xl font-black tracking-tight text-slate-900 sm:text-5xl lg:leading-[1.15]">
                            Mewujudkan Generasi Cerdas, Berkarakter, dan Berprestasi Digital.
                        </h1>

                        <p class="mt-5 text-base leading-relaxed text-slate-600 sm:text-lg">
                            Selamat datang di Portal Akademik Terpadu <strong>SMP Negeri 2 Kota Tangerang</strong>. Pusat layanan belajar mengajar modern dengan evaluasi online terjadwal (UTS & UAS berwaktu), ruang materi ajar, study planner, dan rekapitulasi nilai transparan.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800">
                                <span>Akses Portal Akademik</span>
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                            <a href="#fitur" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3.5 text-sm font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                                <span>Jelajahi Fitur</span>
                            </a>
                        </div>

                        {{-- Floating Badges List --}}
                        <div class="mt-10 grid grid-cols-2 gap-4 border-t border-slate-200/80 pt-8 sm:grid-cols-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">CBT UTS & UAS Berwaktu</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">Materi & Video Ajar</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">Cetak Raport Resmi</span>
                            </div>
                        </div>
                    </div>

                    {{-- Hero Image Showcase --}}
                    <div class="relative lg:col-span-5">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            <div class="overflow-hidden rounded-3xl border-4 border-white bg-slate-100 shadow-2xl shadow-emerald-950/15">
                                <img src="{{ asset('images/students-hero.jpg') }}" alt="Siswa-siswi SMP Negeri 2 Tangerang belajar di kelas" class="h-96 w-full object-cover object-center sm:h-[28rem]">
                            </div>

                            {{-- Floating Overlays --}}
                            <div class="absolute -bottom-6 -left-6 rounded-2xl border border-slate-200/90 bg-white/95 p-4 shadow-xl backdrop-blur-md">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-600 text-white font-bold">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Ujian Online Terpadu</p>
                                        <p class="text-[11px] text-emerald-700 font-medium">Batas Waktu Otomatis oleh Guru</p>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute -right-4 -top-6 rounded-2xl border border-slate-200/90 bg-white/95 p-3.5 shadow-xl backdrop-blur-md">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="size-8 object-contain">
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">SMPN 2 TANGERANG</p>
                                        <p class="text-[10px] text-slate-500">Berkarakter & Berprestasi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Statistics Bar --}}
        <section class="border-y border-slate-200 bg-white py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-8 text-center md:grid-cols-4">
                    <div>
                        <p class="text-3xl font-black text-emerald-700 sm:text-4xl">850+</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Siswa Aktif</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-slate-900 sm:text-4xl">45</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Guru Tersertifikasi</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-emerald-700 sm:text-4xl">24</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Rombongan Belajar</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-slate-900 sm:text-4xl">100%</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Pembelajaran Berbasis Web</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- CBT UTS & UAS Section --}}
        <section id="cbt-ujian" class="py-16 sm:py-20 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="rounded-full bg-indigo-50 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-700 ring-1 ring-indigo-600/20">
                        Evaluasi & Asesmen Terjadwal
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Sistem Ujian Online (UTS & UAS) dengan Batas Waktu
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Guru memiliki otoritas penuh untuk menentukan tanggal batas pengumpulan (deadline) dan durasi pengerjaan menit untuk Ujian Tengah Semester (UTS), Ujian Akhir Semester (UAS), maupun Kuis Harian.
                    </p>
                </div>

                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    {{-- Card Kuis --}}
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-7 shadow-xs">
                        <div class="flex size-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">1. Kuis Harian</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Asesmen formatif berkala per bab atau kompetensi dasar dengan durasi fleksibel (15–45 menit) yang dapat diselesaikan siswa di rumah maupun laboratorium sekolah.
                        </p>
                        <span class="mt-4 inline-block rounded-md bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                            Evaluasi Formatif
                        </span>
                    </div>

                    {{-- Card UTS --}}
                    <div class="relative rounded-2xl border-2 border-indigo-500/40 bg-white p-7 shadow-md">
                        <div class="absolute -top-3 right-6 rounded-full bg-indigo-700 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                            Populer
                        </div>
                        <div class="flex size-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">2. Ujian Tengah Semester (UTS)</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Ujian tengah periode semester dengan batas waktu tanggal ketat yang ditentukan guru pengampu. Dilengkapi live countdown timer dan auto-submit saat durasi habis.
                        </p>
                        <span class="mt-4 inline-block rounded-md bg-indigo-50 px-2.5 py-1 text-[11px] font-semibold text-indigo-800">
                            Evaluasi Tengah Semester
                        </span>
                    </div>

                    {{-- Card UAS --}}
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-7 shadow-xs">
                        <div class="flex size-12 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">3. Ujian Akhir Semester (UAS)</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Evaluasi sumatif akhir semester penentu kenaikan kelas. Nilai langsung masuk ke rekapitulasi raport akademik siswa dan siap dicetak secara resmi.
                        </p>
                        <span class="mt-4 inline-block rounded-md bg-purple-50 px-2.5 py-1 text-[11px] font-semibold text-purple-800">
                            Evaluasi Sumatif Final
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur Akademik Unggulan --}}
        <section id="fitur" class="py-16 sm:py-20 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-emerald-800 ring-1 ring-emerald-600/20">
                        Ekosistem Pembelajaran
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Fitur Terintegrasi untuk Seluruh Sivitas Sekolah
                    </h2>
                    <p class="mt-3 text-sm text-slate-500">
                        Kemudahan akses informasi akademik kapan saja bagi Admin, Guru, dan Siswa.
                    </p>
                </div>

                <div class="mt-14 grid gap-10 lg:grid-cols-2">
                    {{-- Feature 1: Study Planner & Materi --}}
                    <div class="flex flex-col justify-between rounded-3xl border border-slate-200/90 bg-slate-50/50 p-8 shadow-xs">
                        <div>
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-700">
                                <span>Study Planner Digital</span>
                            </div>
                            <h3 class="mt-2 text-2xl font-bold text-slate-900">Manajemen Materi & Tugas Terstruktur</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                Guru mengunggah dokumen referensi (PDF, PPT, Word) serta streaming video pembelajaran langsung ke kelas. Siswa mengumpulkan tugas dengan batas waktu yang terpantau real-time.
                            </p>
                        </div>
                        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                            <img src="{{ asset('images/students-learning.jpg') }}" alt="Siswa SMP Negeri 2 belajar bersama" class="h-64 w-full object-cover">
                        </div>
                    </div>

                    {{-- Feature 2: Presensi & Rekap Nilai Cetak --}}
                    <div class="flex flex-col justify-between rounded-3xl border border-slate-200/90 bg-slate-50/50 p-8 shadow-xs">
                        <div>
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-700">
                                <span>Akuntabilitas Akademik</span>
                            </div>
                            <h3 class="mt-2 text-2xl font-bold text-slate-900">Presensi Harian & Cetak Raport Otomatis</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                Presensi siswa direkam langsung per jam mata pelajaran. Rekapitulasi kehadiran (Hadir, Izin, Sakit, Alpa) dan transkrip nilai dapat langsung dicetak atau disimpan sebagai berkas PDF resmi.
                            </p>
                        </div>
                        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                            <img src="{{ asset('images/students-classroom.jpg') }}" alt="Suasana ruang kelas digital SMP Negeri 2 Tangerang" class="h-64 w-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tentang Sekolah & Visi Misi --}}
        <section id="tentang" class="py-16 sm:py-20 bg-emerald-900 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-4 text-center lg:text-left">
                        <img src="{{ asset('images/logo.svg') }}" alt="Logo SMP 2" class="mx-auto size-28 object-contain drop-shadow-md lg:mx-0">
                        <h2 class="mt-6 text-2xl font-extrabold sm:text-3xl">SMP Negeri 2 Kota Tangerang</h2>
                        <p class="mt-2 text-xs text-emerald-200/80">NPSN: 20606821 · Akreditasi A</p>
                    </div>

                    <div class="lg:col-span-8 rounded-2xl border border-emerald-700/60 bg-white/5 p-8 backdrop-blur-xs">
                        <h3 class="text-lg font-bold text-emerald-300">Visi Sekolah</h3>
                        <p class="mt-2 text-base leading-relaxed text-emerald-100 italic">
                            "Terwujudnya Peserta Didik yang Berakhlak Mulia, Cerdas, Berkarakter, Cinta Lingkungan, dan Berdaya Saing Global Berbasis Teknologi Informasi."
                        </p>

                        <h3 class="mt-6 text-lg font-bold text-emerald-300">Misi Utama</h3>
                        <ul class="mt-2 list-inside list-disc space-y-1.5 text-xs text-emerald-100/90">
                            <li>Mengembangkan pembelajaran digital yang aktif, inovatif, kreatif, dan menyenangkan.</li>
                            <li>Melaksanakan evaluasi pembelajaran objektif (UTS & UAS) berbasis sistem digital terpadu.</li>
                            <li>Menumbuhkan karakter integritas, kedisiplinan, dan budi pekerti luhur bagi seluruh siswa.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- Portal CTA Section --}}
        <section class="py-14 bg-slate-100 border-b border-slate-200">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                    <span class="size-1.5 rounded-full bg-emerald-600"></span>
                    Portal Informasi Akademik
                </span>
                <h2 class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl">Akses Pembelajaran & Evaluasi Digital</h2>
                <p class="mt-2 text-sm text-slate-600 max-w-xl mx-auto">
                    Seluruh aktivitas belajar mengajar, pengumpulan tugas, ujian UTS & UAS, hingga rekapitulasi presensi dapat diakses melalui portal resmi sekolah.
                </p>
                <div class="mt-6">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-6 py-3 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-800">
                        <span>Masuk ke Portal Akademik</span>
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer id="kontak" class="bg-slate-950 py-12 text-slate-400 text-xs">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="size-9 object-contain">
                            <span class="text-sm font-bold text-white">SMP Negeri 2 Tangerang</span>
                        </div>
                        <p class="mt-3 leading-relaxed text-slate-400">
                            Penyelenggara pendidikan tingkat menengah pertama berstandar nasional yang mengedepankan kualitas akademik dan budi pekerti.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-bold uppercase tracking-wider text-white">Alamat Sekolah</h4>
                        <p class="mt-3 leading-relaxed">
                            Jl. Siswa No. 2, Kel. Sukasari, Kec. Tangerang, Kota Tangerang, Banten 15118
                        </p>
                        <p class="mt-2">Telp: (021) 555-0192</p>
                    </div>

                    <div>
                        <h4 class="font-bold uppercase tracking-wider text-white">Tautan Cepat</h4>
                        <ul class="mt-3 space-y-2">
                            <li><a href="{{ route('login') }}" class="hover:text-emerald-400">Login Portal Akademik</a></li>
                            <li><a href="#cbt-ujian" class="hover:text-emerald-400">Jadwal UTS & UAS</a></li>
                            <li><a href="#fitur" class="hover:text-emerald-400">Fitur & Panduan</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold uppercase tracking-wider text-white">Jam Operasional</h4>
                        <p class="mt-3">Senin – Jumat: 07.00 – 15.30 WIB</p>
                        <p class="mt-1">Sabtu – Minggu: Libur Akademik</p>
                    </div>
                </div>

                <div class="mt-10 border-t border-slate-800 pt-6 text-center text-slate-500">
                    <p>&copy; {{ date('Y') }} SMP Negeri 2 Kota Tangerang. Sistem Informasi Manajemen Sekolah Terpadu.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
