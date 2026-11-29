<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_management_navigation_and_summary(): void
    {
        User::factory()->create(['role' => 'siswa']);
        User::factory()->create(['role' => 'guru']);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Pengguna')
            ->assertSee('Mata pelajaran');
    }

    public function test_non_admin_cannot_open_admin_management_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'guru']))
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_every_management_list_and_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Pengguna');

        $this->get(route('admin.users.create'))->assertOk()->assertSee('Tambah pengguna');
        $this->get(route('admin.classes.index'))->assertOk()->assertSee('Kelas');
        $this->get(route('admin.classes.create'))->assertOk()->assertSee('Tambah kelas');
        $this->get(route('admin.subjects.index'))->assertOk()->assertSee('Mata pelajaran');
        $this->get(route('admin.subjects.create'))->assertOk()->assertSee('Tambah mata pelajaran');
        $this->get(route('admin.schedules.index'))->assertOk()->assertSee('Jadwal pelajaran');
        $this->get(route('admin.schedules.create'))->assertOk()->assertSee('Buat jadwal');
    }

    public function test_admin_can_create_update_and_delete_a_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $schoolClass = SchoolClass::create(['class_name' => '8A', 'academic_year' => '2026/2027']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Murid Baru',
                'email' => 'murid@example.test',
                'role' => 'siswa',
                'class_id' => $schoolClass->id,
                'password' => 'strong-password',
                'password_confirmation' => 'strong-password',
            ])
            ->assertRedirect(route('admin.users.index'));

        $student = User::where('email', 'murid@example.test')->firstOrFail();
        $this->assertSame('siswa', $student->role);
        $this->assertSame($schoolClass->id, $student->class_id);

        $this->put(route('admin.users.update', $student), [
            'name' => 'Murid Diperbarui',
            'email' => $student->email,
            'role' => 'siswa',
            'class_id' => $schoolClass->id,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Murid Diperbarui',
        ]);

        $this->delete(route('admin.users.destroy', $student))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_admin_can_delete_student_with_academic_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $schoolClass = SchoolClass::create(['class_name' => '7A', 'academic_year' => '2026/2027']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $subject = Subject::create(['subject_code' => 'MAT', 'subject_name' => 'Matematika']);
        $schedule = Schedule::create([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => 'Senin',
            'start_time' => '07:30',
            'end_time' => '09:00',
        ]);

        $student = User::factory()->create([
            'role' => 'siswa',
            'class_id' => $schoolClass->id,
        ]);

        Attendance::create([
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $student))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Akun berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
        $this->assertDatabaseMissing('attendances', ['student_id' => $student->id]);
    }

    public function test_admin_cannot_change_role_of_user_with_academic_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $student = User::factory()->create(['role' => 'siswa']);
        $schoolClass = SchoolClass::create(['class_name' => '9A', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'IPA', 'subject_name' => 'Ilmu Pengetahuan Alam']);
        Schedule::create([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $teacher), [
                'name' => $teacher->name,
                'email' => $teacher->email,
                'role' => 'siswa',
                'class_id' => $schoolClass->id,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('guru', $teacher->fresh()->role);
    }

    public function test_admin_can_manage_classes_and_subjects(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('admin.classes.store'), [
                'class_name' => '7B',
                'academic_year' => '2026/2027',
            ])
            ->assertRedirect(route('admin.classes.index'));

        $schoolClass = SchoolClass::where('class_name', '7B')->firstOrFail();

        $this->put(route('admin.classes.update', $schoolClass), [
            'class_name' => '7C',
            'academic_year' => '2026/2027',
        ])->assertRedirect(route('admin.classes.index'));

        $this->post(route('admin.subjects.store'), [
            'subject_code' => 'BIND',
            'subject_name' => 'Bahasa Indonesia',
        ])->assertRedirect(route('admin.subjects.index'));

        $subject = Subject::where('subject_code', 'BIND')->firstOrFail();
        $this->put(route('admin.subjects.update', $subject), [
            'subject_code' => 'BIN',
            'subject_name' => 'Bahasa Indonesia',
        ])->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseHas('classes', ['id' => $schoolClass->id, 'class_name' => '7C']);
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'subject_code' => 'BIN']);
    }

    public function test_admin_can_create_update_and_delete_a_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8B', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'IPS', 'subject_name' => 'Ilmu Pengetahuan Sosial']);

        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), [
                'class_id' => $schoolClass->id,
                'subject_id' => $subject->id,
                'teacher_id' => $teacher->id,
                'day' => 'Selasa',
                'start_time' => '10:00',
                'end_time' => '11:00',
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $schedule = Schedule::firstOrFail();

        $this->put(route('admin.schedules.update', $schedule), [
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => 'Rabu',
            'start_time' => '11:00',
            'end_time' => '12:00',
        ])->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseHas('schedules', ['id' => $schedule->id, 'day' => 'Rabu']);

        $this->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_schedule_creation_rejects_overlapping_class_time(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '8C', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'SENI', 'subject_name' => 'Seni Budaya']);
        Schedule::create([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => 'Kamis',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), [
                'class_id' => $schoolClass->id,
                'subject_id' => $subject->id,
                'teacher_id' => $teacher->id,
                'day' => 'Kamis',
                'start_time' => '08:30',
                'end_time' => '09:30',
            ])
            ->assertRedirect(route('admin.schedules.create'))
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_admin_cannot_delete_a_class_or_subject_used_by_a_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $schoolClass = SchoolClass::create(['class_name' => '9B', 'academic_year' => '2026/2027']);
        $subject = Subject::create(['subject_code' => 'PJOK', 'subject_name' => 'Pendidikan Jasmani']);
        Schedule::create([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day' => 'Jumat',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.classes.destroy', $schoolClass))
            ->assertSessionHasErrors('class');

        $this->delete(route('admin.subjects.destroy', $subject))
            ->assertSessionHasErrors('subject');

        $this->assertModelExists($schoolClass);
        $this->assertModelExists($subject);
    }
}
