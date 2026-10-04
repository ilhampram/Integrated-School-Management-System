@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-[#dce5dc] pb-6">
        <div>
            <p class="mb-2 text-sm font-medium text-[#527064]">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h1 class="text-3xl font-semibold text-[#173b31]">Dashboard Admin</h1>
        </div>
        <a href="{{ route('admin.schedules.create') }}" class="inline-flex items-center gap-2 rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#173b31] focus:outline-none focus:ring-2 focus:ring-[#205640] focus:ring-offset-2">
            <span aria-hidden="true" class="text-lg leading-none">+</span> Buat jadwal
        </a>
    </div>

    <section aria-label="Ringkasan data" class="grid gap-px overflow-hidden border border-[#dce5dc] bg-[#dce5dc] sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['label' => 'Siswa aktif', 'value' => $studentCount, 'tone' => 'text-[#205640]'], ['label' => 'Guru', 'value' => $teacherCount, 'tone' => 'text-[#8b6a27]'], ['label' => 'Kelas', 'value' => $classCount, 'tone' => 'text-[#38678a]'], ['label' => 'Mata pelajaran', 'value' => $subjectCount, 'tone' => 'text-[#8a514b]']] as $metric)
            <div class="bg-white px-5 py-5 sm:px-6">
                <p class="text-sm text-[#65746d]">{{ $metric['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold {{ $metric['tone'] }}">{{ number_format($metric['value']) }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-10" aria-labelledby="schedule-heading">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 id="schedule-heading" class="text-lg font-semibold text-[#234c3a]">Jadwal pelajaran</h2>
                <p class="mt-1 text-sm text-[#748178]">{{ number_format($scheduleCount) }} jadwal terdaftar</p>
            </div>
            <a href="{{ route('admin.schedules.index') }}" class="text-sm font-semibold text-[#205640] underline decoration-[#a9c2ae] underline-offset-4 hover:text-[#173b31]">Kelola jadwal</a>
        </div>
        <div class="overflow-x-auto border-y border-[#dce5dc] bg-white">
            <table class="w-full min-w-[42rem] text-left text-sm">
                <thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Hari / waktu</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Kelas</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Mata pelajaran</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
                    @forelse ($recentSchedules as $schedule)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium">{{ $schedule->day }} <span class="text-[#7a8780]">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span></td>
                            <td class="px-4 py-3.5">{{ $schedule->schoolClass->class_name }}</td>
                            <td class="px-4 py-3.5">{{ $schedule->subject->subject_name }}</td>
                            <td class="px-4 py-3.5">{{ $schedule->teacher->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-[#748178]">Belum ada jadwal pelajaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection