@extends('layouts.app')

@section('title', 'Rekap Akademik')

@section('content')
    {{-- Print Only Header --}}
    <div class="hidden print:block mb-8 border-b-2 border-slate-900 pb-4 text-center">
        <h2 class="text-xl font-bold uppercase tracking-wide">Pemerintah Kota Tangerang - Dinas Pendidikan</h2>
        <h1 class="text-2xl font-black uppercase">SMP NEGERI 2 KOTA TANGERANG</h1>
        <p class="text-xs text-slate-600">Jl. Siswa No. 2 Kota Tangerang · Telp: (021) 555-0192 · Email: info@smpn2tangerang.sch.id</p>
        <div class="mt-4 border-t border-slate-300 pt-3 text-left">
            <h3 class="text-center font-bold uppercase tracking-wider text-sm underline">LEMBAR REKAPITULASI HASIL BELAJAR SISWA</h3>
            <div class="mt-3 grid grid-cols-2 text-xs">
                <div>
                    <p><strong>Nama Siswa:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Email / Akun:</strong> {{ auth()->user()->email }}</p>
                </div>
                <div class="text-right">
                    <p><strong>Kelas:</strong> {{ auth()->user()->schoolClass?->class_name ?? '—' }}</p>
                    <p><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Screen Header --}}
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200/80 pb-6 print:hidden">
        <div>
            <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Study Planner</span>
            </a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Rekap akademik</h1>
            <p class="mt-1 text-sm text-slate-500">Transkrip riwayat presensi harian, nilai penugasan, dan evaluasi skor kuis.</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-slate-800">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    {{-- Ringkasan Presensi Cards --}}
    <section aria-label="Ringkasan presensi" class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        {{-- Hadir --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hadir</p>
                <span class="size-2 rounded-full bg-emerald-500"></span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-emerald-700">{{ $attendanceSummary['hadir'] }}</p>
            <span class="text-[11px] text-slate-400">Pertemuan diikuti</span>
        </div>

        {{-- Izin --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Izin</p>
                <span class="size-2 rounded-full bg-sky-500"></span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-sky-700">{{ $attendanceSummary['izin'] }}</p>
            <span class="text-[11px] text-slate-400">Dengan surat izin</span>
        </div>

        {{-- Sakit --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sakit</p>
                <span class="size-2 rounded-full bg-amber-500"></span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-amber-700">{{ $attendanceSummary['sakit'] }}</p>
            <span class="text-[11px] text-slate-400">Keterangan sakit</span>
        </div>

        {{-- Alpa --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alpa</p>
                <span class="size-2 rounded-full bg-rose-500"></span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-rose-700">{{ $attendanceSummary['alpa'] }}</p>
            <span class="text-[11px] text-slate-400">Tanpa keterangan</span>
        </div>
    </section>

    {{-- Detail Presensi & Nilai Tugas --}}
    <section class="mt-8 grid gap-8 xl:grid-cols-2">
        {{-- Riwayat Presensi --}}
        <div>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Riwayat presensi</h2>
                <span class="text-xs text-slate-400">Total catatan</span>
            </div>
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[30rem] text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Mata pelajaran</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($attendances as $attendance)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">{{ $attendance->date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $attendance->schedule->subject->subject_name }}</td>
                                    <td class="px-4 py-3 text-right">
                                        @if($attendance->status === 'hadir')
                                            <span class="inline-block rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">Hadir</span>
                                        @elseif($attendance->status === 'izin')
                                            <span class="inline-block rounded-md bg-sky-50 px-2 py-0.5 text-xs font-semibold text-sky-700 ring-1 ring-sky-600/20">Izin</span>
                                        @elseif($attendance->status === 'sakit')
                                            <span class="inline-block rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-600/20">Sakit</span>
                                        @else
                                            <span class="inline-block rounded-md bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/20">Alpa</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan presensi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3 print:hidden">{{ $attendances->links() }}</div>
        </div>

        {{-- Nilai Tugas --}}
        <div>
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900">Nilai tugas</h2>
                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 border border-emerald-200/80">
                    {{ $gradedCount }} dinilai &middot; rata-rata: <strong class="text-emerald-900">{{ $averageGrade === null ? '—' : number_format($averageGrade, 2) }}</strong>
                </span>
            </div>
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[32rem] text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Tugas</th>
                                <th class="px-4 py-3">Mapel</th>
                                <th class="px-4 py-3">Dikumpulkan</th>
                                <th class="px-4 py-3 text-right">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($submissions as $submission)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $submission->assignment->title }}</td>
                                    <td class="px-4 py-3 text-xs text-slate-600">{{ $submission->assignment->schedule->subject->subject_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-400">{{ $submission->submitted_at->format('d/m/Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        @if($submission->grade !== null)
                                            <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-800 ring-1 ring-emerald-600/20">
                                                {{ $submission->grade }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Belum dinilai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada tugas yang dikumpulkan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3 print:hidden">{{ $submissions->links() }}</div>
        </div>
    </section>

    {{-- Nilai Kuis --}}
    <section class="mt-8">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-slate-900">Nilai kuis</h2>
            <span class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-800 border border-indigo-200/80">
                {{ $quizCount }} dikerjakan &middot; rata-rata skor: <strong class="text-indigo-900">{{ $averageQuizScore === null ? '—' : number_format($averageQuizScore, 2) }}</strong>
            </span>
        </div>
        <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[34rem] text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Kuis</th>
                            <th class="px-5 py-3.5">Mata Pelajaran</th>
                            <th class="px-5 py-3.5">Dikerjakan Pada</th>
                            <th class="px-5 py-3.5 text-right">Skor Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($quizSubmissions as $quizSubmission)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        @if($quizSubmission->quiz->type === 'uts')
                                            <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-bold text-indigo-700 ring-1 ring-indigo-600/20">UTS</span>
                                        @elseif($quizSubmission->quiz->type === 'uas')
                                            <span class="rounded bg-purple-50 px-1.5 py-0.5 text-[10px] font-bold text-purple-700 ring-1 ring-purple-600/20">UAS</span>
                                        @else
                                            <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-emerald-600/20">Kuis</span>
                                        @endif
                                        <span class="font-bold text-slate-900">{{ $quizSubmission->quiz->title }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $quizSubmission->quiz->schedule->subject->subject_name }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-400">{{ $quizSubmission->submitted_at->format('d/m/Y H:i') }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-0.5 text-xs font-bold text-indigo-800 ring-1 ring-indigo-600/20">
                                        {{ $quizSubmission->score }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada evaluasi atau ujian yang dikerjakan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3 print:hidden">{{ $quizSubmissions->links() }}</div>
    </section>

    {{-- Print Footer Signature --}}
    <div class="mt-12 hidden print:grid grid-cols-2 text-center text-xs pt-8 border-t border-slate-300">
        <div>
            <p>Mengetahui,</p>
            <p class="mt-1">Orang Tua / Wali Siswa</p>
            <div class="h-20"></div>
            <p class="font-bold underline">( ............................................ )</p>
        </div>
        <div>
            <p>Tangerang, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="mt-1">Kepala Sekolah / Wali Kelas</p>
            <div class="h-20"></div>
            <p class="font-bold underline">Dra. Hj. Mulyani, M.Pd</p>
            <p class="text-[10px] text-slate-500">NIP. 19740512 199803 2 004</p>
        </div>
    </div>
@endsection
