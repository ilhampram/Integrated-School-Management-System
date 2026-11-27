@extends('layouts.app')

@section('title', 'Unggah Materi')

@section('content')
    <div class="mb-7"><a href="{{ route('guru.schedules.show', $schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $schedule->subject->subject_name }} · {{ $schedule->schoolClass->class_name }}</a><h1 class="mt-3 text-3xl font-semibold text-[#173b31]">Unggah materi</h1></div>
    <form method="POST" action="{{ route('guru.schedules.materials.store', $schedule) }}" enctype="multipart/form-data" class="max-w-3xl border-y border-[#dce5dc] bg-white px-5 py-6 sm:px-8">
        @csrf
        <div class="grid gap-5">
            <div><label for="title" class="mb-2 block text-sm font-medium text-[#273a31]">Judul materi</label><input id="title" name="title" value="{{ old('title') }}" required maxlength="255" class="w-full rounded-md border border-[#cbd7ce] px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">@error('title')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror</div>
            <div><label for="description" class="mb-2 block text-sm font-medium text-[#273a31]">Deskripsi <span class="font-normal text-[#748178]">(opsional)</span></label><textarea id="description" name="description" rows="4" maxlength="5000" class="w-full rounded-md border border-[#cbd7ce] px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">{{ old('description') }}</textarea>@error('description')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror</div>
            <div><label for="file" class="mb-2 block text-sm font-medium text-[#273a31]">File materi</label><input id="file" name="file" type="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.jpg,.jpeg,.png,.mp4,.mov,.avi,.webm" class="block w-full rounded-md border border-[#cbd7ce] bg-white text-sm text-[#526158] file:mr-4 file:border-0 file:bg-[#edf4ee] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#205640] hover:file:bg-[#e5eee5]"> <p class="mt-2 text-xs text-[#748178]">PDF, Office, ZIP, JPG, PNG, atau Video (MP4, MOV, AVI, WebM) · Maksimal 50 MB</p>@error('file')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror</div>
        </div>
        <div class="mt-7 flex flex-wrap gap-3 border-t border-[#e7ede7] pt-5"><button type="submit" class="rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">Unggah materi</button><a href="{{ route('guru.schedules.show', $schedule) }}" class="rounded-md border border-[#cbd7ce] px-4 py-2.5 text-sm font-medium text-[#365346] hover:bg-[#f5f8f4]">Batal</a></div>
    </form>
@endsection