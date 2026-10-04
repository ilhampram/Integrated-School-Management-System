@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <div class="mb-8 border-b border-[#dce5dc] pb-6">
        <p class="mb-2 text-sm font-medium text-[#527064]">{{ now()->format('l, d F Y') }}</p>
        <h1 class="text-3xl font-semibold text-[#173b31]">Selamat datang, {{ auth()->user()->name }}</h1>
        <p class="mt-2 text-sm text-[#65746d]">Anda masuk sebagai {{ strtolower($roleLabel) }}.</p>
    </div>

    <section aria-labelledby="account-heading" class="grid gap-5 md:grid-cols-[minmax(0,1.4fr)_minmax(16rem,0.6fr)]">
        <div class="rounded-lg border border-[#dce5dc] bg-white p-6 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8b6a27]">Akun aktif</p>
            <h2 id="account-heading" class="mt-3 text-xl font-semibold text-[#234c3a]">{{ $roleLabel }}</h2>
            <p class="mt-2 text-sm leading-6 text-[#65746d]">{{ auth()->user()->email }}</p>
        </div>
        <div class="flex min-h-44 flex-col justify-between rounded-lg bg-[#e5eee5] p-6 sm:p-8">
            <span class="grid size-10 place-items-center rounded-md bg-[#e7bb61] text-sm font-bold text-[#173b31]">{{ strtoupper(substr($roleLabel, 0, 1)) }}</span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#527064]">Peran Anda</p>
                <p class="mt-2 text-lg font-semibold text-[#173b31]">{{ $roleLabel }}</p>
            </div>
        </div>
    </section>
@endsection