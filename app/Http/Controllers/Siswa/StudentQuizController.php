<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentQuizController extends Controller
{
    public function show(Request $request, Quiz $quiz): View
    {
        $quiz = $this->classQuiz($request, $quiz);
        $submission = $quiz->submissions()->where('student_id', $request->user()->id)->first();

        if ($submission) {
            $quiz->load('questions.options');

            return view('siswa.quizzes.result', compact('quiz', 'submission'));
        }

        if (now()->isAfter($quiz->deadline_date)) {
            return view('siswa.quizzes.expired', compact('quiz'));
        }

        $quiz->load('questions.options');

        return view('siswa.quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz): RedirectResponse
    {
        $quiz = $this->classQuiz($request, $quiz);
        $student = $request->user();

        if (now()->isAfter($quiz->deadline_date)) {
            return back()->withErrors(['quiz' => 'Batas waktu pengerjaan kuis telah berakhir.']);
        }

        if ($quiz->submissions()->where('student_id', $student->id)->exists()) {
            return redirect()->route('siswa.quizzes.show', $quiz)->with('status', 'Kamu sudah mengerjakan kuis ini.');
        }

        $quiz->load('questions.options');

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer'],
        ]);

        // Score: count correct answers
        $correct = 0;
        $totalQuestions = $quiz->questions->count();

        foreach ($quiz->questions as $question) {
            $chosenOptionId = $validated['answers'][$question->id] ?? null;
            $correctOption = $question->correctOption();

            if ($correctOption && (int) $chosenOptionId === $correctOption->id) {
                $correct++;
            }
        }

        $score = $totalQuestions > 0 ? round(($correct / $totalQuestions) * 100, 2) : 0;

        DB::transaction(function () use ($quiz, $student, $validated, $score): void {
            QuizSubmission::create([
                'quiz_id' => $quiz->id,
                'student_id' => $student->id,
                'submitted_at' => now(),
                'score' => $score,
                'answers' => $validated['answers'],
            ]);

            // Auto-record attendance as 'hadir' when student submits quiz
            Attendance::firstOrCreate(
                [
                    'schedule_id' => $quiz->schedule_id,
                    'student_id' => $student->id,
                    'date' => now()->toDateString(),
                ],
                ['status' => 'hadir'],
            );
        });

        return redirect()->route('siswa.quizzes.show', $quiz)->with('status', 'Kuis berhasil dikumpulkan. Nilai kamu: '.$score);
    }

    private function classQuiz(Request $request, Quiz $quiz): Quiz
    {
        return Quiz::query()
            ->whereKey($quiz->id)
            ->whereHas('schedule', fn ($q) => $q->where('class_id', $request->user()->class_id))
            ->with(['schedule.subject', 'schedule.teacher', 'schedule.schoolClass'])
            ->firstOrFail();
    }
}
