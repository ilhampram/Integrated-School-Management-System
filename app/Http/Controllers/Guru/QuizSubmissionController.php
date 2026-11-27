<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class QuizSubmissionController extends Controller
{
    public function index(Request $request, Quiz $quiz): View
    {
        $quiz = Quiz::query()
            ->whereKey($quiz->id)
            ->whereHas('schedule', fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->with(['schedule.subject', 'schedule.schoolClass', 'questions.options'])
            ->firstOrFail();

        $submissions = $quiz->submissions()
            ->with('student')
            ->orderBy('submitted_at')
            ->paginate(20);

        $totalStudents = $quiz->schedule->schoolClass->students()->count();

        return view('guru.quizzes.submissions', compact('quiz', 'submissions', 'totalStudents'));
    }
}
