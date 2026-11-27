<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function create(Request $request, Schedule $schedule): View
    {
        $schedule = $this->ownedSchedule($request, $schedule);
        $quiz = new Quiz;
        if ($request->filled('type') && in_array($request->query('type'), ['kuis', 'uts', 'uas'])) {
            $quiz->type = $request->query('type');
        }

        return view('guru.quizzes.form', [
            'quiz' => $quiz,
            'schedule' => $schedule,
        ]);
    }

    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule = $this->ownedSchedule($request, $schedule);
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $schedule): void {
            $quiz = $schedule->quizzes()->create([
                'type' => $data['type'] ?? 'kuis',
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'deadline_date' => $data['deadline_date'],
                'duration_minutes' => $data['duration_minutes'],
            ]);

            foreach ($data['questions'] as $qIndex => $qData) {
                $question = $quiz->questions()->create([
                    'question_text' => $qData['question_text'],
                    'order' => $qIndex + 1,
                ]);

                foreach ($qData['options'] as $oIndex => $oData) {
                    $question->options()->create([
                        'option_text' => $oData['option_text'],
                        'is_correct' => isset($qData['correct_option']) && (int) $qData['correct_option'] === $oIndex,
                        'order' => $oIndex + 1,
                    ]);
                }
            }
        });

        $label = match ($data['type'] ?? 'kuis') {
            'uts' => 'Ujian Tengah Semester (UTS)',
            'uas' => 'Ujian Akhir Semester (UAS)',
            default => 'Kuis',
        };

        return redirect()->route('guru.schedules.show', $schedule)->with('status', "{$label} berhasil dibuat.");
    }

    public function edit(Request $request, Quiz $quiz): View
    {
        $quiz = $this->ownedQuiz($request, $quiz);
        $quiz->load('questions.options');

        return view('guru.quizzes.form', [
            'quiz' => $quiz,
            'schedule' => $quiz->schedule,
        ]);
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $quiz = $this->ownedQuiz($request, $quiz);
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $quiz): void {
            $quiz->update([
                'type' => $data['type'] ?? $quiz->type ?? 'kuis',
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'deadline_date' => $data['deadline_date'],
                'duration_minutes' => $data['duration_minutes'],
            ]);

            $quiz->questions()->each(fn ($q) => $q->options()->delete());
            $quiz->questions()->delete();

            foreach ($data['questions'] as $qIndex => $qData) {
                $question = $quiz->questions()->create([
                    'question_text' => $qData['question_text'],
                    'order' => $qIndex + 1,
                ]);

                foreach ($qData['options'] as $oIndex => $oData) {
                    $question->options()->create([
                        'option_text' => $oData['option_text'],
                        'is_correct' => isset($qData['correct_option']) && (int) $qData['correct_option'] === $oIndex,
                        'order' => $oIndex + 1,
                    ]);
                }
            }
        });

        $label = match ($data['type'] ?? $quiz->type ?? 'kuis') {
            'uts' => 'Ujian Tengah Semester (UTS)',
            'uas' => 'Ujian Akhir Semester (UAS)',
            default => 'Kuis',
        };

        return redirect()->route('guru.schedules.show', $quiz->schedule)->with('status', "{$label} berhasil diperbarui.");
    }

    public function destroy(Request $request, Quiz $quiz): RedirectResponse
    {
        $quiz = $this->ownedQuiz($request, $quiz);

        if ($quiz->submissions()->exists()) {
            return back()->withErrors(['quiz' => 'Kuis yang sudah dikerjakan siswa tidak dapat dihapus.']);
        }

        $schedule = $quiz->schedule;
        $quiz->delete();

        return redirect()->route('guru.schedules.show', $schedule)->with('status', 'Kuis berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => ['nullable', 'string', 'in:kuis,uts,uas'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'deadline_date' => ['required', 'date_format:Y-m-d\TH:i'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:480'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question_text' => ['required', 'string', 'max:2000'],
            'questions.*.correct_option' => ['required', 'integer', 'min:0', 'max:3'],
            'questions.*.options' => ['required', 'array', 'min:2', 'max:4'],
            'questions.*.options.*.option_text' => ['required', 'string', 'max:500'],
        ]);
    }

    private function ownedSchedule(Request $request, Schedule $schedule): Schedule
    {
        return Schedule::query()
            ->where('teacher_id', $request->user()->id)
            ->whereKey($schedule->id)
            ->with(['subject', 'schoolClass'])
            ->firstOrFail();
    }

    private function ownedQuiz(Request $request, Quiz $quiz): Quiz
    {
        return Quiz::query()
            ->whereKey($quiz->id)
            ->whereHas('schedule', fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->with(['schedule.subject', 'schedule.schoolClass'])
            ->firstOrFail();
    }
}
