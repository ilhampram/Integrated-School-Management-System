@extends('layouts.app')

@section('title', 'Import Pengguna')

@section('content')
    <div class="mb-7"><a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← Pengguna</a><h1 class="mt-3 text-3xl font-semibold text-[#173b31]">Import pengguna dari CSV</h1></div>

    <div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_minmax(20rem,0.6fr)]">
        <form method="POST" action="{{ route('admin.users.import.store') }}" enctype="multipart/form-data" class="border-y border-[#dce5dc] bg-white px-5 py-6 sm:px-8">
            @csrf
            <div class="grid gap-5">
                <div>
                    <label for="role" class="mb-2 block text-sm font-medium text-[#273a31]">Role pengguna yang diimpor</label>
                    <select id="role" name="role" required class="w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">
                        <option value="siswa" @selected(old('role','siswa')==='siswa')>Siswa</option>
                        <option value="guru" @selected(old('role')==='guru')>Guru</option>
                    </select>
                    @error('role')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="class_id" class="mb-2 block text-sm font-medium text-[#273a31]">Kelas <span class="font-normal text-[#748178]">(wajib jika siswa)</span></label>
                    <select id="class_id" name="class_id" class="w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">
                        <option value="">— Tanpa kelas —</option>
                        @foreach ($classes as $schoolClass)
                            <option value="{{ $schoolClass->id }}" @selected((string) old('class_id') === (string) $schoolClass->id)>{{ $schoolClass->class_name }} · {{ $schoolClass->academic_year }}</option>
                        @endforeach
                    </select>
                    @error('class_id')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="file" class="mb-2 block text-sm font-medium text-[#273a31]">File CSV</label>
                    <input id="file" name="file" type="file" required accept=".csv,.txt"
                        class="block w-full rounded-md border border-[#cbd7ce] bg-white text-sm text-[#526158] file:mr-4 file:border-0 file:bg-[#edf4ee] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#205640] hover:file:bg-[#e5eee5]">
                    <p class="mt-2 text-xs text-[#748178]">Format CSV · Maksimal 2 MB</p>
                    @error('file')<p class="mt-1 text-sm text-[#a13d32]">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-7 flex flex-wrap gap-3 border-t border-[#e7ede7] pt-5">
                <button type="submit" class="rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">Import sekarang</button>
                <a href="{{ route('admin.users.index') }}" class="rounded-md border border-[#cbd7ce] px-4 py-2.5 text-sm font-medium text-[#365346] hover:bg-[#f5f8f4]">Batal</a>
            </div>
        </form>

        <aside class="space-y-5">
            <div class="border-y border-[#dce5dc] bg-white px-5 py-5">
                <h2 class="mb-3 text-sm font-semibold text-[#234c3a]">Format CSV yang diharapkan</h2>
                <p class="mb-3 text-xs text-[#748178]">Baris pertama harus berisi header. Kolom <code class="rounded bg-[#f0f4ef] px-1 py-0.5">name</code> dan <code class="rounded bg-[#f0f4ef] px-1 py-0.5">email</code> wajib. Kolom <code class="rounded bg-[#f0f4ef] px-1 py-0.5">password</code> opsional — jika kosong, password default: <em>nama-slug + 123</em>.</p>
                <pre class="overflow-x-auto rounded-md bg-[#f0f4ef] px-4 py-3 text-xs text-[#34463b]">name,email,password
Budi Santoso,budi@sekolah.sch.id,pass123
Siti Rahayu,siti@sekolah.sch.id,</pre>
                <a href="{{ route('admin.users.template') }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-[#205640] underline underline-offset-4">
                    ↓ Unduh template CSV
                </a>
            </div>

            <div class="border-y border-[#dce5dc] bg-[#fffbeb] px-5 py-4">
                <p class="text-xs font-semibold text-[#8b6a27]">Catatan</p>
                <ul class="mt-2 space-y-1 text-xs text-[#6b5a2c]">
                    <li>• Email yang sudah terdaftar akan dilewati (tidak digandakan).</li>
                    <li>• Baris dengan email tidak valid atau nama kosong akan dilewati.</li>
                    <li>• Semua akun yang diimpor mendapatkan role dan kelas yang dipilih di form ini.</li>
                </ul>
            </div>
        </aside>
    </div>
@endsection
