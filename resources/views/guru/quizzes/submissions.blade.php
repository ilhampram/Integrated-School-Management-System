@extends('layouts.app')

@section('title', 'Hasil Kuis – ' . $quiz->title)

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6">
        <a href="{{ route('guru.schedules.show', $quiz->schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $quiz->schedule->subject->subject_name }} · {{ $quiz->schedule->schoolClass->class_name }}</a>
        <p class="mt-4 text-sm font-medium text-[#527064]">{{ $quiz->schedule->schoolClass->class_name }}</p>
        <h1 class="mt-1 text-3xl font-semibold text-[#173b31]">{{ $quiz->title }}</h1>
        <p class="mt-2 text-sm text-[#65746d]">Tenggat {{ $quiz->deadline_date->format('d/m/Y H:i') }} · {{ $submissions->total() }} dari {{ $totalStudents }} siswa telah mengerjakan</p>
    </div>

    {{-- Ringkasan statistik --}}
    @if ($submissions->total() > 0)
        @php
            $scores = $submissions->getCollection()->pluck('score')->map(fn ($s) => (float) $s);
            $avg = round($scores->avg(), 2);
            $highest = $scores->max();
            $lowest = $scores->min();
        @endphp
        <div class="mb-7 grid gap-4 sm:grid-cols-3">
            <div class="border-y border-[#dce5dc] bg-white px-5 py-4"><p class="text-xs font-semibold uppercase tracking-wide text-[#748178]">Rata-rata nilai</p><p class="mt-2 text-3xl font-bold text-[#205640]">{{ $avg }}</p></div>
            <div class="border-y border-[#dce5dc] bg-white px-5 py-4"><p class="text-xs font-semibold uppercase tracking-wide text-[#748178]">Nilai tertinggi</p><p class="mt-2 text-3xl font-bold text-[#173b31]">{{ $highest }}</p></div>
            <div class="border-y border-[#dce5dc] bg-white px-5 py-4"><p class="text-xs font-semibold uppercase tracking-wide text-[#748178]">Nilai terendah</p><p class="mt-2 text-3xl font-bold text-[#173b31]">{{ $lowest }}</p></div>
        </div>
    @endif

    <div class="overflow-x-auto border-y border-[#dce5dc] bg-white">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]">
                <tr>
                    <th class="px-4 py-3">Siswa</th>
                    <th class="px-4 py-3">Dikumpulkan</th>
                    <th class="px-4 py-3">Benar</th>
                    <th class="px-4 py-3">Nilai / 100</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
                @forelse ($submissions as $submission)
                    @php
                        $correct = 0;
                        $answers = $submission->answers;
                        foreach ($quiz->questions as $question) {
                            $chosenId = $answers[$question->id] ?? null;
                            $correctOpt = $question->correctOption();
                            if ($correctOpt && (int) $chosenId === $correctOpt->id) {
                                $correct++;
                            }
                        }
                        $total = $quiz->questions->count();
                    @endphp
                    <tr>
                        <td class="px-4 py-3.5"><p class="font-medium">{{ $submission->student->name }}</p><p class="mt-1 text-xs text-[#748178]">{{ $submission->student->email }}</p></td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $submission->submitted_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3.5">{{ $correct }} / {{ $total }}</td>
                        <td class="px-4 py-3.5">
                            <span class="font-semibold {{ (float)$submission->score >= 75 ? 'text-[#205640]' : ((float)$submission->score >= 50 ? 'text-[#8b6a27]' : 'text-[#a13d32]') }}">
                                {{ $submission->score }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-[#748178]">Belum ada siswa yang mengerjakan kuis ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $submissions->links() }}</div>
@endsection
