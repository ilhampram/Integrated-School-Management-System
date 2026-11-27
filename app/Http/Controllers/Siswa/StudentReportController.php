<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\QuizSubmission;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    public function index(Request $request): View
    {
        $studentId = $request->user()->id;

        $attendanceCounts = Attendance::query()
            ->where('student_id', $studentId)
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $attendanceSummary = collect(['hadir', 'izin', 'sakit', 'alpa'])
            ->mapWithKeys(fn (string $status): array => [$status => (int) ($attendanceCounts[$status] ?? 0)]);

        $attendances = Attendance::query()
            ->where('student_id', $studentId)
            ->with(['schedule.subject'])
            ->orderByDesc('date')
            ->paginate(15, ['*'], 'attendance_page');

        $gradeSummary = Submission::query()
            ->where('student_id', $studentId)
            ->whereNotNull('grade')
            ->selectRaw('COUNT(*) AS graded_count, AVG(grade) AS average_grade')
            ->first();

        $submissions = Submission::query()
            ->where('student_id', $studentId)
            ->with(['assignment.schedule.subject'])
            ->orderByDesc('submitted_at')
            ->paginate(15, ['*'], 'grade_page');

        $quizSummary = QuizSubmission::query()
            ->where('student_id', $studentId)
            ->selectRaw('COUNT(*) AS quiz_count, AVG(score) AS average_score')
            ->first();

        $quizSubmissions = QuizSubmission::query()
            ->where('student_id', $studentId)
            ->with(['quiz.schedule.subject'])
            ->orderByDesc('submitted_at')
            ->paginate(15, ['*'], 'quiz_page');

        return view('siswa.report', [
            'attendanceSummary' => $attendanceSummary,
            'attendances' => $attendances,
            'gradedCount' => (int) ($gradeSummary?->graded_count ?? 0),
            'averageGrade' => $gradeSummary?->average_grade === null ? null : (float) $gradeSummary->average_grade,
            'submissions' => $submissions,
            'quizCount' => (int) ($quizSummary?->quiz_count ?? 0),
            'averageQuizScore' => $quizSummary?->average_score === null ? null : (float) $quizSummary->average_score,
            'quizSubmissions' => $quizSubmissions,
        ]);
    }
}
