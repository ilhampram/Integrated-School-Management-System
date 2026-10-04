<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Masuk | {{ config('app.name', 'Sistem Sekolah') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f0f4ef] font-sans text-[#17231e] antialiased">
        <main class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(25rem,0.85fr)]">
            <section class="relative hidden overflow-hidden bg-[#173b31] px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
                <div class="absolute inset-0 opacity-15" style="background-image: repeating-linear-gradient(0deg, transparent, transparent 39px, #dce7d8 40px), repeating-linear-gradient(90deg, transparent, transparent 39px, #dce7d8 40px);"></div>
                <a href="{{ route('home') }}" class="relative inline-flex w-fit items-center gap-3 text-sm font-semibold">
                    <span class="grid size-10 place-items-center rounded-md bg-[#e7bb61] text-lg font-bold text-[#173b31]">S</span>
                    <span>SMP Negeri 2 Tangerang</span>
                </a>

                <div class="relative max-w-xl py-16">
                    <p class="mb-5 text-xs font-semibold uppercase tracking-[0.18em] text-[#e7bb61]">Portal akademik terpadu</p>
                    <h1 class="max-w-lg text-5xl font-semibold leading-[1.08]">Belajar, mengajar, dan berkembang bersama.</h1>
                    <p class="mt-6 max-w-md text-base leading-7 text-[#d2dfd4]">Satu ruang untuk aktivitas akademik sekolah, bagi setiap peran di dalamnya.</p>
                </div>

                <p class="relative text-xs text-[#d2dfd4]">SMP Negeri 2 Kota Tangerang <span class="px-2 text-[#e7bb61]">/</span> Sistem Informasi Pendidikan</p>
            </section>

            <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">
                <div class="w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-12 inline-flex items-center gap-3 text-sm font-semibold text-[#173b31] lg:hidden">
                        <span class="grid size-10 place-items-center rounded-md bg-[#e7bb61] text-lg font-bold">S</span>
                        <span>SMP Negeri 2 Tangerang</span>
                    </a>

                    <div class="mb-8">
                        <p class="mb-2 text-sm font-semibold text-[#527064]">Selamat datang kembali</p>
                        <h2 class="text-3xl font-semibold tracking-normal text-[#173b31]">Masuk ke portal</h2>
                        <p class="mt-3 text-sm leading-6 text-[#65746d]">Gunakan akun sekolah Anda untuk melanjutkan.</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5 rounded-lg border border-[#dbe4dc] bg-white p-6 shadow-[0_16px_40px_rgba(23,59,49,0.07)] sm:p-8">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-[#273a31]">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="block w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-3 text-sm text-[#17231e] outline-none transition focus:border-[#2d7057] focus:ring-2 focus:ring-[#2d7057]/20" placeholder="nama@sekolah.sch.id" aria-describedby="email-error">
                            @error('email')
                                <p id="email-error" class="mt-2 text-sm text-[#a13d32]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-[#273a31]">Kata sandi</label>
                            <input id="password" name="password" type="password" required autocomplete="current-password" class="block w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-3 text-sm text-[#17231e] outline-none transition focus:border-[#2d7057] focus:ring-2 focus:ring-[#2d7057]/20" placeholder="Masukkan kata sandi">
                            @error('password')
                                <p class="mt-2 text-sm text-[#a13d32]">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="remember" class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-[#526158]">
                            <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded border-[#aebeb2] accent-[#2d7057]">
                            Ingat saya
                        </label>

                        <button type="submit" class="flex w-full items-center justify-center rounded-md bg-[#205640] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#173b31] focus:outline-none focus:ring-2 focus:ring-[#205640] focus:ring-offset-2">
                            Masuk
                        </button>
                    </form>

                    <p class="mt-6 text-center text-xs text-[#7a8780]">Akses hanya untuk pengguna terdaftar di lingkungan sekolah.</p>
                </div>
            </section>
        </main>
    </body>
</html>