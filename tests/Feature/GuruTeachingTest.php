<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attendance;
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

class GuruTeachingTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_dashboard_lists_only_the_authenticated_teachers_schedules(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '7A', 'academic_year' => '2026/2027']);
        $otherClass = SchoolClass::create(['class_name' => '7B', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'MTK', 'subject_name' => 'Matematika']);
        $this->createSchedule($teacher, $schoolClass, $subject);
        $this->createSchedule($otherTeacher, $otherClass, $subject);

        $this->actingAs($teacher)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('7A')
            ->assertDontSee('7B');
    }

    public function test_teacher_cannot_open_another_teachers_schedule(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8A', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'IPA', 'subject_name' => 'Ilmu Pengetahuan Alam']);
        $schedule = $this->createSchedule($otherTeacher, $schoolClass, $subject);

        $this->actingAs($teacher)
            ->get(route('guru.schedules.show', $schedule))
            ->assertNotFound();
    }

    public function test_teacher_can_open_schedule_material_assignment_and_attendance_pages(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8D', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'AGM', 'subject_name' => 'Pendidikan Agama']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);

        $this->actingAs($teacher)
            ->get(route('guru.schedules.show', $schedule))
            ->assertOk()
            ->assertSee('Unggah materi')
            ->assertSee('Buat tugas')
            ->assertSee('Input presensi');

        $this->get(route('guru.schedules.materials.create', $schedule))->assertOk()->assertSee('File materi');
        $this->get(route('guru.schedules.assignments.create', $schedule))->assertOk()->assertSee('Instruksi');
        $this->get(route('guru.schedules.attendance.edit', $schedule))->assertOk()->assertSee('Presensi siswa');
    }

    public function test_student_cannot_access_teacher_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'siswa']))
            ->get(route('guru.dashboard'))
            ->assertForbidden();
    }

    public function test_teacher_cannot_open_content_forms_for_another_teachers_schedule(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8E', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'TIK', 'subject_name' => 'Informatika']);
        $otherSchedule = $this->createSchedule($otherTeacher, $schoolClass, $subject);

        $this->actingAs($teacher)
            ->get(route('guru.schedules.materials.create', $otherSchedule))
            ->assertNotFound();

        $this->post(route('guru.schedules.assignments.store', $otherSchedule), [
            'title' => 'Tidak sah',
            'instruction' => 'Tidak sah.',
            'deadline_date' => now()->addDay()->format('Y-m-d\\TH:i'),
        ])->assertNotFound();
    }

    public function test_teacher_can_upload_download_and_delete_material_for_own_schedule(): void
    {
        Storage::fake('local');
        /** @var FilesystemAdapter $localDisk */
        $localDisk = Storage::disk('local');
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '7C', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'BIND', 'subject_name' => 'Bahasa Indonesia']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);

        $this->actingAs($teacher)
            ->post(route('guru.schedules.materials.store', $schedule), [
                'title' => 'Ringkasan Bab 1',
                'description' => 'Bahan bacaan',
                'file' => UploadedFile::fake()->create('ringkasan.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('guru.schedules.show', $schedule));

        $material = $schedule->materials()->firstOrFail();
        $localDisk->assertExists($material->file_path);

        $this->get(route('guru.materials.download', $material))->assertOk();

        $this->delete(route('guru.materials.destroy', $material))
            ->assertRedirect(route('guru.schedules.show', $schedule));

        $localDisk->assertMissing($material->file_path);
    }

    public function test_teacher_can_create_and_update_assignment_for_own_schedule(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '7D', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'IPS', 'subject_name' => 'Ilmu Pengetahuan Sosial']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);
        $deadline = now()->addDays(3)->format('Y-m-d\\TH:i');

        $this->actingAs($teacher)
            ->post(route('guru.schedules.assignments.store', $schedule), [
                'title' => 'Peta wilayah',
                'instruction' => 'Buat peta sederhana.',
                'deadline_date' => $deadline,
            ])
            ->assertRedirect(route('guru.schedules.show', $schedule));

        $assignment = $schedule->assignments()->firstOrFail();

        $this->put(route('guru.assignments.update', $assignment), [
            'title' => 'Peta wilayah Indonesia',
            'instruction' => 'Buat peta dan beri keterangan.',
            'deadline_date' => $deadline,
        ])->assertRedirect(route('guru.schedules.show', $schedule));

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'title' => 'Peta wilayah Indonesia',
        ]);
    }

    public function test_teacher_can_record_and_update_attendance_for_students_in_the_scheduled_class(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8A', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'PKN', 'subject_name' => 'Pendidikan Pancasila']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);
        $firstStudent = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        $secondStudent = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        $date = now()->subDay()->toDateString();

        $this->actingAs($teacher)
            ->get(route('guru.schedules.attendance.edit', ['schedule' => $schedule, 'date' => $date]))
            ->assertOk()
            ->assertSee($firstStudent->name)
            ->assertSee($secondStudent->name);

        $this->put(route('guru.schedules.attendance.update', $schedule), [
            'date' => $date,
            'attendances' => [
                $firstStudent->id => 'hadir',
                $secondStudent->id => 'izin',
            ],
        ])->assertRedirect(route('guru.schedules.attendance.edit', ['schedule' => $schedule, 'date' => $date]));

        $this->assertDatabaseHas('attendances', [
            'schedule_id' => $schedule->id,
            'student_id' => $firstStudent->id,
            'status' => 'hadir',
        ]);
        $this->assertDatabaseHas('attendances', [
            'schedule_id' => $schedule->id,
            'student_id' => $secondStudent->id,
            'status' => 'izin',
        ]);
        $this->assertSame($date, Attendance::where('student_id', $firstStudent->id)->firstOrFail()->date->toDateString());
        $this->assertSame($date, Attendance::where('student_id', $secondStudent->id)->firstOrFail()->date->toDateString());

        $this->put(route('guru.schedules.attendance.update', $schedule), [
            'date' => $date,
            'attendances' => [
                $firstStudent->id => 'sakit',
                $secondStudent->id => 'alpa',
            ],
        ])->assertRedirect(route('guru.schedules.attendance.edit', ['schedule' => $schedule, 'date' => $date]));

        $this->assertDatabaseCount('attendances', 2);
        $this->assertSame('sakit', Attendance::where('student_id', $firstStudent->id)->firstOrFail()->status);
    }

    public function test_teacher_cannot_record_attendance_for_a_student_outside_the_class(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8B', 'academic_year' => '2026/2027']);
        $otherClass = SchoolClass::create(['class_name' => '8C', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'PJOK', 'subject_name' => 'Pendidikan Jasmani']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);
        $outsider = User::factory()->create(['role' => 'siswa', 'class_id' => $otherClass->id]);

        $this->actingAs($teacher)
            ->put(route('guru.schedules.attendance.update', $schedule), [
                'date' => now()->toDateString(),
                'attendances' => [$outsider->id => 'hadir'],
            ])
            ->assertSessionHasErrors('attendances');

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_teacher_can_grade_own_submissions_but_cannot_view_another_teachers_submissions(): void
    {
        Storage::fake('local');
        /** @var FilesystemAdapter $localDisk */
        $localDisk = Storage::disk('local');
        $teacher = User::factory()->create(['role' => 'guru']);
        $otherTeacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '9A', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'BING', 'subject_name' => 'Bahasa Inggris']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);
        $assignment = Assignment::create([
            'schedule_id' => $schedule->id,
            'title' => 'Dialog singkat',
            'instruction' => 'Kumpulkan dialog.',
            'deadline_date' => now()->addDays(2),
        ]);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'file_path' => 'submissions/dialog.pdf',
            'submitted_at' => now(),
        ]);
        $localDisk->put($submission->file_path, 'Jawaban siswa.');

        $this->actingAs($teacher)
            ->get(route('guru.assignments.submissions.index', $assignment))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('Simpan nilai')
            ->assertSee('Terkumpul')
            ->assertSee('Sudah dinilai')
            ->assertSee('Rata-rata nilai');

        $this->get(route('guru.submissions.download', $submission))->assertOk();

        $this->patch(route('guru.submissions.grade', $submission), ['grade' => '88.5'])
            ->assertRedirect(route('guru.assignments.submissions.index', $assignment));

        $this->assertSame('88.50', $submission->fresh()->grade);

        $this->patch(route('guru.submissions.grade', $submission), ['grade' => 101])
            ->assertSessionHasErrors('grade');

        $this->assertSame('88.50', $submission->fresh()->grade);

        $this->actingAs($otherTeacher)
            ->get(route('guru.assignments.submissions.index', $assignment))
            ->assertNotFound();

        $this->patch(route('guru.submissions.grade', $submission), ['grade' => 100])
            ->assertNotFound();
    }

    public function test_teacher_cannot_delete_an_assignment_after_students_submit_work(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '9B', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'SENI', 'subject_name' => 'Seni Budaya']);
        $schedule = $this->createSchedule($teacher, $schoolClass, $subject);
        $assignment = Assignment::create([
            'schedule_id' => $schedule->id,
            'title' => 'Poster',
            'instruction' => 'Buat poster.',
            'deadline_date' => now()->addDays(2),
        ]);
        $student = User::factory()->create(['role' => 'siswa', 'class_id' => $schoolClass->id]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'file_path' => 'submissions/poster.pdf',
            'submitted_at' => now(),
        ]);

        $this->actingAs($teacher)
            ->delete(route('guru.assignments.destroy', $assignment))
            ->assertSessionHasErrors('assignment');

        $this->assertModelExists($assignment);
    }

    private function createSchedule(User $teacher, SchoolClass $schoolClass, Subject $subject): Schedule
    {
        return Schedule::create([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);
    }
}
