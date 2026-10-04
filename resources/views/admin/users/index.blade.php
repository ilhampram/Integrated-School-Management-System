@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-[#527064]">Data master</p><h1 class="mt-1 text-3xl font-semibold text-[#173b31]">Pengguna</h1></div>
        <a href="{{ route('admin.users.create') }}" class="rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">+ Tambah pengguna</a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-5 flex max-w-xl gap-2">
        <label for="search" class="sr-only">Cari pengguna</label>
        <input id="search" name="search" value="{{ $search }}" type="search" placeholder="Cari nama atau email" class="min-w-0 flex-1 rounded-md border border-[#cbd7ce] bg-white px-3.5 py-2.5 text-sm outline-none focus:border-[#2d7057] focus:ring-2 focus:ring-[#2d7057]/20">
        <button class="rounded-md border border-[#b7c8bb] px-4 py-2.5 text-sm font-medium text-[#365346] hover:bg-white">Cari</button>
    </form>

    <div class="overflow-x-auto border-y border-[#dce5dc] bg-white">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]"><tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
                @forelse ($users as $user)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3.5">{{ $user->email }}</td>
                        <td class="px-4 py-3.5"><span class="inline-flex rounded-sm bg-[#edf4ee] px-2 py-1 text-xs font-semibold capitalize text-[#365346]">{{ $user->role }}</span></td>
                        <td class="px-4 py-3.5">{{ $user->schoolClass?->class_name ?? '—' }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-[#205640] underline underline-offset-4">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="ml-3 inline" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-medium text-[#a13d32] underline underline-offset-4">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-[#748178]">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
@endsection