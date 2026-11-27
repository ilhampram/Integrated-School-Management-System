<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function index(Request $request, Assignment $assignment): View
    {
        $assignment = $this->ownedAssignment($request, $assignment);
        $gradeSummary = $assignment->submissions()
            ->whereNotNull('grade')
            ->selectRaw('COUNT(*) AS graded_count, AVG(grade) AS average_grade')
            ->first();
        $submissionCount = $assignment->submissions()->count();
        $gradedCount = (int) ($gradeSummary?->graded_count ?? 0);
        $averageGrade = $gradeSummary?->average_grade === null ? null : (float) $gradeSummary->average_grade;

        $submissions = $assignment->submissions()
            ->with('student')
            ->orderBy('submitted_at')
            ->paginate(20);

        return view('guru.submissions.index', compact('assignment', 'submissions', 'submissionCount', 'gradedCount', 'averageGrade'));
    }

    public function download(Request $request, Submission $submission): StreamedResponse
    {
        $submission = $this->ownedSubmission($request, $submission);
        $extension = pathinfo($submission->file_path, PATHINFO_EXTENSION);
        $downloadName = Str::slug($submission->student->name).($extension !== '' ? '.'.$extension : '');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($submission->file_path, $downloadName);
    }

    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $submission = $this->ownedSubmission($request, $submission);
        $data = $request->validate([
            'grade' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        $submission->update(['grade' => $data['grade'] ?? null]);

        return redirect()
            ->route('guru.assignments.submissions.index', $submission->assignment)
            ->with('status', 'Nilai siswa berhasil disimpan.');
    }

    private function ownedAssignment(Request $request, Assignment $assignment): Assignment
    {
        return Assignment::query()
            ->whereKey($assignment->id)
            ->whereHas('schedule', fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->with(['schedule.schoolClass', 'schedule.subject'])
            ->firstOrFail();
    }

    private function ownedSubmission(Request $request, Submission $submission): Submission
    {
        return Submission::query()
            ->whereKey($submission->id)
            ->whereHas('assignment.schedule', fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->with(['student', 'assignment.schedule'])
            ->firstOrFail();
    }
}
