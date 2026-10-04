<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Sistem Sekolah') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f0f4ef] font-sans text-[#17231e] antialiased">
        <aside class="fixed inset-y-0 left-0 z-20 hidden w-64 flex-col bg-[#173b31] text-white lg:flex">
            <a href="{{ route('dashboard') }}" class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
                <span class="grid size-10 place-items-center rounded-md bg-[#e7bb61] text-lg font-bold text-[#173b31]">S</span>
                <span class="leading-tight">
                    <span class="block text-sm font-semibold">SMP Negeri 2</span>
                    <span class="mt-1 block text-xs text-[#c7d8cb]">Portal akademik</span>
                </span>
            </a>

            <div class="px-5 pt-7">
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#a9c2ae]">Menu {{ $roleLabel }}</p>
                <nav aria-label="Navigasi utama" class="space-y-1">
                    <a href="{{ route('dashboard') }}" aria-current="page" class="flex items-center gap-3 rounded-md bg-white/10 px-3 py-2.5 text-sm font-medium text-white ring-1 ring-white/10">
                        <span class="grid size-6 place-items-center rounded bg-[#e7bb61] text-xs font-bold text-[#173b31]">{{ strtoupper(substr($roleLabel, 0, 1)) }}</span>
                        {{ $navigationLabel }}
                    </a>
                    @foreach ($navigationItems as $item)
                        @if ($item['route'])
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm text-[#c7d8cb] transition hover:bg-white/10 hover:text-white">
                                <span class="size-1.5 rounded-full bg-[#a9c2ae]"></span>
                                {{ $item['label'] }}
                            </a>
                        @else
                            <span aria-disabled="true" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm text-[#c7d8cb]/70">
                                <span class="size-1.5 rounded-full bg-[#a9c2ae]/50"></span>
                                {{ $item['label'] }}
                            </span>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="mt-auto border-t border-white/10 p-5">
                <p class="truncate text-sm font-medium">{{ auth()->user()->name }}</p>
                <p class="mt-1 text-xs text-[#c7d8cb]">{{ $roleLabel }}</p>
            </div>
        </aside>

        <div class="min-h-screen lg:pl-64">
            <header class="sticky top-0 z-10 flex h-16 items-center justify-between border-b border-[#dce5dc] bg-white/95 px-4 backdrop-blur sm:px-7 lg:h-20 lg:px-10">
                <div class="flex items-center gap-3">
                    <details class="relative lg:hidden">
                        <summary class="grid size-10 cursor-pointer list-none place-items-center rounded-md border border-[#d5dfd6] text-[#234c3a] hover:bg-[#f0f4ef]" aria-label="Buka navigasi">
                            <span class="text-xl leading-none">&#9776;</span>
                        </summary>
                        <nav aria-label="Navigasi utama" class="absolute left-0 top-12 z-30 w-64 rounded-md border border-[#dce5dc] bg-white p-3 shadow-xl">
                            <p class="px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#718077]">Menu {{ $roleLabel }}</p>
                            <a href="{{ route('dashboard') }}" aria-current="page" class="flex items-center gap-3 rounded-md bg-[#edf4ee] px-3 py-2.5 text-sm font-medium text-[#205640]">
                                <span class="grid size-6 place-items-center rounded bg-[#e7bb61] text-xs font-bold text-[#173b31]">{{ strtoupper(substr($roleLabel, 0, 1)) }}</span>
                                {{ $navigationLabel }}
                            </a>
                            @foreach ($navigationItems as $item)
                                @if ($item['route'])
                                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm text-[#365346] hover:bg-[#edf4ee]">
                                        <span class="size-1.5 rounded-full bg-[#7e9a85]"></span>
                                        {{ $item['label'] }}
                                    </a>
                                @else
                                    <span aria-disabled="true" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm text-[#839087]">
                                        <span class="size-1.5 rounded-full bg-[#a9b5ab]"></span>
                                        {{ $item['label'] }}
                                    </span>
                                @endif
                            @endforeach
                        </nav>
                    </details>
                    <div>
                        <p class="text-xs font-medium text-[#748178]">Sistem Informasi Pendidikan</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#234c3a]">{{ $roleLabel }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">
                    <div class="hidden text-right sm:block">
                        <p class="max-w-48 truncate text-sm font-semibold text-[#25372e]">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 text-xs capitalize text-[#748178]">{{ auth()->user()->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md border border-[#d5dfd6] px-3 py-2 text-sm font-medium text-[#365346] transition hover:border-[#a8beb0] hover:bg-[#f4f7f3] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/30">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-10">
                @if (session('status'))
                    <div role="status" class="mb-6 border-l-4 border-[#2d7057] bg-[#e5eee5] px-4 py-3 text-sm text-[#234c3a]">
                        {{ session('status') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="mb-6 border-l-4 border-[#a13d32] bg-[#fbefec] px-4 py-3 text-sm text-[#87352c]">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </body>
</html>