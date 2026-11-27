<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_study_planner_shows_only_todays_class_schedule_and_its_nearest_deadlines(): void
    {
        $this->travelTo('2026-10-05 08:00:00');
        $studentClass = SchoolClass::create(['class_name' => '7A', 'academic_year' => '2026/2027']);
        $otherClass = SchoolClass::create(['class_name' => '7B', 'academic_year' => '2026/2027']);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $studentClass->id]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $subject = Subject::create(['subject_code' => 'MTK', 'subject_name' => 'Matematika']);
        $todaySchedule = $this->createSchedule($teacher, $studentClass, $subject, 'Senin', '08:00');
        $this->createSchedule($teacher, $otherClass, $subject, 'Senin', '09:00');
        Assignment::create([
            'schedule_id' => $todaySchedule->id,
            'title' => 'Deadline dekat',
            'instruction' => 'Selesaikan latihan.',
            'deadline_date' => now()->addDay(),
        ]);
        Assignment::create([
            'schedule_id' => $otherClass->schedules()->first()->id,
            'title' => 'Tugas kelas lain',
            'instruction' => 'Tidak untuk siswa ini.',
            'deadline_date' => now()->addHours(2),
        ]);

        $this->actingAs($student)
            ->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal hari ini')
            ->assertSee('Deadline dekat')
            ->assertSee('Ruang kelas')
            ->assertSee('Matematika')
            ->assertDontSee('Tugas kelas lain')
            ->assertDontSee('7B');
    }

    public function test_student_can_only_open_materials_for_their_own_class(): void
    {
        Storage::fake('local');
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        $studentClass = SchoolClass::create(['class_name' => '8A', 'academic_year' => '2026/2027']);
        $otherClass = SchoolClass::create(['class_name' => '8B', 'academic_year' => '2026/2027']);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $studentClass->id]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $subject = Subject::create(['subject_code' => 'IPA', 'subject_name' => 'Ilmu Pengetahuan Alam']);
        $ownSchedule = $this->createSchedule($teacher, $studentClass, $subject, 'Senin', '08:00');
        $otherSchedule = $this->createSchedule($teacher, $otherClass, $subject, 'Selasa', '08:00');
        $ownMaterial = Material::create([
            'schedule_id' => $ownSchedule->id,
            'title' => 'Materi atom',
            'description' => 'Bab satu',
            'file_path' => 'materials/materi-atom.pdf',
        ]);
        $otherMaterial = Material::create([
            'schedule_id' => $otherSchedule->id,
            'title' => 'Materi kelas lain',
            'file_path' => 'materials/kelas-lain.pdf',
        ]);
        $disk->put($ownMaterial->file_path, 'Materi siswa.');
        $disk->put($otherMaterial->file_path, 'Bukan materi siswa ini.');

        $this->actingAs($student)
            ->get(route('siswa.schedules.show', $ownSchedule))
            ->assertOk()
            ->assertSee('Materi atom')
            ->assertDontSee('Materi kelas lain');

        $this->get(route('siswa.materials.download', $ownMaterial))->assertOk();
        $this->get(route('siswa.materials.download', $otherMaterial))->assertNotFound();
        $this->get(route('siswa.schedules.show', $otherSchedule))->assertNotFound();
    }

    public function test_student_can_submit_and_replace_only_their_own_assignment_file(): void
    {
        Storage::fake('local');
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        $studentClass = SchoolClass::create(['class_name' => '8C', 'academic_year' => '2026/2027']);
        $otherClass = SchoolClass::create(['class_name' => '8D', 'academic_year' => '2026/2027']);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $studentClass->id]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $subject = Subject::create(['subject_code' => 'BING', 'subject_name' => 'Bahasa Inggris']);
        $ownSchedule = $this->createSchedule($teacher, $studentClass, $subject, 'Rabu', '08:00');
        $otherSchedule = $this->createSchedule($teacher, $otherClass, $subject, 'Kamis', '08:00');
        $assignment = $this->createAssignment($ownSchedule, 'Percakapan', 'Buat percakapan singkat.');
        $otherAssignment = $this->createAssignment($otherSchedule, 'Tugas kelas lain', 'Bukan tugas siswa ini.');

        $this->actingAs($student)
            ->get(route('siswa.assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Buat percakapan singkat.');

        $this->get(route('siswa.assignments.show', $otherAssignment))->assertNotFound();
        $this->post(route('siswa.assignments.submission.store', $otherAssignment), [
            'file' => UploadedFile::fake()->create('jawaban.pdf', 10, 'application/pdf'),
        ])->assertNotFound();

        $this->post(route('siswa.assignments.submission.store', $assignment), [
            'file' => UploadedFile::fake()->create('jawaban.pdf', 10, 'application/pdf'),
        ])->assertRedirect(route('siswa.assignments.show', $assignment));

        $submission = Submission::where('assignment_id', $assignment->id)->where('student_id', $student->id)->firstOrFail();
        $firstFilePath = $submission->file_path;
        $disk->assertExists($firstFilePath);
        $this->assertNull($submission->grade);
        $submission->update(['grade' => 85]);

        $this->post(route('siswa.assignments.submission.store', $assignment), [
            'file' => UploadedFile::fake()->create('jawaban-revisi.pdf', 12, 'application/pdf'),
        ])->assertRedirect(route('siswa.assignments.show', $assignment));

        $this->assertDatabaseCount('submissions', 1);
        $this->assertNotSame($firstFilePath, $submission->fresh()->file_path);
        $this->assertNull($submission->fresh()->grade);
        $disk->assertMissing($firstFilePath);
        $disk->assertExists($submission->fresh()->file_path);
    }

    public function test_student_cannot_submit_or_replace_assignment_after_deadline(): void
    {
        Storage::fake('local');
        $studentClass = SchoolClass::create(['class_name' => '8F', 'academic_year' => '2026/2027']);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $studentClass->id]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $subject = Subject::create(['subject_code' => 'FIS', 'subject_name' => 'Fisika']);
        $schedule = $this->createSchedule($teacher, $studentClass, $subject, 'Jumat', '08:00');
        $assignment = $this->createAssignment($schedule, 'Laporan praktikum', 'Kumpulkan laporan.');
        $assignment->update(['deadline_date' => now()->subMinute()]);

        $this->actingAs($student)
            ->get(route('siswa.assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Batas waktu pengumpulan telah berakhir')
            ->assertDontSee('Kumpulkan jawaban');

        $this->post(route('siswa.assignments.submission.store', $assignment), [
            'file' => UploadedFile::fake()->create('terlambat.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('submissions', 0);

        $existingSubmission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'file_path' => 'submissions/jawaban-sebelumnya.pdf',
            'submitted_at' => now()->subHour(),
            'grade' => 85,
        ]);
        Storage::disk('local')->put($existingSubmission->file_path, 'Jawaban sebelumnya');

        $this->post(route('siswa.assignments.submission.store', $assignment), [
            'file' => UploadedFile::fake()->create('revisi-terlambat.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('submissions', 1);
        $this->assertSame('submissions/jawaban-sebelumnya.pdf', $existingSubmission->fresh()->file_path);
        $this->assertSame('85.00', $existingSubmission->fresh()->grade);
        Storage::disk('local')->assertExists('submissions/jawaban-sebelumnya.pdf');
    }

    public function test_student_report_contains_only_their_attendance_and_grades(): void
    {
        $schoolClass = SchoolClass::create(['class_name' => '9A', 'academic_year' => '2026/2027']);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        $otherStudent = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $subject = Subject::create(['subject_code' => 'SENI', 'subject_name' => 'Seni Budaya']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject, 'Jumat', '08:00');
        $assignment = $this->createAssignment($schedule, 'Poster budaya', 'Buat poster budaya.');

        Attendance::create([
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
            'date' => now()->subDay()->toDateString(),
            'status' => 'hadir',
        ]);
        Attendance::create([
            'schedule_id' => $schedule->id,
            'student_id' => $otherStudent->id,
            'date' => now()->subDay()->toDateString(),
            'status' => 'alpa',
        ]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'file_path' => 'submissions/student-own.pdf',
            'submitted_at' => now(),
            'grade' => 92.5,
        ]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $otherStudent->id,
            'file_path' => 'submissions/other-student.pdf',
            'submitted_at' => now(),
            'grade' => 15,
        ]);

        $this->actingAs($student)
            ->get(route('siswa.report'))
            ->assertOk()
            ->assertSee('Riwayat presensi')
            ->assertSee('Poster budaya')
            ->assertSee('92.50')
            ->assertDontSee('15.00');
    }

    private function createAssignment(Schedule $schedule, string $title, string $instruction): Assignment
    {
        return Assignment::create([
            'schedule_id' => $schedule->id,
            'title' => $title,
            'instruction' => $instruction,
            'deadline_date' => now()->addDays(2),
        ]);
    }

    private function createSchedule(User $teacher, SchoolClass $schoolClass, Subject $subject, string $day, string $startTime): Schedule
    {
        return Schedule::create([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => $day,
            'start_time' => $startTime,
            'end_time' => '10:00',
        ]);
    }
}
