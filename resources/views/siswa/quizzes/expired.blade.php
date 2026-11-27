@extends('layouts.app')

@section('title', $quiz->title . ' – Sudah Berakhir')

@section('content')
    <div class="mb-7 border-b border-[#dce5dc] pb-6">
        <a href="{{ route('siswa.schedules.show', $quiz->schedule) }}" class="text-sm font-medium text-[#527064] hover:text-[#205640]">← {{ $quiz->schedule->subject->subject_name }} · {{ $quiz->schedule->schoolClass->class_name }}</a>
        <h1 class="mt-4 text-3xl font-semibold text-[#173b31]">{{ $quiz->title }}</h1>
    </div>
    <div class="border-y border-[#dce5dc] bg-white px-5 py-8 text-center">
        <p class="text-lg font-semibold text-[#a13d32]">Batas pengerjaan kuis telah berakhir</p>
        <p class="mt-2 text-sm text-[#65746d]">Tenggat {{ $quiz->deadline_date->format('d/m/Y H:i') }}</p>
    </div>
@endsection
