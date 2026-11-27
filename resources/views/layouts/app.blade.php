<!DOCTYPE html>
<html lang="id" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Sistem Informasi Akademik') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-full flex-col bg-[#f8fafc] font-sans text-slate-800 antialiased">
        {{-- Mobile Sidebar Backdrop & Drawer --}}
        <div id="mobile-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/60 backdrop-blur-xs transition-opacity lg:hidden" aria-hidden="true" onclick="toggleMobileSidebar()"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-[#0d221c] text-white transition-transform duration-200 ease-in-out lg:translate-x-0">
            {{-- Brand / School Logo --}}
            <div class="flex h-20 items-center justify-between border-b border-emerald-900/40 px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.svg') }}" alt="Logo SMP Negeri 2 Tangerang" class="size-11 object-contain drop-shadow-sm">
                    <div>
                        <span class="block text-sm font-bold tracking-tight text-white">SMP Negeri 2</span>
                        <span class="block text-[11px] font-medium text-emerald-300/80">Portal Akademik</span>
                    </div>
                </a>
                <button type="button" class="grid size-8 place-items-center rounded-lg text-emerald-200/70 hover:bg-white/10 hover:text-white lg:hidden" onclick="toggleMobileSidebar()" aria-label="Tutup menu">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation Menu --}}
            <div class="flex-1 overflow-y-auto px-4 py-6">
                <p class="mb-2.5 px-3 text-[11px] font-bold uppercase tracking-wider text-emerald-400/70">
                    Menu {{ $roleLabel }}
                </p>

                <nav aria-label="Navigasi utama" class="space-y-1.5">
                    @php
                        $isDashboardRoute = request()->routeIs('admin.dashboard') || request()->routeIs('guru.dashboard') || request()->routeIs('siswa.dashboard') || (request()->routeIs('dashboard'));
                    @endphp

                    <a href="{{ route('dashboard') }}"
                       @if($isDashboardRoute) aria-current="page" @endif
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $isDashboardRoute ? 'bg-emerald-600 text-white shadow-xs shadow-emerald-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="size-5 shrink-0 {{ $isDashboardRoute ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>{{ $navigationLabel }}</span>
                    </a>

                    @foreach ($navigationItems as $item)
                        @php
                            $isActive = !empty($item['active']) && request()->routeIs($item['active']);
                        @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($isActive) aria-current="page" @endif
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-emerald-600 text-white shadow-xs shadow-emerald-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            @if (($item['icon'] ?? '') === 'users')
                                <svg class="size-5 shrink-0 {{ $isActive ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            @elseif (($item['icon'] ?? '') === 'classes')
                                <svg class="size-5 shrink-0 {{ $isActive ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            @elseif (($item['icon'] ?? '') === 'subjects')
                                <svg class="size-5 shrink-0 {{ $isActive ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            @elseif (($item['icon'] ?? '') === 'schedules' || ($item['icon'] ?? '') === 'teaching')
                                <svg class="size-5 shrink-0 {{ $isActive ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            @elseif (($item['icon'] ?? '') === 'planner')
                                <svg class="size-5 shrink-0 {{ $isActive ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            @elseif (($item['icon'] ?? '') === 'report')
                                <svg class="size-5 shrink-0 {{ $isActive ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @else
                                <span class="size-2 rounded-full {{ $isActive ? 'bg-white' : 'bg-emerald-400' }}"></span>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    {{-- Profil Menu --}}
                    <div class="pt-4">
                        <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-emerald-400/60">Pengaturan</p>
                        <a href="{{ route('profile.edit') }}"
                           @if(request()->routeIs('profile.*')) aria-current="page" @endif
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-emerald-600 text-white shadow-xs shadow-emerald-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="size-5 shrink-0 {{ request()->routeIs('profile.*') ? 'text-white' : 'text-emerald-400/80' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil & Akun</span>
                        </a>
                    </div>
                </nav>
            </div>

            {{-- Sidebar Footer: User Card --}}
            <div class="border-t border-emerald-900/40 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-emerald-700 text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <span class="inline-block rounded-md bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-emerald-300">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Page Content Container --}}
        <div class="flex flex-1 flex-col lg:pl-72">
            {{-- Top Navbar --}}
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200/90 bg-white/95 px-4 backdrop-blur-md sm:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 lg:hidden" onclick="toggleMobileSidebar()" aria-label="Buka menu navigasi">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-700">
                            <span>Sistem Informasi Pendidikan</span>
                            <span class="text-slate-300">/</span>
                            <span>{{ $roleLabel }}</span>
                        </div>
                        <p class="text-sm font-medium text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <a href="{{ route('profile.edit') }}" class="hidden items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 py-1.5 text-left transition hover:border-emerald-300 hover:bg-white sm:flex">
                        <div class="flex size-8 items-center justify-center rounded-lg bg-emerald-100 text-xs font-bold text-emerald-800">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="max-w-36 truncate text-xs font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] capitalize text-slate-500">{{ auth()->user()->role }}</p>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-8 lg:py-10">
                @if (session('status'))
                    <div role="status" class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 shadow-xs text-emerald-900">
                        <svg class="mt-0.5 size-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm font-medium">{{ session('status') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50/80 p-4 shadow-xs text-rose-900">
                        <div class="flex items-center gap-2">
                            <svg class="size-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p class="text-sm font-bold">Terjadi kesalahan pada data yang dikirim:</p>
                        </div>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-rose-800">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <script>
            function toggleMobileSidebar() {
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('mobile-sidebar-backdrop');
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        </script>
    </body>
</html>