@extends('layouts.app')

@section('title', $schedule->subject->subject_name)

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6">
        <a href="{{ route('guru.dashboard') }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← Jadwal mengajar</a>
        <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-sm font-medium text-[#527064]">{{ $schedule->schoolClass->class_name }} · {{ $schedule->day }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</p><h1 class="mt-1 text-3xl font-semibold text-[#173b31]">{{ $schedule->subject->subject_name }}</h1></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('guru.schedules.attendance.edit', $schedule) }}" class="rounded-md border border-[#b7c8bb] px-3.5 py-2 text-sm font-semibold text-[#365346] hover:bg-white">Input presensi</a><a href="{{ route('guru.schedules.materials.create', $schedule) }}" class="rounded-md bg-[#205640] px-3.5 py-2 text-sm font-semibold text-white hover:bg-[#173b31]">+ Unggah materi</a><a href="{{ route('guru.schedules.assignments.create', $schedule) }}" class="rounded-md border border-[#b7c8bb] px-3.5 py-2 text-sm font-semibold text-[#365346] hover:bg-white">+ Buat tugas</a></div>
        </div>
    </div>
    <section class="grid gap-10 xl:grid-cols-2">
        <div>
            <div class="mb-4 flex items-end justify-between gap-3"><div><h2 class="text-lg font-semibold text-[#234c3a]">Materi pembelajaran</h2><p class="mt-1 text-sm text-[#748178]">{{ $schedule->materials_count }} file</p></div><a href="{{ route('guru.schedules.materials.create', $schedule) }}" class="text-sm font-semibold text-[#205640] underline underline-offset-4">Tambah materi</a></div>
            <div class="divide-y divide-[#e7ede7] border-y border-[#dce5dc] bg-white">
                @forelse ($schedule->materials as $material)
                    <article class="flex flex-wrap items-start justify-between gap-3 px-4 py-4"><div class="min-w-0"><h3 class="font-semibold text-[#34463b]">{{ $material->title }}</h3><p class="mt-1 text-xs text-[#748178]">Diunggah {{ $material->created_at->format('d/m/Y') }}</p>@if ($material->description)<p class="mt-2 text-sm text-[#65746d]">{{ $material->description }}</p>@endif</div><div class="flex shrink-0 gap-3"><a href="{{ route('guru.materials.download', $material) }}" class="text-sm font-medium text-[#205640] underline underline-offset-4">Unduh</a><form method="POST" action="{{ route('guru.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini?')">@csrf @method('DELETE')<button class="text-sm font-medium text-[#a13d32] underline underline-offset-4">Hapus</button></form></div></article>
                @empty
                    <p class="px-4 py-8 text-sm text-[#748178]">Belum ada materi untuk jadwal ini.</p>
                @endforelse
            </div>
        </div>
        <div>
            <div class="mb-4 flex items-end justify-between gap-3"><div><h2 class="text-lg font-semibold text-[#234c3a]">Tugas</h2><p class="mt-1 text-sm text-[#748178]">{{ $schedule->assignments_count }} tugas</p></div><a href="{{ route('guru.schedules.assignments.create', $schedule) }}" class="text-sm font-semibold text-[#205640] underline underline-offset-4">Buat tugas</a></div>
            <div class="divide-y divide-[#e7ede7] border-y border-[#dce5dc] bg-white">
                @forelse ($schedule->assignments as $assignment)
                    <article class="flex flex-wrap items-start justify-between gap-3 px-4 py-4"><div class="min-w-0"><h3 class="font-semibold text-[#34463b]">{{ $assignment->title }}</h3><p class="mt-1 text-xs text-[#748178]">Tenggat {{ $assignment->deadline_date->format('d/m/Y H:i') }} · {{ $assignment->submissions_count }} pengumpulan</p></div><div class="flex shrink-0 flex-wrap gap-3"><a href="{{ route('guru.assignments.submissions.index', $assignment) }}" class="text-sm font-medium text-[#205640] underline underline-offset-4">Lihat pengumpulan</a><a href="{{ route('guru.assignments.edit', $assignment) }}" class="text-sm font-medium text-[#365346] underline underline-offset-4">Edit</a><form method="POST" action="{{ route('guru.assignments.destroy', $assignment) }}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button class="text-sm font-medium text-[#a13d32] underline underline-offset-4">Hapus</button></form></div></article>
                @empty
                    <p class="px-4 py-8 text-sm text-[#748178]">Belum ada tugas untuk jadwal ini.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection