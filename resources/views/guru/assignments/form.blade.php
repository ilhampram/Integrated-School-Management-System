@extends('layouts.app')

@section('title', $assignment->exists ? 'Edit Tugas' : 'Buat Tugas')

@section('content')
    <div class="mb-7"><a href="{{ route('guru.schedules.show', $schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $schedule->subject->subject_name }} · {{ $schedule->schoolClass->class_name }}</a><h1 class="mt-3 text-3xl font-semibold text-[#173b31]">{{ $assignment->exists ? 'Edit tugas' : 'Buat tugas' }}</h1></div>
    <form method="POST" action="{{ $assignment->exists ? route('guru.assignments.update', $assignment) : route('guru.schedules.assignments.store', $schedule) }}" class="max-w-3xl border-y border-[#dce5dc] bg-white px-5 py-6 sm:px-8">
        @csrf @if ($assignment->exists) @method('PUT') @endif
        <div class="grid gap-5">
            <div><label for="title" class="mb-2 block text-sm font-medium text-[#273a31]">Judul tugas</label><input id="title" name="title" value="{{ old('title', $assignment->title) }}" required maxlength="255" class="w-full rounded-md border border-[#cbd7ce] px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">@error('title')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror</div>
            <div><label for="instruction" class="mb-2 block text-sm font-medium text-[#273a31]">Instruksi</label><textarea id="instruction" name="instruction" rows="6" required maxlength="10000" class="w-full rounded-md border border-[#cbd7ce] px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">{{ old('instruction', $assignment->instruction) }}</textarea>@error('instruction')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror</div>
            <div class="max-w-sm"><label for="deadline_date" class="mb-2 block text-sm font-medium text-[#273a31]">Batas pengumpulan</label><input id="deadline_date" name="deadline_date" type="datetime-local" value="{{ old('deadline_date', $assignment->deadline_date?->format('Y-m-d\\TH:i')) }}" required class="w-full rounded-md border border-[#cbd7ce] px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">@error('deadline_date')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror</div>
        </div>
        <div class="mt-7 flex flex-wrap gap-3 border-t border-[#e7ede7] pt-5"><button type="submit" class="rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">{{ $assignment->exists ? 'Simpan perubahan' : 'Terbitkan tugas' }}</button><a href="{{ route('guru.schedules.show', $schedule) }}" class="rounded-md border border-[#cbd7ce] px-4 py-2.5 text-sm font-medium text-[#365346] hover:bg-[#f5f8f4]">Batal</a></div>
    </form>
@endsection