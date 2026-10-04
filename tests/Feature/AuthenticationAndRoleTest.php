<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke portal')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    #[DataProvider('roleCases')]
    public function test_users_are_redirected_to_their_role_dashboard_after_login(string $role): void
    {
        $user = User::factory()->create([
            'role' => $role,
            'password' => 'secret-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ])
            ->assertRedirect(route($role.'.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        $user = User::factory()->create(['password' => 'correct-password']);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    #[DataProvider('roleAccessCases')]
    public function test_role_middleware_forbids_access_to_another_roles_dashboard(string $role, string $path): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]))
            ->get($path)
            ->assertForbidden();
    }

    #[DataProvider('roleCases')]
    public function test_role_dashboard_uses_a_role_specific_navigation_label(string $role): void
    {
        $labels = [
            'admin' => ['Ringkasan admin', 'Pengguna'],
            'guru' => ['Ringkasan guru', 'Jadwal mengajar'],
            'siswa' => ['Ringkasan siswa', 'Study planner'],
        ];

        $response = $this->actingAs(User::factory()->create(['role' => $role]))
            ->get(route($role.'.dashboard'))
            ->assertOk();

        foreach ($labels[$role] as $label) {
            $response->assertSee($label);
        }
    }

    public static function roleCases(): array
    {
        return [
            'admin' => ['admin'],
            'guru' => ['guru'],
            'siswa' => ['siswa'],
        ];
    }

    public static function roleAccessCases(): array
    {
        return [
            'admin cannot enter guru area' => ['admin', '/guru/dashboard'],
            'guru cannot enter student area' => ['guru', '/siswa/dashboard'],
            'student cannot enter admin area' => ['siswa', '/admin/dashboard'],
        ];
    }
}
