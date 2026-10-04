@extends('layouts.app')

@section('title', 'Rekap Akademik')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-[#dce5dc] pb-6"><div><a href="{{ route('siswa.dashboard') }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← Study Planner</a><h1 class="mt-3 text-3xl font-semibold text-[#173b31]">Rekap akademik</h1></div></div>
    <section aria-label="Ringkasan presensi" class="grid grid-cols-2 gap-px overflow-hidden border border-[#dce5dc] bg-[#dce5dc] sm:grid-cols-4">
        @foreach ([['label' => 'Hadir', 'value' => $attendanceSummary['hadir'], 'tone' => 'text-[#205640]'], ['label' => 'Izin', 'value' => $attendanceSummary['izin'], 'tone' => 'text-[#38678a]'], ['label' => 'Sakit', 'value' => $attendanceSummary['sakit'], 'tone' => 'text-[#8b6a27]'], ['label' => 'Alpa', 'value' => $attendanceSummary['alpa'], 'tone' => 'text-[#a13d32]']] as $metric)<div class="bg-white px-5 py-4"><p class="text-sm text-[#65746d]">{{ $metric['label'] }}</p><p class="mt-2 text-2xl font-semibold {{ $metric['tone'] }}">{{ $metric['value'] }}</p></div>@endforeach
    </section>
    <section class="mt-10 grid gap-10 xl:grid-cols-2">
        <div><div class="mb-4"><h2 class="text-lg font-semibold text-[#234c3a]">Riwayat presensi</h2></div><div class="overflow-x-auto border-y border-[#dce5dc] bg-white"><table class="w-full min-w-[34rem] text-left text-sm"><thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]"><tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Mata pelajaran</th><th class="px-4 py-3">Status</th></tr></thead><tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
            @forelse ($attendances as $attendance)<tr><td class="px-4 py-3.5">{{ $attendance->date->format('d/m/Y') }}</td><td class="px-4 py-3.5">{{ $attendance->schedule->subject->subject_name }}</td><td class="px-4 py-3.5 capitalize">{{ $attendance->status }}</td></tr>
            @empty<tr><td colspan="3" class="px-4 py-8 text-center text-[#748178]">Belum ada catatan presensi.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $attendances->links() }}</div></div>
        <div><div class="mb-4 flex flex-wrap items-end justify-between gap-3"><h2 class="text-lg font-semibold text-[#234c3a]">Nilai tugas</h2><p class="text-sm text-[#65746d]">{{ $gradedCount }} dinilai · rata-rata <span class="font-semibold text-[#205640]">{{ $averageGrade === null ? '—' : number_format($averageGrade, 2) }}</span></p></div><div class="overflow-x-auto border-y border-[#dce5dc] bg-white"><table class="w-full min-w-[36rem] text-left text-sm"><thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]"><tr><th class="px-4 py-3">Tugas</th><th class="px-4 py-3">Mapel</th><th class="px-4 py-3">Dikumpulkan</th><th class="px-4 py-3">Nilai</th></tr></thead><tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
            @forelse ($submissions as $submission)<tr><td class="px-4 py-3.5 font-medium">{{ $submission->assignment->title }}</td><td class="px-4 py-3.5">{{ $submission->assignment->schedule->subject->subject_name }}</td><td class="whitespace-nowrap px-4 py-3.5">{{ $submission->submitted_at->format('d/m/Y') }}</td><td class="px-4 py-3.5 font-semibold">{{ $submission->grade ?? 'Belum dinilai' }}</td></tr>
            @empty<tr><td colspan="4" class="px-4 py-8 text-center text-[#748178]">Belum ada tugas yang dikumpulkan.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $submissions->links() }}</div></div>
    </section>
@endsection