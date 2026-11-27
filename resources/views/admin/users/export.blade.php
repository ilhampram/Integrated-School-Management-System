@extends('layouts.app')

@section('title', 'Ekspor Pengguna')

@section('content')
    <div class="mb-7"><a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← Pengguna</a><h1 class="mt-3 text-3xl font-semibold text-[#173b31]">Ekspor pengguna ke CSV</h1></div>

    <form method="POST" action="{{ route('admin.users.export.download') }}" class="max-w-2xl border-y border-[#dce5dc] bg-white px-5 py-6 sm:px-8">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="role" class="mb-2 block text-sm font-medium text-[#273a31]">Role</label>
                <select id="role" name="role" required class="w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">
                    <option value="siswa" @selected(old('role','siswa')==='siswa')>Siswa</option>
                    <option value="guru" @selected(old('role')==='guru')>Guru</option>
                    <option value="admin" @selected(old('role')==='admin')>Admin</option>
                </select>
                @error('role')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="class_id" class="mb-2 block text-sm font-medium text-[#273a31]">Filter kelas <span class="font-normal text-[#748178]">(opsional)</span></label>
                <select id="class_id" name="class_id" class="w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">
                    <option value="">— Semua kelas —</option>
                    @foreach ($classes as $schoolClass)
                        <option value="{{ $schoolClass->id }}" @selected((string) old('class_id') === (string) $schoolClass->id)>{{ $schoolClass->class_name }} · {{ $schoolClass->academic_year }}</option>
                    @endforeach
                </select>
                @error('class_id')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
            </div>
        </div>

        <p class="mt-4 text-xs text-[#748178]">File CSV akan terunduh langsung dan dapat dibuka di Microsoft Excel, Google Sheets, atau aplikasi spreadsheet lainnya. Kolom password tidak disertakan dalam ekspor.</p>

        <div class="mt-7 flex flex-wrap gap-3 border-t border-[#e7ede7] pt-5">
            <button type="submit" class="rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">↓ Unduh CSV</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-md border border-[#cbd7ce] px-4 py-2.5 text-sm font-medium text-[#365346] hover:bg-[#f5f8f4]">Batal</a>
        </div>
    </form>
@endsection
