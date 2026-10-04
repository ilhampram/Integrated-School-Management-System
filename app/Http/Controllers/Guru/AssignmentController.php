<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function create(Request $request, Schedule $schedule): View
    {
        $schedule = $this->ownedSchedule($request, $schedule);

        return view('guru.assignments.form', [
            'assignment' => new Assignment,
            'schedule' => $schedule,
        ]);
    }

    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule = $this->ownedSchedule($request, $schedule);
        $schedule->assignments()->create($this->validatedData($request));

        return redirect()->route('guru.schedules.show', $schedule)->with('status', 'Tugas berhasil dibuat.');
    }

    public function edit(Request $request, Assignment $assignment): View
    {
        $assignment = $this->ownedAssignment($request, $assignment);

        return view('guru.assignments.form', [
            'assignment' => $assignment,
            'schedule' => $assignment->schedule,
        ]);
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment = $this->ownedAssignment($request, $assignment);
        $assignment->update($this->validatedData($request));

        return redirect()->route('guru.schedules.show', $assignment->schedule)->with('status', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment = $this->ownedAssignment($request, $assignment);

        if ($assignment->submissions()->exists()) {
            return back()->withErrors(['assignment' => 'Tugas dengan submission siswa tidak dapat dihapus.']);
        }

        $schedule = $assignment->schedule;
        $assignment->delete();

        return redirect()->route('guru.schedules.show', $schedule)->with('status', 'Tugas berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instruction' => ['required', 'string', 'max:10000'],
            'deadline_date' => ['required', 'date_format:Y-m-d\\TH:i'],
        ]);
    }

    private function ownedSchedule(Request $request, Schedule $schedule): Schedule
    {
        return Schedule::query()
            ->where('teacher_id', $request->user()->id)
            ->whereKey($schedule->id)
            ->firstOrFail();
    }

    private function ownedAssignment(Request $request, Assignment $assignment): Assignment
    {
        return Assignment::query()
            ->whereKey($assignment->id)
            ->whereHas('schedule', fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->firstOrFail();
    }
}
