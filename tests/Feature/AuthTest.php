<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'email' => 'admin@spbu.local',
            'password' => Hash::make('Rahasia2026!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_guest_is_redirected_to_login_when_visiting_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_guest_is_redirected_to_login_when_visiting_admin_dashboard_route(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_wrong_credentials_are_rejected(): void
    {
        $this->makeAdmin();

        $this->post('/login', [
            'email' => 'admin@spbu.local',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_valid_credentials_are_accepted(): void
    {
        $admin = $this->makeAdmin();

        $this->post('/login', [
            'email' => 'admin@spbu.local',
            'password' => 'Rahasia2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::create([
            'name' => 'Pegawai Nonaktif',
            'email' => 'nonaktif@bps.go.id',
            'password' => Hash::make('Rahasia2026!'),
            'role' => User::ROLE_USER,
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => 'nonaktif@bps.go.id',
            'password' => 'Rahasia2026!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_access_dashboard(): void
    {
        $user = User::create([
            'name' => 'Pegawai',
            'email' => 'pegawai@bps.go.id',
            'password' => Hash::make('Rahasia2026!'),
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.overview'));
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_logout_clears_session(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_records_activity(): void
    {
        $this->makeAdmin();

        $this->post('/login', [
            'email' => 'admin@spbu.local',
            'password' => 'Rahasia2026!',
        ]);

        $this->assertDatabaseHas('activity_logs', ['action' => 'login']);
    }
}
