@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
    {{-- Sticky Exam Top Bar --}}
    <div class="sticky top-20 z-20 mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/90 bg-white/95 p-4 shadow-md backdrop-blur-md">
        <div class="flex items-center gap-3">
            @if($quiz->type === 'uts')
                <span class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-indigo-700 ring-1 ring-indigo-600/20">Ujian Tengah Semester (UTS)</span>
            @elseif($quiz->type === 'uas')
                <span class="rounded-lg bg-purple-50 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-purple-700 ring-1 ring-purple-600/20">Ujian Akhir Semester (UAS)</span>
            @else
                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-600/20">Kuis Pilihan Ganda</span>
            @endif
            <span class="hidden text-xs text-slate-400 sm:inline">|</span>
            <span class="hidden text-xs font-medium text-slate-600 sm:inline">{{ $quiz->questions->count() }} Butir Soal</span>
        </div>

        {{-- Realtime Countdown Timer --}}
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-slate-500">Sisa Waktu:</span>
            <div id="cbt-timer" class="flex items-center gap-1.5 rounded-xl bg-slate-900 px-3.5 py-1.5 font-mono text-sm font-bold text-white shadow-2xs">
                <svg class="size-4 text-amber-400 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span id="timer-display">--:--</span>
            </div>
        </div>
    </div>

    <div class="mb-7 border-b border-slate-200/80 pb-6">
        <a href="{{ route('siswa.schedules.show', $quiz->schedule) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ $quiz->schedule->subject->subject_name }} · Kelas {{ $quiz->schedule->schoolClass->class_name }}</span>
        </a>
        <p class="mt-2 text-xs text-slate-400">Guru Pengampu: {{ $quiz->schedule->teacher->name }}</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $quiz->title }}</h1>
        <div class="mt-2 flex flex-wrap items-center gap-3 text-xs text-slate-500">
            <span>Batas pengerjaan: <strong class="text-slate-800">{{ $quiz->deadline_date->format('d/m/Y H:i') }}</strong></span>
            <span>·</span>
            <span>Alokasi durasi: <strong>{{ $quiz->duration_minutes }} menit</strong></span>
        </div>
    </div>

    @if ($quiz->description)
        <div class="mb-7 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Petunjuk Pengerjaan:</p>
            <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $quiz->description }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('siswa.quizzes.submit', $quiz) }}" id="quiz-form">
        @csrf
        <div class="space-y-6">
            @foreach ($quiz->questions as $qIndex => $question)
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-7">
                    <div class="flex items-start gap-3">
                        <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-xs font-bold text-emerald-800">
                            {{ $qIndex + 1 }}
                        </span>
                        <p class="pt-0.5 text-sm font-semibold text-slate-900 sm:text-base leading-relaxed">{{ $question->question_text }}</p>
                    </div>

                    <div class="mt-5 space-y-2.5 pl-10">
                        @foreach ($question->options as $option)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 text-sm text-slate-800 transition hover:border-emerald-500 hover:bg-emerald-50/40">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" required
                                    class="mt-0.5 shrink-0 accent-emerald-700">
                                <span class="leading-relaxed"><strong class="font-bold mr-1">{{ chr(64 + $option->order) }}.</strong> {{ $option->option_text }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error("answers.{$question->id}")<p class="mt-2 pl-10 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div>
                <p class="text-xs font-bold text-slate-800">{{ $quiz->questions->count() }} soal pilihan ganda</p>
                <p class="text-[11px] text-slate-400">Pastikan semua butir soal terisi sebelum mengirim jawaban.</p>
            </div>
            <button type="submit" id="submit-btn" class="rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2"
                onclick="return confirm('Yakin ingin mengumpulkan jawaban? Jawaban tidak dapat diubah setelah dikumpulkan.')">
                Kumpulkan Jawaban
            </button>
        </div>
    </form>

    <script>
        (function() {
            // Durasi pengerjaan dalam detik
            const durationMinutes = {{ $quiz->duration_minutes }};
            // Cek batas deadline
            const deadlineTime = new Date("{{ $quiz->deadline_date->format('Y-m-d H:i:s') }}").getTime();
            const nowTime = new Date().getTime();
            const secondsUntilDeadline = Math.max(0, Math.floor((deadlineTime - nowTime) / 1000));
            
            // Batasi dengan durasi ujian atau batas deadline, mana yang lebih cepat
            let totalSeconds = Math.min(durationMinutes * 60, secondsUntilDeadline);
            if (totalSeconds <= 0) {
                totalSeconds = durationMinutes * 60;
            }

            const timerDisplay = document.getElementById('timer-display');
            const timerContainer = document.getElementById('cbt-timer');
            const form = document.getElementById('quiz-form');

            function updateTimer() {
                const minutes = Math.floor(totalSeconds / 60);
                const seconds = totalSeconds % 60;

                timerDisplay.textContent = 
                    String(minutes).padStart(2, '0') + ':' + 
                    String(seconds).padStart(2, '0');

                if (totalSeconds <= 300) { // Kurang dari 5 menit
                    timerContainer.classList.remove('bg-slate-900');
                    timerContainer.classList.add('bg-rose-700', 'animate-pulse');
                }

                if (totalSeconds <= 0) {
                    clearInterval(timerInterval);
                    if (window.openModal) {
                        window.openModal({
                            title: 'Waktu Ujian Habis',
                            message: 'Waktu pengerjaan ujian telah berakhir. Seluruh lembar jawaban Anda akan otomatis dikumpulkan ke server.',
                            confirmText: 'Kumpulkan Sekarang',
                            cancelText: null,
                            type: 'warning',
                            onConfirm: () => form.submit()
                        });
                        setTimeout(() => form.submit(), 3500);
                    } else {
                        form.submit();
                    }
                } else {
                    totalSeconds--;
                }
            }

            updateTimer();
            const timerInterval = setInterval(updateTimer, 1000);
        })();
    </script>
@endsection
