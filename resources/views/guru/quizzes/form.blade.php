@extends('layouts.app')

@section('title', $quiz->exists ? 'Edit Evaluasi' : ($quiz->type === 'uts' ? 'Buat UTS' : ($quiz->type === 'uas' ? 'Buat UAS' : 'Buat Kuis')))

@section('content')
    <div class="mb-7">
        <a href="{{ route('guru.schedules.show', $schedule) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ $schedule->subject->subject_name }} · Kelas {{ $schedule->schoolClass->class_name }}</span>
        </a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            @if($quiz->exists)
                Edit Evaluasi
            @elseif($quiz->type === 'uts')
                Buat Ujian Tengah Semester (UTS)
            @elseif($quiz->type === 'uas')
                Buat Ujian Akhir Semester (UAS)
            @else
                Buat Kuis Pilihan Ganda
            @endif
        </h1>
        <p class="mt-1 text-xs text-slate-500">Tentukan batas waktu (deadline) dan durasi pengerjaan yang wajib dipatuhi siswa.</p>
    </div>

    <form method="POST" action="{{ $quiz->exists ? route('guru.quizzes.update', $quiz) : route('guru.schedules.quizzes.store', $schedule) }}" class="max-w-4xl space-y-8" id="quiz-form">
        @csrf
        @if ($quiz->exists)
            @method('PUT')
        @endif

        {{-- Info dasar kuis / UTS / UAS --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-8">
            <h2 class="mb-5 text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Ujian / Evaluasi</h2>
            <div class="grid gap-5">
                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-1">
                        <label for="type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Jenis Evaluasi</label>
                        <select id="type" name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                            <option value="kuis" @selected(old('type', $quiz->type ?: 'kuis') === 'kuis')>Kuis Harian</option>
                            <option value="uts" @selected(old('type', $quiz->type) === 'uts')>Ujian Tengah Semester (UTS)</option>
                            <option value="uas" @selected(old('type', $quiz->type) === 'uas')>Ujian Akhir Semester (UAS)</option>
                        </select>
                        @error('type')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="title" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul Ujian / Kuis</label>
                        <input id="title" name="title" value="{{ old('title', $quiz->title) }}" required maxlength="255"
                            placeholder="Contoh: UTS Matematika Semester Ganjil"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                        @error('title')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi / Petunjuk Pengerjaan <span class="text-slate-400 font-normal lowercase">(opsional)</span></label>
                    <textarea id="description" name="description" rows="3" maxlength="5000"
                        placeholder="Contoh: Pilihlah satu jawaban yang paling tepat. Dilarang bekerja sama atau membuka catatan."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">{{ old('description', $quiz->description) }}</textarea>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="deadline_date" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Batas Waktu Pengerjaan (Deadline)</label>
                        <input id="deadline_date" name="deadline_date" type="datetime-local" value="{{ old('deadline_date', $quiz->deadline_date?->format('Y-m-d\TH:i')) }}" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                        <p class="mt-1 text-[11px] text-slate-400">Setelah waktu ini, siswa tidak dapat lagi mengumpulkan jawaban.</p>
                        @error('deadline_date')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="duration_minutes" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Durasi Pengerjaan (Menit)</label>
                        <input id="duration_minutes" name="duration_minutes" type="number" min="1" max="480" value="{{ old('duration_minutes', $quiz->duration_minutes ?? 60) }}" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                        <p class="mt-1 text-[11px] text-slate-400">Contoh: 60 atau 90 menit (timer otomatis).</p>
                        @error('duration_minutes')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar soal --}}
        <div id="questions-container" class="space-y-5">
            @php
                $existingQuestions = $quiz->exists ? $quiz->questions : collect();
            @endphp

            @if ($existingQuestions->isEmpty())
                @include('guru.quizzes._question', ['qIndex' => 0, 'question' => null])
            @else
                @foreach ($existingQuestions as $qIndex => $question)
                    @include('guru.quizzes._question', ['qIndex' => $qIndex, 'question' => $question])
                @endforeach
            @endif
        </div>

        <button type="button" id="add-question" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50">
            <span class="text-base leading-none font-bold text-emerald-700">+</span> Tambah butir soal
        </button>

        @error('questions')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror

        <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
            <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-800">
                {{ $quiz->exists ? 'Simpan perubahan' : 'Terbitkan Sekarang' }}
            </button>
            <a href="{{ route('guru.schedules.show', $schedule) }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
        </div>
    </form>

    <template id="question-template">
        @include('guru.quizzes._question', ['qIndex' => '__INDEX__', 'question' => null])
    </template>

    <script>
        let questionCount = {{ $existingQuestions->count() ?: 1 }};

        document.getElementById('add-question').addEventListener('click', function () {
            const template = document.getElementById('question-template').innerHTML
                .replace(/__INDEX__/g, questionCount);
            const wrapper = document.createElement('div');
            wrapper.innerHTML = template;
            document.getElementById('questions-container').appendChild(wrapper.firstElementChild);
            questionCount++;
        });

        document.getElementById('questions-container').addEventListener('click', function (e) {
            if (e.target.matches('[data-remove-question]')) {
                const block = e.target.closest('[data-question-block]');
                if (document.querySelectorAll('[data-question-block]').length > 1) {
                    block.remove();
                }
            }
            if (e.target.matches('[data-add-option]')) {
                const qIndex = e.target.dataset.addOption;
                const container = document.querySelector(`[data-options-container="${qIndex}"]`);
                const optionCount = container.querySelectorAll('[data-option-row]').length;
                if (optionCount < 4) {
                    const row = buildOptionRow(qIndex, optionCount);
                    container.appendChild(row);
                }
            }
            if (e.target.matches('[data-remove-option]')) {
                const row = e.target.closest('[data-option-row]');
                const container = row.closest('[data-options-container]');
                if (container.querySelectorAll('[data-option-row]').length > 2) {
                    row.remove();
                }
            }
        });

        function buildOptionRow(qIndex, oIndex) {
            const div = document.createElement('div');
            div.setAttribute('data-option-row', '');
            div.className = 'flex items-center gap-2';
            div.innerHTML = `
                <input type="radio" name="questions[${qIndex}][correct_option]" value="${oIndex}" class="mt-0.5 shrink-0 accent-emerald-700" required>
                <input type="text" name="questions[${qIndex}][options][${oIndex}][option_text]" placeholder="Opsi ${String.fromCharCode(65 + oIndex)}" required maxlength="500"
                    class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-2xs outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                <button type="button" data-remove-option class="text-rose-600 hover:underline text-xs font-semibold">Hapus</button>
            `;
            return div;
        }
    </script>
@endsection
