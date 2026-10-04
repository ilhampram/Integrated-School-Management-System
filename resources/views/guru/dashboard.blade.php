@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-[#dce5dc] pb-6">
        <div>
            <p class="mb-2 text-sm font-medium text-[#527064]">{{ $today }} · {{ now()->format('d/m/Y') }}</p>
            <h1 class="text-3xl font-semibold text-[#173b31]">Jadwal mengajar</h1>
        </div>
        <p class="text-sm text-[#65746d]">{{ $schedules->count() }} jadwal ditugaskan kepada Anda</p>
    </div>
    <div class="overflow-x-auto border-y border-[#dce5dc] bg-white">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]"><tr><th scope="col" class="px-4 py-3 font-semibold">Hari / waktu</th><th scope="col" class="px-4 py-3 font-semibold">Kelas</th><th scope="col" class="px-4 py-3 font-semibold">Mata pelajaran</th><th scope="col" class="px-4 py-3 font-semibold">Materi</th><th scope="col" class="px-4 py-3 font-semibold">Tugas</th><th scope="col" class="px-4 py-3 text-right font-semibold">Aksi</th></tr></thead>
            <tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
                @forelse ($schedules as $schedule)
                    <tr @class(['bg-[#f7faf6]' => $schedule->day === $today])>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium">{{ $schedule->day }} <span class="font-normal text-[#748178]">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span></td>
                        <td class="px-4 py-3.5">{{ $schedule->schoolClass->class_name }}</td><td class="px-4 py-3.5">{{ $schedule->subject->subject_name }}</td><td class="px-4 py-3.5">{{ $schedule->materials_count }}</td><td class="px-4 py-3.5">{{ $schedule->assignments_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-right"><a href="{{ route('guru.schedules.show', $schedule) }}" class="font-semibold text-[#205640] underline underline-offset-4">Kelola kelas</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center"><p class="font-medium text-[#34463b]">Belum ada jadwal mengajar</p><p class="mt-1 text-sm text-[#748178]">Jadwal yang ditugaskan admin akan muncul di sini.</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection