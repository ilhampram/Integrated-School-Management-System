@extends('layouts.app')

@section('title', $assignment->title)

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6"><a href="{{ route('siswa.schedules.show', $assignment->schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $assignment->schedule->subject->subject_name }} · {{ $assignment->schedule->schoolClass->class_name }}</a><p class="mt-4 text-sm font-medium text-[#527064]">{{ $assignment->schedule->teacher->name }}</p><h1 class="mt-1 text-3xl font-semibold text-[#173b31]">{{ $assignment->title }}</h1><p class="mt-2 text-sm text-[#65746d]">Batas pengumpulan {{ $assignment->deadline_date->format('d/m/Y H:i') }}</p></div>
    <div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_minmax(20rem,0.75fr)]">
        <section aria-labelledby="instruction-heading"><h2 id="instruction-heading" class="mb-3 text-lg font-semibold text-[#234c3a]">Instruksi tugas</h2><div class="whitespace-pre-line border-y border-[#dce5dc] bg-white px-5 py-5 text-sm leading-7 text-[#34463b]">{{ $assignment->instruction }}</div></section>
        <section aria-labelledby="submission-heading"><h2 id="submission-heading" class="mb-3 text-lg font-semibold text-[#234c3a]">Pengumpulan jawaban</h2>
            @if ($submission)
                <div class="mb-5 border-l-4 border-[#2d7057] bg-[#e5eee5] px-4 py-3">
                    <p class="text-sm font-semibold text-[#234c3a]">Jawaban telah dikumpulkan</p>
                    <p class="mt-1 text-xs text-[#527064]">{{ $submission->submitted_at->format('d/m/Y H:i') }} ·
                        @if ($submission->grade !== null)
                            Nilai: {{ $submission->grade }}
                        @else
                            Menunggu penilaian
                        @endif
                    </p>
                </div>
            @endif
            @if (now()->greaterThan($assignment->deadline_date))
                <div class="border-y border-[#dce5dc] bg-white px-5 py-5">
                    <p class="text-sm font-semibold text-[#a13d32]">Batas waktu pengumpulan telah berakhir</p>
                    <p class="mt-1 text-xs text-[#748178]">Tugas ini sudah melewati tenggat pada {{ $assignment->deadline_date->format('d/m/Y H:i') }}. Pengumpulan tidak lagi diterima.</p>
                </div>
            @else
                <form method="POST" action="{{ route('siswa.assignments.submission.store', $assignment) }}" enctype="multipart/form-data" class="border-y border-[#dce5dc] bg-white px-5 py-5">
                    @csrf
                    <label for="file" class="mb-2 block text-sm font-medium text-[#273a31]">{{ $submission ? 'Unggah revisi jawaban' : 'Pilih file jawaban' }}</label>
                    <input id="file" name="file" type="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.jpg,.jpeg,.png" class="block w-full rounded-md border border-[#cbd7ce] bg-white text-sm text-[#526158] file:mr-4 file:border-0 file:bg-[#edf4ee] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#205640] hover:file:bg-[#e5eee5]">
                    <p class="mt-2 text-xs text-[#748178]">PDF, Office, ZIP, JPG, atau PNG · Maksimal 20 MB</p>
                    @error('file')<p class="mt-2 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
                    <button type="submit" class="mt-5 rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">{{ $submission ? 'Kirim revisi' : 'Kumpulkan jawaban' }}</button>
                </form>
            @endif
        </section>
    </div>
@endsection