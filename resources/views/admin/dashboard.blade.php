@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Ikhtisar Akademik</span>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan status data master, pengguna, kelas, dan jadwal pembelajaran.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.schedules.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Buat jadwal</span>
            </a>
        </div>
    </div>

    {{-- Ringkasan Data Master --}}
    <section aria-label="Ringkasan data" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Siswa aktif --}}
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div class="flex size-13 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c4 0 7 2 7 4v1H5v-1c0-2 3-4 7-4zm0-2a4 4 0 100-8 4 4 0 000 8z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Siswa aktif</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($studentCount) }}</p>
                <span class="text-[11px] font-medium text-emerald-600">Terdaftar di sistem</span>
            </div>
        </div>

        {{-- Guru --}}
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div class="flex size-13 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Guru</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($teacherCount) }}</p>
                <span class="text-[11px] font-medium text-amber-600">Pengajar aktif</span>
            </div>
        </div>

        {{-- Kelas --}}
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div class="flex size-13 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kelas</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($classCount) }}</p>
                <span class="text-[11px] font-medium text-sky-600">Rombel akademik</span>
            </div>
        </div>

        {{-- Mata pelajaran --}}
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div class="flex size-13 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-700">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mata pelajaran</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($subjectCount) }}</p>
                <span class="text-[11px] font-medium text-indigo-600">Kurikulum berjalan</span>
            </div>
        </div>
    </section>

    {{-- Jadwal Pelajaran Section --}}
    <section class="mt-10" aria-labelledby="schedule-heading">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 id="schedule-heading" class="text-lg font-bold text-slate-900">Jadwal pelajaran</h2>
                <p class="text-xs text-slate-500">{{ number_format($scheduleCount) }} jadwal terdaftar pada sistem</p>
            </div>
            <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                <span>Kelola jadwal</span>
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[42rem] text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Hari / waktu</th>
                            <th scope="col" class="px-5 py-3.5">Kelas</th>
                            <th scope="col" class="px-5 py-3.5">Mata pelajaran</th>
                            <th scope="col" class="px-5 py-3.5">Guru</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($recentSchedules as $schedule)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">
                                    <span class="inline-block rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 border border-emerald-200/60 mr-2">
                                        {{ $schedule->day }}
                                    </span>
                                    <span class="text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span>
                                </td>
                                <td class="px-5 py-3.5 font-medium text-slate-900">{{ $schedule->schoolClass->class_name }}</td>
                                <td class="px-5 py-3.5">{{ $schedule->subject->subject_name }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="flex size-6 items-center justify-center rounded-full bg-amber-100 text-[10px] font-bold text-amber-800">
                                            {{ strtoupper(substr($schedule->teacher->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $schedule->teacher->name }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada jadwal pelajaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection