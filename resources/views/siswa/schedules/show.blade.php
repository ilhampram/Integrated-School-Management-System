@extends('layouts.app')

@section('title', $schedule->subject->subject_name)

@section('content')
    <div class="mb-7 border-b border-slate-200/80 pb-6">
        <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Study Planner</span>
        </a>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-block rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-700 border border-emerald-200/60">
                        Kelas {{ $schedule->schoolClass->class_name }}
                    </span>
                    <span class="text-xs font-medium text-slate-500">
                        {{ $schedule->day }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}
                    </span>
                </div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $schedule->subject->subject_name }}</h1>
                <p class="mt-1 text-xs text-slate-500">Guru Pengampu: <strong class="text-slate-800">{{ $schedule->teacher->name }}</strong></p>
            </div>
        </div>
    </div>

    <div class="grid gap-8 xl:grid-cols-2">
        {{-- Materi Pembelajaran --}}
        <section aria-labelledby="materials-heading" class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-4 border-b border-slate-100 pb-3">
                <h2 id="materials-heading" class="text-base font-bold text-slate-900">Materi</h2>
                <p class="text-xs text-slate-400">Berkas dan video penunjang belajar dari guru</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($schedule->materials as $material)
                    @php($isVideo = in_array(strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION)), ['mp4', 'mov', 'avi', 'webm']))
                    <article class="py-4 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="font-bold text-slate-900">{{ $material->title }}</h3>
                                @if ($material->description)
                                    <p class="mt-1 text-xs text-slate-500">{{ $material->description }}</p>
                                @endif
                            </div>
                            @if (!$isVideo)
                                <a href="{{ route('siswa.materials.download', $material) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-700 shadow-2xs hover:bg-emerald-50">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    <span>Unduh</span>
                                </a>
                            @endif
                        </div>
                        @if ($isVideo)
                            <video controls class="mt-3 w-full rounded-xl bg-slate-950" style="max-height:18rem" preload="none">
                                <source src="{{ route('siswa.materials.stream', $material) }}" type="video/{{ pathinfo($material->file_path, PATHINFO_EXTENSION) === 'mov' ? 'quicktime' : pathinfo($material->file_path, PATHINFO_EXTENSION) }}">
                                Browser tidak mendukung pemutaran video.
                            </video>
                        @endif
                    </article>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada materi untuk mata pelajaran ini.</p>
                @endforelse
            </div>
        </section>

        {{-- Tugas Kelas --}}
        <section aria-labelledby="assignments-heading" class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-4 border-b border-slate-100 pb-3">
                <h2 id="assignments-heading" class="text-base font-bold text-slate-900">Tugas kelas</h2>
                <p class="text-xs text-slate-400">Penugasan yang harus diselesaikan tepat waktu</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($schedule->assignments as $assignment)
                    @php($submission = $assignment->submissions->first())
                    <article class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-900">{{ $assignment->title }}</h3>
                            <p class="mt-1 text-xs text-slate-500">Deadline: <strong class="text-slate-800">{{ $assignment->deadline_date->format('d/m/Y H:i') }}</strong></p>
                            <p class="mt-1 text-xs font-semibold {{ $submission ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $submission ? '✓ Sudah dikumpulkan' : '⚠ Belum dikumpulkan' }}
                            </p>
                        </div>
                        <a href="{{ route('siswa.assignments.show', $assignment) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-700 shadow-2xs hover:bg-emerald-50">
                            Buka tugas
                        </a>
                    </article>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada tugas kelas.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Kuis & Ujian (UTS & UAS) --}}
    <section class="mt-8 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-6" aria-labelledby="quizzes-heading">
        <div class="mb-4 border-b border-slate-100 pb-3">
            <h2 id="quizzes-heading" class="text-base font-bold text-slate-900">Kuis pilihan ganda & Ujian (UTS/UAS)</h2>
            <p class="text-xs text-slate-400">Ujian berbasis komputer dengan batas waktu pengerjaan yang ditentukan guru</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($schedule->quizzes as $quiz)
                @php($quizSubmission = $quiz->submissions->first())
                @php($isExpired = now()->greaterThan($quiz->deadline_date))
                <article class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            @if($quiz->type === 'uts')
                                <span class="rounded bg-indigo-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-indigo-700 ring-1 ring-indigo-600/20">UTS</span>
                            @elseif($quiz->type === 'uas')
                                <span class="rounded bg-purple-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-purple-700 ring-1 ring-purple-600/20">UAS</span>
                            @else
                                <span class="rounded bg-emerald-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-600/20">Kuis</span>
                            @endif
                            <h3 class="font-bold text-slate-900">{{ $quiz->title }}</h3>
                        </div>
                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                            <span>Batas Waktu: <strong class="text-slate-800">{{ $quiz->deadline_date->format('d/m/Y H:i') }}</strong></span>
                            <span>·</span>
                            <span>Durasi: <strong>{{ $quiz->duration_minutes }} menit</strong></span>
                        </div>
                        @if ($quizSubmission)
                            <p class="mt-1.5 text-xs text-emerald-700 font-semibold">
                                ✓ Sudah dikerjakan · Nilai: <strong class="text-emerald-900">{{ $quizSubmission->score }}</strong>
                            </p>
                        @elseif($isExpired)
                            <p class="mt-1.5 text-xs text-rose-600 font-semibold">
                                ✕ Batas waktu telah berakhir (tidak dapat dikerjakan)
                            </p>
                        @else
                            <p class="mt-1.5 text-xs text-amber-700 font-medium">
                                ⚠ Belum dikerjakan · Harap selesaikan sebelum batas waktu
                            </p>
                        @endif
                    </div>
                    <div>
                        @if($quizSubmission)
                            <a href="{{ route('siswa.quizzes.show', $quiz) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50">
                                Lihat hasil
                            </a>
                        @elseif($isExpired)
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-400 cursor-not-allowed">
                                Waktu Habis
                            </span>
                        @else
                            <a href="{{ route('siswa.quizzes.show', $quiz) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-700 px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs hover:bg-emerald-800">
                                <span>Kerjakan kuis</span>
                                <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="py-8 text-center text-xs text-slate-400">Belum ada kuis atau ujian untuk jadwal ini.</p>
            @endforelse
        </div>
    </section>
@endsection