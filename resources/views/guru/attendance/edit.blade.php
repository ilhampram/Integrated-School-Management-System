@extends('layouts.app')

@section('title', 'Presensi Siswa')

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6"><a href="{{ route('guru.schedules.show', $schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $schedule->subject->subject_name }} · {{ $schedule->schoolClass->class_name }}</a><h1 class="mt-3 text-3xl font-semibold text-[#173b31]">Presensi siswa</h1><p class="mt-2 text-sm text-[#65746d]">{{ $schedule->day }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</p></div>
    <form method="GET" action="{{ route('guru.schedules.attendance.edit', $schedule) }}" class="mb-5 flex max-w-sm items-end gap-3"><div class="flex-1"><label for="date" class="mb-2 block text-sm font-medium text-[#273a31]">Tanggal pertemuan</label><input id="date" name="date" type="date" max="{{ now()->toDateString() }}" value="{{ $date }}" required class="w-full rounded-md border border-[#cbd7ce] bg-white px-3.5 py-2.5 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20"></div><button class="rounded-md border border-[#b7c8bb] px-4 py-2.5 text-sm font-medium text-[#365346] hover:bg-white">Tampilkan</button></form>
    <form method="POST" action="{{ route('guru.schedules.attendance.update', $schedule) }}" class="border-y border-[#dce5dc] bg-white">
        @csrf @method('PUT')<input type="hidden" name="date" value="{{ $date }}">
        <div class="overflow-x-auto"><table class="w-full min-w-[38rem] text-left text-sm"><thead class="bg-[#f5f8f4] text-xs uppercase tracking-wide text-[#65746d]"><tr><th class="px-4 py-3">Nama siswa</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Status kehadiran</th></tr></thead><tbody class="divide-y divide-[#e7ede7] text-[#34463b]">
            @forelse ($students as $student)
                <tr><td class="px-4 py-3.5 font-medium">{{ $student->name }}</td><td class="px-4 py-3.5">{{ $student->email }}</td><td class="px-4 py-3.5"><label class="sr-only" for="attendance-{{ $student->id }}">Status {{ $student->name }}</label><select id="attendance-{{ $student->id }}" name="attendances[{{ $student->id }}]" required class="w-full max-w-52 rounded-md border border-[#cbd7ce] bg-white px-3 py-2 text-sm focus:border-[#2d7057] focus:outline-none focus:ring-2 focus:ring-[#2d7057]/20">@foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $value => $label)<option value="{{ $value }}" @selected(old('attendances.'.$student->id, $attendances->get($student->id)?->status ?? 'hadir') === $value)>{{ $label }}</option>@endforeach</select></td></tr>
            @empty
                <tr><td colspan="3" class="px-4 py-10 text-center text-[#748178]">Belum ada siswa yang terdaftar di kelas ini.</td></tr>
            @endforelse
        </tbody></table></div>
        @if ($students->isNotEmpty())<div class="flex justify-end border-t border-[#e7ede7] px-4 py-4"><button type="submit" class="rounded-md bg-[#205640] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b31]">Simpan presensi</button></div>@endif
    </form>
@endsection