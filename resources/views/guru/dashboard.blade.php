@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                    {{ $today }} · {{ now()->format('d/m/Y') }}
                </span>
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Jadwal mengajar</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar kelas dan mata pelajaran yang Anda ampu pada semester ini.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 shadow-2xs">
            Total: <span class="font-bold text-emerald-700">{{ $schedules->count() }}</span> jadwal mengajar
        </div>
    </div>

    {{-- Table Container --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[52rem] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Hari / waktu</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Kelas</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Mata pelajaran</th>
                        <th scope="col" class="px-5 py-3.5 text-center font-semibold">Materi</th>
                        <th scope="col" class="px-5 py-3.5 text-center font-semibold">Tugas</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($schedules as $schedule)
                        <tr @class(['bg-emerald-50/30 font-medium' => $schedule->day === $today, 'hover:bg-slate-50/60 transition' => true])>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span @class([
                                        'inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold',
                                        'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-600/20' => $schedule->day === $today,
                                        'bg-slate-100 text-slate-700' => $schedule->day !== $today,
                                    ])>
                                        {{ $schedule->day }}
                                    </span>
                                    <span class="text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span>
                                    @if ($schedule->day === $today)
                                        <span class="rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-bold uppercase text-white">Hari Ini</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-slate-900">{{ $schedule->schoolClass->class_name }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $schedule->subject->subject_name }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $schedule->materials_count }} file
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $schedule->assignments_count }} tugas
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('guru.schedules.show', $schedule) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-emerald-800">
                                    <span>Kelola kelas</span>
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mx-auto max-w-sm text-center">
                                    <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada jadwal mengajar</p>
                                    <p class="mt-1 text-xs text-slate-500">Jadwal yang ditugaskan administrator akan otomatis muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection