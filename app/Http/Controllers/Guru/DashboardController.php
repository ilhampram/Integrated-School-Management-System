<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $schedules = Schedule::query()
            ->where('teacher_id', $request->user()->id)
            ->with(['schoolClass', 'subject'])
            ->withCount(['materials', 'assignments'])
            ->orderByRaw("CASE day WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time')
            ->get();

        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $today = $days[(int) now()->format('N')];

        return view('guru.dashboard', compact('schedules', 'today'));
    }

    public function show(Request $request, Schedule $schedule): View
    {
        $schedule = Schedule::query()
            ->where('teacher_id', $request->user()->id)
            ->whereKey($schedule->id)
            ->with([
                'schoolClass',
                'subject',
                'materials',
                'assignments' => fn ($query) => $query->withCount('submissions'),
                'quizzes' => fn ($query) => $query->withCount('submissions'),
            ])
            ->withCount(['materials', 'assignments', 'attendances', 'quizzes'])
            ->firstOrFail();

        return view('guru.schedules.show', compact('schedule'));
    }
}
