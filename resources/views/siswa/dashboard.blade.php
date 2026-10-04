@extends('layouts.app')

@section('title', 'Study Planner')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-[#dce5dc] pb-6">
        <div><p class="mb-2 text-sm font-medium text-[#527064]">{{ $today }} · {{ now()->format('d/m/Y') }}@if ($studentClass) <span class="px-1.5 text-[#b2c1b5]">/</span> Kelas {{ $studentClass->class_name }}@endif</p><h1 class="text-3xl font-semibold text-[#173b31]">Study Planner</h1></div>
        <a href="{{ route('siswa.report') }}" class="rounded-md border border-[#b7c8bb] px-4 py-2.5 text-sm font-semibold text-[#365346] hover:bg-white">Lihat rekap akademik</a>
    </div>

    @if (! $studentClass)
        <div class="border-y border-[#dce5dc] bg-white px-5 py-10 text-center"><h2 class="font-semibold text-[#34463b]">Kelas belum ditetapkan</h2><p class="mt-2 text-sm text-[#748178]">Hubungi admin sekolah agar kelas Anda terhubung ke akun.</p></div>
    @else
        <div class="grid gap-10 xl:grid-cols-[minmax(0,1.2fr)_minmax(20rem,0.8fr)]">
            <section id="today-schedule" aria-labelledby="today-heading">
                <div class="mb-4 flex items-end justify-between gap-3"><div><h2 id="today-heading" class="text-lg font-semibold text-[#234c3a]">Jadwal hari ini</h2><p class="mt-1 text-sm text-[#748178]">{{ $todaySchedules->count() }} pelajaran</p></div></div>
                <div class="divide-y divide-[#e7ede7] border-y border-[#dce5dc] bg-white">
                    @forelse ($todaySchedules as $schedule)
                        <article class="flex flex-wrap items-center justify-between gap-3 px-4 py-4">
                            <div class="flex min-w-0 items-center gap-4"><time class="w-24 shrink-0 text-sm font-semibold tabular-nums text-[#205640]">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</time><div class="min-w-0"><h3 class="truncate font-semibold text-[#34463b]">{{ $schedule->subject->subject_name }}</h3><p class="mt-1 text-xs text-[#748178]">{{ $schedule->teacher->name }}</p></div></div>
                            <a href="{{ route('siswa.schedules.show', $schedule) }}" class="shrink-0 text-sm font-semibold text-[#205640] underline underline-offset-4">Buka kelas</a>
                        </article>
                    @empty
                        <p class="px-4 py-8 text-sm text-[#748178]">Tidak ada jadwal belajar hari ini.</p>
                    @endforelse
                </div>
            </section>

            <section id="upcoming-assignments" aria-labelledby="deadlines-heading">
                <div class="mb-4"><h2 id="deadlines-heading" class="text-lg font-semibold text-[#234c3a]">Deadline terdekat</h2><p class="mt-1 text-sm text-[#748178]">Tugas yang belum melewati batas pengumpulan</p></div>
                <div class="divide-y divide-[#e7ede7] border-y border-[#dce5dc] bg-white">
                    @forelse ($upcomingAssignments as $assignment)
                        @php($submission = $assignment->submissions->first())
                        <article class="flex items-start justify-between gap-4 px-4 py-4">
                            <div class="min-w-0"><p class="text-xs font-semibold uppercase tracking-wide text-[#8b6a27]">{{ $assignment->deadline_date->format('D, d M · H:i') }}</p><h3 class="mt-1 font-semibold text-[#34463b]">{{ $assignment->title }}</h3><p class="mt-1 text-xs text-[#748178]">{{ $assignment->schedule->subject->subject_name }}</p><p class="mt-2 text-xs {{ $submission ? 'text-[#205640]' : 'text-[#8b6a27]' }}">{{ $submission ? 'Sudah dikumpulkan' : 'Belum dikumpulkan' }}</p></div>
                            <a href="{{ route('siswa.assignments.show', $assignment) }}" class="shrink-0 text-sm font-medium text-[#205640] underline underline-offset-4">Buka tugas</a>
                        </article>
                    @empty
                        <p class="px-4 py-8 text-sm text-[#748178]">Tidak ada deadline mendatang.</p>
                    @endforelse
                </div>
            </section>
        </div>
        <section id="classrooms" class="mt-10" aria-labelledby="classrooms-heading">
            <div class="mb-4"><h2 id="classrooms-heading" class="text-lg font-semibold text-[#234c3a]">Ruang kelas</h2><p class="mt-1 text-sm text-[#748178]">Materi dan tugas tersedia pada setiap mata pelajaran.</p></div>
            <div class="overflow-x-auto border-y border-[#dce5dc] bg-white"><table class="w-full min-w-[42rem] text-left text-sm"><thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]"><tr><th class="px-4 py-3">Hari / waktu</th><th class="px-4 py-3">Mata pelajaran</th><th class="px-4 py-3">Guru</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
                @forelse ($classSchedules as $schedule)<tr><td class="whitespace-nowrap px-4 py-3.5">{{ $schedule->day }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</td><td class="px-4 py-3.5 font-medium">{{ $schedule->subject->subject_name }}</td><td class="px-4 py-3.5">{{ $schedule->teacher->name }}</td><td class="px-4 py-3.5 text-right"><a href="{{ route('siswa.schedules.show', $schedule) }}" class="font-semibold text-[#205640] underline underline-offset-4">Materi &amp; tugas</a></td></tr>
                @empty<tr><td colspan="4" class="px-4 py-8 text-center text-[#748178]">Belum ada jadwal kelas.</td></tr>@endforelse
            </tbody></table></div>
        </section>
    @endif
@endsection