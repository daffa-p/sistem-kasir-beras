<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('roleDashboardCases')]
    public function test_active_users_are_redirected_to_their_role_dashboard(
        string $role,
        string $dashboardRoute,
    ): void {
        $pengguna = $this->createUser($role);

        $this->post(route('login.process'), [
            'username' => $pengguna->username,
            'password' => 'correct-password',
        ])->assertRedirect(route($dashboardRoute));

        $this->assertAuthenticatedAs($pengguna);
    }

    public static function roleDashboardCases(): array
    {
        return [
            'admin' => ['admin', 'admin.dashboard'],
            'kasir' => ['kasir', 'kasir.dashboard'],
            'pemilik' => ['pemilik', 'pemilik.dashboard'],
            'pemilik spaced alias' => ['pemilik toko', 'pemilik.dashboard'],
            'pemilik underscored alias' => ['pemilik_toko', 'pemilik.dashboard'],
        ];
    }

    public function test_role_redirect_does_not_use_a_stale_intended_url(): void
    {
        $kasir = $this->createUser('kasir');

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.process'), [
            'username' => $kasir->username,
            'password' => 'correct-password',
        ])->assertRedirect(route('kasir.dashboard'));
    }

    public function test_wrong_password_and_inactive_accounts_are_rejected(): void
    {
        $activeUser = $this->createUser('admin');
        $inactiveUser = $this->createUser('kasir', 'nonaktif');

        $this->post(route('login.process'), [
            'username' => $activeUser->username,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->post(route('login.process'), [
            'username' => $inactiveUser->username,
            'password' => 'correct-password',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_users_with_unknown_roles_cannot_log_in(): void
    {
        $pengguna = $this->createUser('unconfigured-role');

        $this->post(route('login.process'), [
            'username' => $pengguna->username,
            'password' => 'correct-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_role_middleware_forbids_access_to_another_roles_dashboard(): void
    {
        $this->actingAs($this->createUser('kasir'))
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($this->createUser('admin'))
            ->get(route('kasir.dashboard'))
            ->assertForbidden();

        $this->actingAs($this->createUser('kasir'))
            ->get(route('pemilik.dashboard'))
            ->assertForbidden();
    }

    private function createUser(
        string $role,
        string $status = 'aktif',
    ): Pengguna {
        return Pengguna::create([
            'nama' => 'Test User',
            'username' => Str::uuid()->toString(),
            'password' => Hash::make('correct-password'),
            'role' => $role,
            'status_akun' => $status,
        ]);
    }
}
