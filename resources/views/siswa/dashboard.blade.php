@extends('layouts.app')

@section('title', 'Study Planner')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                    {{ $today }} · {{ now()->format('d/m/Y') }}
                </span>
                @if ($studentClass)
                    <span class="inline-block rounded-md bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-700">
                        Kelas {{ $studentClass->class_name }}
                    </span>
                @endif
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Study Planner</h1>
            <p class="mt-1 text-sm text-slate-500">Rencanakan pembelajaran harian, pantau tenggat tugas, dan akses materi kelas.</p>
        </div>
        <a href="{{ route('siswa.report') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
            <svg class="size-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Lihat rekap akademik</span>
        </a>
    </div>

    @if (! $studentClass)
        <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-8 text-center shadow-xs">
            <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h2 class="mt-3 text-base font-bold text-slate-800">Kelas belum ditetapkan</h2>
            <p class="mt-1 text-xs text-slate-500">Silakan hubungi administrator sekolah agar akun Anda dihubungkan ke kelas yang sesuai.</p>
        </div>
    @else
        <div class="grid gap-8 xl:grid-cols-[minmax(0,1.2fr)_minmax(20rem,0.8fr)]">
            {{-- Jadwal Hari Ini --}}
            <section id="today-schedule" aria-labelledby="today-heading">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 id="today-heading" class="text-base font-bold text-slate-900">Jadwal hari ini</h2>
                        <p class="text-xs text-slate-500">{{ $todaySchedules->count() }} pelajaran dijadwalkan</p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                    <div class="divide-y divide-slate-100">
                        @forelse ($todaySchedules as $schedule)
                            <article class="flex flex-wrap items-center justify-between gap-3 p-4 transition hover:bg-slate-50/60 sm:px-5">
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <div class="flex flex-col items-center justify-center rounded-xl bg-emerald-50 px-3 py-1.5 text-center text-xs font-bold text-emerald-800 border border-emerald-200/60">
                                        <span>{{ substr($schedule->start_time, 0, 5) }}</span>
                                        <span class="text-[10px] text-emerald-600 font-normal">s.d {{ substr($schedule->end_time, 0, 5) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-slate-900">{{ $schedule->subject->subject_name }}</h3>
                                        <p class="text-xs text-slate-400">Guru: {{ $schedule->teacher->name }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('siswa.schedules.show', $schedule) }}" class="inline-flex items-center gap-1 rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs hover:bg-emerald-800">
                                    <span>Buka kelas</span>
                                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </article>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-400">
                                Tidak ada jadwal belajar hari ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Deadline Terdekat --}}
            <section id="upcoming-assignments" aria-labelledby="deadlines-heading">
                <div class="mb-4">
                    <h2 id="deadlines-heading" class="text-base font-bold text-slate-900">Deadline terdekat</h2>
                    <p class="text-xs text-slate-500">Tugas yang belum melewati batas pengumpulan</p>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                    <div class="divide-y divide-slate-100">
                        @forelse ($upcomingAssignments as $assignment)
                            @php($submission = $assignment->submissions->first())
                            <article class="flex items-start justify-between gap-3 p-4 transition hover:bg-slate-50/60 sm:px-5">
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-800 border border-amber-200/60">
                                        {{ $assignment->deadline_date->format('D, d M · H:i') }}
                                    </span>
                                    <h3 class="mt-1.5 truncate text-sm font-bold text-slate-900">{{ $assignment->title }}</h3>
                                    <p class="text-xs text-slate-400">{{ $assignment->schedule->subject->subject_name }}</p>
                                    <p class="mt-2 text-xs font-semibold {{ $submission ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $submission ? '✓ Sudah dikumpulkan' : '⚠ Belum dikumpulkan' }}
                                    </p>
                                </div>
                                <a href="{{ route('siswa.assignments.show', $assignment) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Buka tugas
                                </a>
                            </article>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-400">
                                Tidak ada deadline mendatang.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        {{-- Ruang Kelas Table --}}
        <section id="classrooms" class="mt-10" aria-labelledby="classrooms-heading">
            <div class="mb-4">
                <h2 id="classrooms-heading" class="text-base font-bold text-slate-900">Ruang kelas</h2>
                <p class="text-xs text-slate-500">Materi dan tugas tersedia pada setiap mata pelajaran.</p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Hari / waktu</th>
                                <th class="px-5 py-3.5">Mata pelajaran</th>
                                <th class="px-5 py-3.5">Guru</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($classSchedules as $schedule)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <span class="inline-block rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700 mr-2">
                                            {{ $schedule->day }}
                                        </span>
                                        <span class="text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-slate-900">{{ $schedule->subject->subject_name }}</td>
                                    <td class="px-5 py-3.5 text-slate-600">{{ $schedule->teacher->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                        <a href="{{ route('siswa.schedules.show', $schedule) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-700 shadow-2xs hover:bg-emerald-50">
                                            <span>Materi &amp; tugas</span>
                                            <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-xs text-slate-400">
                                        Belum ada jadwal kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif
@endsection