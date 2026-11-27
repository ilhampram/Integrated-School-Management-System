<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamUtsUasTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_uts_and_uas_with_deadline_and_duration(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '7A', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'MTK', 'subject_name' => 'Matematika']);
        $schedule = Schedule::create([
            'teacher_id' => $teacher->id,
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'day' => 'Senin',
            'start_time' => '07:00:00',
            'end_time' => '09:00:00',
        ]);

        $deadline = now()->addDays(2)->format('Y-m-d\TH:i');

        // Create UTS
        $this->actingAs($teacher)
            ->post(route('guru.schedules.quizzes.store', $schedule), [
                'type' => 'uts',
                'title' => 'UTS Matematika Semester 1',
                'description' => 'Kerjakan UTS dengan teliti.',
                'deadline_date' => $deadline,
                'duration_minutes' => 90,
                'questions' => [
                    [
                        'question_text' => 'Berapa hasil dari 5 + 7?',
                        'correct_option' => 1,
                        'options' => [
                            ['option_text' => '10'],
                            ['option_text' => '12'],
                            ['option_text' => '14'],
                        ],
                    ],
                ],
            ])
            ->assertRedirect(route('guru.schedules.show', $schedule))
            ->assertSessionHas('status', 'Ujian Tengah Semester (UTS) berhasil dibuat.');

        $this->assertDatabaseHas('quizzes', [
            'schedule_id' => $schedule->id,
            'type' => 'uts',
            'title' => 'UTS Matematika Semester 1',
            'duration_minutes' => 90,
        ]);

        // Create UAS
        $this->actingAs($teacher)
            ->post(route('guru.schedules.quizzes.store', $schedule), [
                'type' => 'uas',
                'title' => 'UAS Matematika Semester 1',
                'description' => 'Kerjakan UAS dengan jujur.',
                'deadline_date' => $deadline,
                'duration_minutes' => 120,
                'questions' => [
                    [
                        'question_text' => 'Berapa hasil dari 8 x 8?',
                        'correct_option' => 0,
                        'options' => [
                            ['option_text' => '64'],
                            ['option_text' => '62'],
                        ],
                    ],
                ],
            ])
            ->assertRedirect(route('guru.schedules.show', $schedule))
            ->assertSessionHas('status', 'Ujian Akhir Semester (UAS) berhasil dibuat.');

        $this->assertDatabaseHas('quizzes', [
            'schedule_id' => $schedule->id,
            'type' => 'uas',
            'title' => 'UAS Matematika Semester 1',
            'duration_minutes' => 120,
        ]);
    }

    public function test_student_can_see_uts_and_uas_with_deadline(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '7A', 'academic_year' => '2026/2027']);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        $subject = Subject::create(['subject_code' => 'MTK', 'subject_name' => 'Matematika']);
        $schedule = Schedule::create([
            'teacher_id' => $teacher->id,
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'day' => 'Senin',
            'start_time' => '07:00:00',
            'end_time' => '09:00:00',
        ]);

        Quiz::create([
            'schedule_id' => $schedule->id,
            'type' => 'uts',
            'title' => 'UTS Matematika',
            'deadline_date' => now()->addDay(),
            'duration_minutes' => 90,
        ]);

        $this->actingAs($student)
            ->get(route('siswa.schedules.show', $schedule))
            ->assertOk()
            ->assertSee('UTS Matematika')
            ->assertSee('UTS')
            ->assertSee('90 menit');
    }
}
