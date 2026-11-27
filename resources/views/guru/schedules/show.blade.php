@extends('layouts.app')

@section('title', $schedule->subject->subject_name)

@section('content')
    <div class="mb-7 border-b border-slate-200/80 pb-6">
        <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Jadwal mengajar</span>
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
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('guru.schedules.attendance.edit', $schedule) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50">
                    <svg class="size-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Input presensi</span>
                </a>
                <a href="{{ route('guru.schedules.materials.create', $schedule) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-emerald-800">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Unggah materi</span>
                </a>
                <a href="{{ route('guru.schedules.assignments.create', $schedule) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50">
                    <svg class="size-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Buat tugas</span>
                </a>
                <a href="{{ route('guru.schedules.quizzes.create', [$schedule, 'type' => 'uts']) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-300 bg-indigo-50 px-3.5 py-2 text-xs font-bold text-indigo-700 shadow-2xs hover:bg-indigo-100">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>+ Buat UTS</span>
                </a>
                <a href="{{ route('guru.schedules.quizzes.create', [$schedule, 'type' => 'uas']) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-purple-300 bg-purple-50 px-3.5 py-2 text-xs font-bold text-purple-700 shadow-2xs hover:bg-purple-100">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>+ Buat UAS</span>
                </a>
                <a href="{{ route('guru.schedules.quizzes.create', $schedule) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50">
                    <svg class="size-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Buat kuis</span>
                </a>
            </div>
        </div>
    </div>

    <section class="grid gap-8 xl:grid-cols-2">
        {{-- Materi Pembelajaran --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Materi pembelajaran</h2>
                    <p class="text-xs text-slate-500">{{ $schedule->materials_count }} file tersedia</p>
                </div>
                <a href="{{ route('guru.schedules.materials.create', $schedule) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                    + Tambah materi
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($schedule->materials as $material)
                    @php($isVideo = in_array(strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION)), ['mp4', 'mov', 'avi', 'webm']))
                    <article class="py-4 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-slate-900">{{ $material->title }}</h3>
                                    @if($isVideo)
                                        <span class="rounded bg-sky-50 px-1.5 py-0.5 text-[10px] font-semibold text-sky-700 border border-sky-200">Video</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-slate-400">Diunggah {{ $material->created_at->format('d/m/Y') }}</p>
                                @if ($material->description)
                                    <p class="mt-1.5 text-xs text-slate-600">{{ $material->description }}</p>
                                @endif
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                @if (!$isVideo)
                                    <a href="{{ route('guru.materials.download', $material) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">
                                        Unduh
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('guru.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                        @if ($isVideo)
                            <video controls class="mt-3 w-full rounded-xl bg-slate-950" style="max-height:18rem" preload="none">
                                <source src="{{ route('guru.materials.stream', $material) }}" type="video/{{ pathinfo($material->file_path, PATHINFO_EXTENSION) === 'mov' ? 'quicktime' : pathinfo($material->file_path, PATHINFO_EXTENSION) }}">
                                Browser tidak mendukung pemutaran video.
                            </video>
                        @endif
                    </article>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada materi untuk jadwal ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Tugas Kelas --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tugas</h2>
                    <p class="text-xs text-slate-500">{{ $schedule->assignments_count }} tugas terbit</p>
                </div>
                <a href="{{ route('guru.schedules.assignments.create', $schedule) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                    + Buat tugas
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($schedule->assignments as $assignment)
                    <article class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-900">{{ $assignment->title }}</h3>
                            <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                <span>Tenggat: <strong class="text-slate-700">{{ $assignment->deadline_date->format('d/m/Y H:i') }}</strong></span>
                                <span>·</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-700">{{ $assignment->submissions_count }} dikumpulkan</span>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            <a href="{{ route('guru.assignments.submissions.index', $assignment) }}" class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 border border-emerald-200/80 hover:bg-emerald-100">
                                Lihat pengumpulan
                            </a>
                            <a href="{{ route('guru.assignments.edit', $assignment) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('guru.assignments.destroy', $assignment) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada tugas untuk jadwal ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Kuis & Ujian (UTS & UAS) --}}
    <section class="mt-8 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-6">
        <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Kuis pilihan ganda & Ujian (UTS/UAS)</h2>
                <p class="text-xs text-slate-500">{{ $schedule->quizzes_count }} evaluasi disiapkan dengan batas waktu</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('guru.schedules.quizzes.create', [$schedule, 'type' => 'uts']) }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-800">
                    + UTS
                </a>
                <span class="text-slate-300">·</span>
                <a href="{{ route('guru.schedules.quizzes.create', [$schedule, 'type' => 'uas']) }}" class="text-xs font-bold text-purple-700 hover:text-purple-800">
                    + UAS
                </a>
                <span class="text-slate-300">·</span>
                <a href="{{ route('guru.schedules.quizzes.create', $schedule) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                    + Kuis
                </a>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($schedule->quizzes as $quiz)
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
                            <span>·</span>
                            <span class="rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-700">{{ $quiz->submissions_count }} dikerjakan</span>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('guru.quizzes.submissions.index', $quiz) }}" class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 border border-emerald-200/80 hover:bg-emerald-100">
                            Lihat hasil
                        </a>
                        <a href="{{ route('guru.quizzes.edit', $quiz) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('guru.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Hapus evaluasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="py-8 text-center text-xs text-slate-400">Belum ada kuis atau ujian (UTS/UAS) untuk jadwal ini.</p>
            @endforelse
        </div>
    </section>
@endsection