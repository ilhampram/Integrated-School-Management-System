<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $schedules = Schedule::query()
            ->with(['schoolClass', 'subject', 'teacher'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('day', 'like', "%{$search}%")
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('class_name', 'like', "%{$search}%"))
                    ->orWhereHas('subject', fn ($subjectQuery) => $subjectQuery->where('subject_name', 'like', "%{$search}%"))
                    ->orWhereHas('teacher', fn ($teacherQuery) => $teacherQuery->where('name', 'like', "%{$search}%"));
            })
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.schedules.index', compact('schedules', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.schedules.form', $this->formData(new Schedule));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Schedule::create($this->validatedData($request));

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Schedule $schedule): View
    {
        return view('admin.schedules.form', $this->formData($schedule));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule->update($this->validatedData($request, $schedule));

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->attendances()->exists() || $schedule->materials()->exists() || $schedule->assignments()->exists()) {
            return back()->withErrors(['schedule' => 'Jadwal memiliki presensi, materi, atau tugas sehingga tidak dapat dihapus.']);
        }

        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal berhasil dihapus.');
    }

    private function formData(Schedule $schedule): array
    {
        return [
            'schedule' => $schedule,
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'subjects' => Subject::orderBy('subject_name')->get(),
            'teachers' => User::where('role', 'guru')->orderBy('name')->get(),
            'days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
        ];
    }

    private function validatedData(Request $request, ?Schedule $schedule = null): array
    {
        $data = $request->validate([
            'class_id' => ['required', 'integer', Rule::exists('classes', 'id')],
            'subject_id' => ['required', 'integer', Rule::exists('subjects', 'id')],
            'teacher_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'guru')],
            'day' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $overlappingSchedules = Schedule::query()
            ->where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->when($schedule, fn ($query) => $query->whereKeyNot($schedule->getKey()));

        if ((clone $overlappingSchedules)->where('class_id', $data['class_id'])->exists()) {
            throw ValidationException::withMessages([
                'start_time' => 'Kelas tersebut sudah memiliki jadwal pada rentang waktu ini.',
            ]);
        }

        if ((clone $overlappingSchedules)->where('teacher_id', $data['teacher_id'])->exists()) {
            throw ValidationException::withMessages([
                'teacher_id' => 'Guru tersebut sudah mengajar pada rentang waktu ini.',
            ]);
        }

        return $data;
    }
}
