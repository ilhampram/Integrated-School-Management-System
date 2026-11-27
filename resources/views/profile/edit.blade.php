@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Profil & Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola informasi pribadi dan keamanan kata sandi akun sekolah Anda.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- Card Informasi Profil --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-lg font-bold text-emerald-800">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Informasi Pribadi</h2>
                    <p class="text-xs text-slate-500">Perbarui nama tampilan dan alamat email terdaftar Anda.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Alamat Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4 rounded-xl bg-slate-50 p-4 border border-slate-100 text-xs">
                    <div>
                        <span class="block text-slate-400 font-medium">Peran / Role</span>
                        <span class="mt-0.5 inline-block font-semibold capitalize text-slate-800">{{ $user->role }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-400 font-medium">Kelas</span>
                        <span class="mt-0.5 inline-block font-semibold text-slate-800">{{ $user->schoolClass?->class_name ?? '—' }}</span>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Card Ganti Password --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Keamanan & Kata Sandi</h2>
                    <p class="text-xs text-slate-500">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                    @error('current_password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
