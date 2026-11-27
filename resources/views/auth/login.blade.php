<!DOCTYPE html>
<html lang="id" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Masuk | {{ config('app.name', 'Sistem Informasi Akademik') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-full flex-col bg-[#f8fafc] font-sans text-slate-800 antialiased">
        <main class="grid min-h-screen lg:grid-cols-[minmax(0,1.2fr)_minmax(26rem,0.9fr)]">
            {{-- Left Showcase Section --}}
            <section class="relative hidden overflow-hidden bg-gradient-to-br from-[#091a15] via-[#0d261e] to-[#12362b] px-12 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
                <div class="absolute -right-20 -top-20 size-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 size-96 rounded-full bg-teal-500/10 blur-3xl"></div>

                <a href="{{ route('home') }}" class="relative inline-flex w-fit items-center gap-3">
                    <img src="{{ asset('images/logo.svg') }}" alt="Logo SMP Negeri 2 Tangerang" class="size-12 object-contain drop-shadow-md">
                    <div>
                        <span class="block text-base font-bold tracking-tight text-white">SMP Negeri 2 Tangerang</span>
                        <span class="block text-xs font-medium text-emerald-300/80">Sistem Informasi Akademik Terpadu</span>
                    </div>
                </a>

                <div class="relative max-w-xl py-12">
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-emerald-300">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        Portal Akademik Terpadu
                    </span>
                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:leading-[1.15]">
                        Belajar, mengajar, dan berkembang bersama.
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-emerald-100/70">
                        Satu ruang terintegrasi untuk aktivitas akademik sekolah: pengelolaan jadwal, materi, penugasan, presensi, hingga evaluasi kuis bagi setiap peran.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-2.5">
                        <span class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-200">Presensi Harian</span>
                        <span class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-200">Materi & Video</span>
                        <span class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-200">Kuis Pilihan Ganda</span>
                        <span class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-200">Rekap Nilai Siswa</span>
                    </div>
                </div>

                <div class="relative flex items-center justify-between border-t border-white/10 pt-6 text-xs text-emerald-200/60">
                    <p>SMP Negeri 2 Kota Tangerang &copy; {{ date('Y') }}</p>
                    <p>Versi Terpadu v2.0</p>
                </div>
            </section>

            {{-- Right Form Section --}}
            <section class="flex min-h-screen items-center justify-center bg-[#f8fafc] px-6 py-12 sm:px-12">
                <div class="w-full max-w-md">
                    {{-- Mobile Logo --}}
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <img src="{{ asset('images/logo.svg') }}" alt="Logo SMP Negeri 2 Tangerang" class="size-11 object-contain drop-shadow-sm">
                        <div>
                            <span class="block text-sm font-bold text-slate-900">SMP Negeri 2 Tangerang</span>
                            <span class="block text-xs text-slate-500">Portal Akademik</span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Selamat datang kembali</span>
                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Masuk ke portal</h2>
                        <p class="mt-1.5 text-sm text-slate-500">Gunakan akun sekolah Anda untuk mengakses dashboard.</p>
                    </div>

                    {{-- Login Card --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-xs sm:p-8">
                        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Email Sekolah</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20"
                                    placeholder="nama@school.test" aria-describedby="email-error">
                                @error('email')
                                    <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Kata Sandi</label>
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20"
                                    placeholder="••••••••">
                                @error('password')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <label for="remember" class="flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                                    <input id="remember" name="remember" type="checkbox" value="1"
                                        class="size-4 rounded border-slate-300 text-emerald-600 accent-emerald-700 focus:ring-emerald-500">
                                    <span>Ingat saya di perangkat ini</span>
                                </label>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-emerald-700 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
                                    Masuk Sekarang
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-6 flex items-center justify-between text-xs text-slate-400">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium text-emerald-700 hover:text-emerald-800 hover:underline">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                        <span>Portal Akademik SMPN 2</span>
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400">
                        Akses hanya untuk pengguna terdaftar di lingkungan sekolah.
                    </p>
                </div>
            </section>
        </main>
    </body>
</html>