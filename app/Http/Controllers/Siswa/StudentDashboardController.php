<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $today = $days[(int) now()->format('N')];

        $classSchedules = Schedule::query()
            ->where('class_id', $student->class_id)
            ->with(['subject', 'teacher'])
            ->orderByRaw("CASE day WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time')
            ->get();
        $todaySchedules = $classSchedules->where('day', $today)->values();

        $upcomingAssignments = Assignment::query()
            ->whereHas('schedule', fn ($query) => $query->where('class_id', $student->class_id))
            ->where('deadline_date', '>=', now())
            ->with([
                'schedule.subject',
                'submissions' => fn ($query) => $query->where('student_id', $student->id),
            ])
            ->orderBy('deadline_date')
            ->limit(5)
            ->get();

        return view('siswa.dashboard', [
            'studentClass' => $student->schoolClass,
            'today' => $today,
            'classSchedules' => $classSchedules,
            'todaySchedules' => $todaySchedules,
            'upcomingAssignments' => $upcomingAssignments,
        ]);
    }

    public function show(Request $request, Schedule $schedule): View
    {
        $student = $request->user();

        $schedule = Schedule::query()
            ->where('class_id', $student->class_id)
            ->whereKey($schedule->id)
            ->with([
                'schoolClass',
                'subject',
                'teacher',
                'materials',
                'assignments.submissions' => fn ($query) => $query->where('student_id', $student->id),
                'quizzes.submissions' => fn ($query) => $query->where('student_id', $student->id),
            ])
            ->firstOrFail();

        return view('siswa.schedules.show', compact('schedule'));
    }
}
