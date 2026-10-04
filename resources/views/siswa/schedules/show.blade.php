@extends('layouts.app')

@section('title', $schedule->subject->subject_name)

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6"><a href="{{ route('siswa.dashboard') }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← Study Planner</a><p class="mt-4 text-sm font-medium text-[#527064]">Kelas {{ $schedule->schoolClass->class_name }} · {{ $schedule->day }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</p><h1 class="mt-1 text-3xl font-semibold text-[#173b31]">{{ $schedule->subject->subject_name }}</h1><p class="mt-2 text-sm text-[#65746d]">Guru: {{ $schedule->teacher->name }}</p></div>
    <div class="grid gap-10 xl:grid-cols-2">
        <section aria-labelledby="materials-heading"><h2 id="materials-heading" class="mb-4 text-lg font-semibold text-[#234c3a]">Materi</h2><div class="divide-y divide-[#e7ede7] border-y border-[#dce5dc] bg-white">
            @forelse ($schedule->materials as $material)<article class="flex items-start justify-between gap-4 px-4 py-4"><div class="min-w-0"><h3 class="font-semibold text-[#34463b]">{{ $material->title }}</h3>@if ($material->description)<p class="mt-1 text-sm text-[#65746d]">{{ $material->description }}</p>@endif</div><a href="{{ route('siswa.materials.download', $material) }}" class="shrink-0 text-sm font-semibold text-[#205640] underline underline-offset-4">Unduh</a></article>
            @empty<p class="px-4 py-8 text-sm text-[#748178]">Belum ada materi.</p>@endforelse
        </div></section>
        <section aria-labelledby="assignments-heading"><h2 id="assignments-heading" class="mb-4 text-lg font-semibold text-[#234c3a]">Tugas kelas</h2><div class="divide-y divide-[#e7ede7] border-y border-[#dce5dc] bg-white">
            @forelse ($schedule->assignments as $assignment)@php($submission = $assignment->submissions->first())<article class="flex flex-wrap items-start justify-between gap-3 px-4 py-4"><div><h3 class="font-semibold text-[#34463b]">{{ $assignment->title }}</h3><p class="mt-1 text-xs text-[#748178]">Deadline {{ $assignment->deadline_date->format('d/m/Y H:i') }}</p><p class="mt-2 text-xs {{ $submission ? 'text-[#205640]' : 'text-[#8b6a27]' }}">{{ $submission ? 'Sudah dikumpulkan' : 'Belum dikumpulkan' }}</p></div><a href="{{ route('siswa.assignments.show', $assignment) }}" class="shrink-0 text-sm font-semibold text-[#205640] underline underline-offset-4">Buka tugas</a></article>
            @empty<p class="px-4 py-8 text-sm text-[#748178]">Belum ada tugas.</p>@endforelse
        </div></section>
    </div>
@endsection