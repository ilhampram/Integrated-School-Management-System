<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'studentCount' => User::where('role', 'siswa')->count(),
            'teacherCount' => User::where('role', 'guru')->count(),
            'classCount' => SchoolClass::count(),
            'subjectCount' => Subject::count(),
            'scheduleCount' => Schedule::count(),
            'recentSchedules' => Schedule::with(['schoolClass', 'subject', 'teacher'])
                ->orderByRaw("CASE day WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
                ->orderBy('start_time')
                ->limit(6)
                ->get(),
        ]);
    }
}
