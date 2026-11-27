{{-- Partial: single question block. Used in form and template. --}}
<div data-question-block class="border-y border-[#dce5dc] bg-white px-5 py-6 sm:px-8">
    <div class="mb-4 flex items-center justify-between gap-3">
        <h3 class="text-sm font-semibold text-[#234c3a]">Soal #<span class="question-number"></span></h3>
        <button type="button" data-remove-question class="text-xs font-medium text-[#a13d32] hover:underline">Hapus soal</button>
    </div>

    <div class="mb-4">
        <label class="mb-2 block text-sm font-medium text-[#273a31]">Pertanyaan</label>
        <textarea name="questions[{{ $qIndex }}][question_text]" rows="3" required maxlength="2000"
            class="w-full rounded-md border border-[#cbd7ce] px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20"
            placeholder="Tuliskan pertanyaan di sini...">{{ old("questions.{$qIndex}.question_text", $question?->question_text) }}</textarea>
        @error("questions.{$qIndex}.question_text")<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
    </div>

    <p class="mb-3 text-xs font-medium text-[#527064]">Pilih radio di kiri untuk menandai jawaban yang benar</p>

    <div data-options-container="{{ $qIndex }}" class="space-y-2.5">
        @php
            $existingOptions = $question?->options ?? collect();
            $correctOptionIndex = $existingOptions->search(fn ($o) => $o->is_correct);
        @endphp

        @if ($existingOptions->isEmpty())
            @foreach (range(0, 3) as $oIndex)
                <div data-option-row class="flex items-center gap-2">
                    <input type="radio" name="questions[{{ $qIndex }}][correct_option]" value="{{ $oIndex }}"
                        class="mt-0.5 shrink-0 accent-[#205640]" required
                        {{ old("questions.{$qIndex}.correct_option", -1) == $oIndex ? 'checked' : '' }}>
                    <input type="text" name="questions[{{ $qIndex }}][options][{{ $oIndex }}][option_text]"
                        placeholder="Opsi {{ chr(65 + $oIndex) }}" required maxlength="500"
                        value="{{ old("questions.{$qIndex}.options.{$oIndex}.option_text") }}"
                        class="flex-1 rounded-md border border-[#cbd7ce] px-3 py-2 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">
                    <button type="button" data-remove-option class="text-xs font-medium text-[#a13d32] hover:underline">Hapus</button>
                </div>
            @endforeach
        @else
            @foreach ($existingOptions as $oIndex => $option)
                <div data-option-row class="flex items-center gap-2">
                    <input type="radio" name="questions[{{ $qIndex }}][correct_option]" value="{{ $oIndex }}"
                        class="mt-0.5 shrink-0 accent-[#205640]" required
                        {{ $correctOptionIndex === $oIndex ? 'checked' : '' }}>
                    <input type="text" name="questions[{{ $qIndex }}][options][{{ $oIndex }}][option_text]"
                        placeholder="Opsi {{ chr(65 + $oIndex) }}" required maxlength="500"
                        value="{{ old("questions.{$qIndex}.options.{$oIndex}.option_text", $option->option_text) }}"
                        class="flex-1 rounded-md border border-[#cbd7ce] px-3 py-2 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">
                    <button type="button" data-remove-option class="text-xs font-medium text-[#a13d32] hover:underline">Hapus</button>
                </div>
            @endforeach
        @endif
    </div>

    <button type="button" data-add-option="{{ $qIndex }}"
        class="mt-3 text-xs font-semibold text-[#205640] hover:underline">+ Tambah opsi</button>

    @error("questions.{$qIndex}.correct_option")<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
    @error("questions.{$qIndex}.options")<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
</div>
