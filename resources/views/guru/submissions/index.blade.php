@extends('layouts.app')

@section('title', 'Pengumpulan Tugas')

@section('content')
    <div class="mb-7 border-b border-slate-200/80 pb-6">
        <a href="{{ route('guru.schedules.show', $assignment->schedule) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ $assignment->schedule->subject->subject_name }} · Kelas {{ $assignment->schedule->schoolClass->class_name }}</span>
        </a>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="inline-block rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-700 border border-emerald-200/60">
                    Kelas {{ $assignment->schedule->schoolClass->class_name }}
                </span>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $assignment->title }}</h1>
                <p class="mt-1 text-xs text-slate-500">Tenggat pengumpulan: <strong class="text-slate-700">{{ $assignment->deadline_date->format('d/m/Y H:i') }}</strong></p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('guru.assignments.submissions.export', $assignment) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                    <svg class="size-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Ekspor Nilai (CSV)</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Ringkasan Penilaian --}}
    <section aria-label="Ringkasan penilaian" class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Terkumpul</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $submissionCount }}</p>
            <span class="text-[11px] text-slate-400">Total berkas jawaban masuk</span>
        </div>
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sudah dinilai</p>
            <p class="mt-1 text-2xl font-extrabold text-emerald-700">{{ $gradedCount }} <span class="text-sm font-normal text-slate-400">/ {{ $submissionCount }}</span></p>
            <span class="text-[11px] text-emerald-600">Progres koreksi tugas</span>
        </div>
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rata-rata nilai</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $averageGrade === null ? '—' : number_format($averageGrade, 2) }}</p>
            <span class="text-[11px] text-slate-400">Dari tugas yang sudah dinilai</span>
        </div>
    </section>

    {{-- Submissions Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[54rem] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Siswa</th>
                        <th class="px-5 py-3.5">Waktu Pengumpulan</th>
                        <th class="px-5 py-3.5">Berkas Jawaban</th>
                        <th class="px-5 py-3.5">Nilai (0–100)</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($submissions as $submission)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-xs font-bold text-emerald-800">
                                        {{ strtoupper(substr($submission->student->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $submission->student->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $submission->student->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-600">
                                {{ $submission->submitted_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('guru.submissions.download', $submission) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    <span>Unduh jawaban</span>
                                </a>
                            </td>
                            <td class="px-5 py-3.5">
                                <form id="grade-{{ $submission->id }}" method="POST" action="{{ route('guru.submissions.grade', $submission) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="grade-value-{{ $submission->id }}">Nilai {{ $submission->student->name }}</label>
                                    <input id="grade-value-{{ $submission->id }}" name="grade" type="number" min="0" max="100" step="0.01" value="{{ old('grade', $submission->grade) }}"
                                        placeholder="0-100"
                                        class="w-24 rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold text-slate-900 shadow-2xs outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <button form="grade-{{ $submission->id }}" type="submit" class="rounded-lg bg-emerald-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-emerald-800">
                                    Simpan nilai
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-xs text-slate-400">
                                Belum ada siswa yang mengumpulkan tugas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $submissions->links() }}</div>
@endsection