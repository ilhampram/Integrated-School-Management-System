<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class StudentAssignmentController extends Controller
{
    public function show(Request $request, Assignment $assignment): View
    {
        $assignment = $this->classAssignment($request, $assignment);
        $submission = $assignment->submissions()->where('student_id', $request->user()->id)->first();

        return view('siswa.assignments.show', compact('assignment', 'submission'));
    }

    public function storeSubmission(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment = $this->classAssignment($request, $assignment);

        if (now()->greaterThan($assignment->deadline_date)) {
            return back()->withErrors(['file' => 'Batas waktu pengumpulan tugas telah berakhir.']);
        }

        $data = $request->validate([
            'file' => ['required', File::types(['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'jpg', 'jpeg', 'png'])->max('20mb')],
        ]);

        $student = $request->user();
        $existingSubmission = $assignment->submissions()->where('student_id', $student->id)->first();
        $filePath = $data['file']->store('submissions', 'local');

        if (! is_string($filePath)) {
            return back()->withErrors(['file' => 'File tidak dapat disimpan. Silakan coba lagi.']);
        }

        if ($existingSubmission) {
            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('local');
            $previousFilePath = $existingSubmission->file_path;
            $existingSubmission->update([
                'file_path' => $filePath,
                'submitted_at' => now(),
                'grade' => null,
            ]);
            $disk->delete($previousFilePath);
        } else {
            $assignment->submissions()->create([
                'student_id' => $student->id,
                'file_path' => $filePath,
                'submitted_at' => now(),
            ]);
        }

        return redirect()->route('siswa.assignments.show', $assignment)->with('status', 'Jawaban berhasil dikumpulkan.');
    }

    private function classAssignment(Request $request, Assignment $assignment): Assignment
    {
        return Assignment::query()
            ->whereKey($assignment->id)
            ->whereHas('schedule', fn ($query) => $query->where('class_id', $request->user()->class_id))
            ->with(['schedule.subject', 'schedule.teacher'])
            ->firstOrFail();
    }
}
