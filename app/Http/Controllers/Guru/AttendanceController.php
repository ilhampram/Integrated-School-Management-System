<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function edit(Request $request, Schedule $schedule): View
    {
        $schedule = $this->ownedSchedule($request, $schedule);
        $date = Validator::validate(
            ['date' => $request->query('date', now()->toDateString())],
            ['date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today']],
        )['date'];
        $students = $schedule->schoolClass->students()->orderBy('name')->get();
        $attendances = Attendance::query()
            ->where('schedule_id', $schedule->id)
            ->whereDate('date', $date)
            ->get()
            ->keyBy('student_id');

        return view('guru.attendance.edit', compact('schedule', 'students', 'attendances', 'date'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule = $this->ownedSchedule($request, $schedule);
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'attendances' => ['required', 'array'],
            'attendances.*' => ['required', Rule::in(['hadir', 'izin', 'sakit', 'alpa'])],
        ]);

        $studentIds = $schedule->schoolClass->students()->pluck('users.id')->map(fn ($id): int => (int) $id)->all();
        $submittedIds = array_map('intval', array_keys($data['attendances']));

        if (array_diff($studentIds, $submittedIds) !== [] || array_diff($submittedIds, $studentIds) !== []) {
            throw ValidationException::withMessages([
                'attendances' => 'Daftar siswa presensi tidak sesuai dengan kelas pada jadwal ini.',
            ]);
        }

        DB::transaction(function () use ($data, $schedule, $studentIds): void {
            foreach ($studentIds as $studentId) {
                $attendance = Attendance::query()
                    ->where('schedule_id', $schedule->id)
                    ->where('student_id', $studentId)
                    ->whereDate('date', $data['date'])
                    ->first();

                if ($attendance) {
                    $attendance->update(['status' => $data['attendances'][$studentId]]);
                } else {
                    Attendance::create([
                        'schedule_id' => $schedule->id,
                        'student_id' => $studentId,
                        'date' => $data['date'],
                        'status' => $data['attendances'][$studentId],
                    ]);
                }
            }
        });

        return redirect()
            ->route('guru.schedules.attendance.edit', ['schedule' => $schedule, 'date' => $data['date']])
            ->with('status', 'Presensi berhasil disimpan.');
    }

    private function ownedSchedule(Request $request, Schedule $schedule): Schedule
    {
        return Schedule::query()
            ->where('teacher_id', $request->user()->id)
            ->whereKey($schedule->id)
            ->with('schoolClass')
            ->firstOrFail();
    }
}
