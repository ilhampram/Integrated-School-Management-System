@extends('layouts.app')

@section('title', 'Hasil Kuis – ' . $quiz->title)

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6">
        <a href="{{ route('siswa.schedules.show', $quiz->schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $quiz->schedule->subject->subject_name }} · {{ $quiz->schedule->schoolClass->class_name }}</a>
        <p class="mt-4 text-sm font-medium text-[#527064]">{{ $quiz->schedule->teacher->name }}</p>
        <h1 class="mt-1 text-3xl font-semibold text-[#173b31]">{{ $quiz->title }}</h1>
        <p class="mt-2 text-sm text-[#65746d]">Dikumpulkan {{ $submission->submitted_at->format('d/m/Y H:i') }}</p>
    </div>

    {{-- Nilai --}}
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
        $score = (float) $submission->score;
    @endphp

    <div class="mb-8 border-y border-[#dce5dc] bg-white px-5 py-6 sm:px-8">
        <p class="text-sm font-medium text-[#748178]">Nilai kamu</p>
        <p class="mt-2 text-5xl font-bold {{ $score >= 75 ? 'text-[#205640]' : ($score >= 50 ? 'text-[#8b6a27]' : 'text-[#a13d32]') }}">{{ $score }}</p>
        <p class="mt-2 text-sm text-[#65746d]">{{ $correct }} dari {{ $total }} soal benar</p>
    </div>

    {{-- Pembahasan --}}
    <h2 class="mb-4 text-lg font-semibold text-[#234c3a]">Pembahasan jawaban</h2>
    <div class="space-y-5">
        @foreach ($quiz->questions as $qIndex => $question)
            @php
                $chosenId = (int) ($answers[$question->id] ?? 0);
                $correctOpt = $question->correctOption();
                $isCorrect = $correctOpt && $chosenId === $correctOpt->id;
            @endphp
            <div class="border-y border-[#dce5dc] bg-white px-5 py-5 sm:px-8">
                <div class="mb-1 flex items-center gap-2">
                    <span class="text-xs font-semibold {{ $isCorrect ? 'text-[#205640]' : 'text-[#a13d32]' }}">
                        {{ $isCorrect ? '✓ Benar' : '✗ Salah' }}
                    </span>
                </div>
                <p class="mb-4 text-sm font-semibold text-[#234c3a]">{{ $qIndex + 1 }}. {{ $question->question_text }}</p>
                <div class="space-y-2">
                    @foreach ($question->options as $option)
                        @php
                            $isChosen = $option->id === $chosenId;
                            $isCorrectOption = $option->is_correct;
                        @endphp
                        <div class="flex items-start gap-3 rounded-md border px-4 py-3 text-sm
                            {{ $isCorrectOption ? 'border-[#2d7057] bg-[#e5eee5] text-[#1a4532]' : ($isChosen && !$isCorrectOption ? 'border-[#c05145] bg-[#fbefec] text-[#7a3028]' : 'border-[#e7ede7] text-[#34463b]') }}">
                            <span class="mt-0.5 text-xs">{{ $isChosen ? '●' : '○' }}</span>
                            <span>{{ chr(64 + $option->order) }}. {{ $option->option_text }}
                                @if ($isCorrectOption)<span class="ml-2 text-xs font-semibold">(Jawaban benar)</span>@endif
                                @if ($isChosen && !$isCorrectOption)<span class="ml-2 text-xs font-semibold">(Jawaban kamu)</span>@endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection
