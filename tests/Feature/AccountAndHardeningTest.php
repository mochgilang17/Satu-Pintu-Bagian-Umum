<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountAndHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'email' => 'admin@spbu.local',
            'password' => Hash::make('Rahasia2026!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

    private function member(): User
    {
        return User::create([
            'name' => 'Pegawai',
            'email' => 'pegawai@bps.go.id',
            'password' => Hash::make('Rahasia2026!'),
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Profil & kata sandi                                                 */
    /* ------------------------------------------------------------------ */

    public function test_guest_cannot_open_profile_page(): void
    {
        $this->get(route('admin.profile.edit'))->assertRedirect(route('login'));
    }

    public function test_member_can_open_own_profile_page(): void
    {
        $this->actingAs($this->member())
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Profil Saya');
    }

    public function test_member_can_open_portal_overview(): void
    {
        $this->actingAs($this->member())
            ->get(route('admin.overview'))
            ->assertOk()
            ->assertSee('Ringkasan Portal');
    }

    public function test_member_can_update_name_and_email(): void
    {
        $user = $this->member();

        $this->actingAs($user)
            ->put(route('admin.profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@bps.go.id',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@bps.go.id',
        ]);
    }

    public function test_profile_email_must_be_unique(): void
    {
        $user = $this->member();
        $this->admin();

        $this->actingAs($user)
            ->put(route('admin.profile.update'), [
                'name' => 'Pegawai',
                'email' => 'admin@spbu.local',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $user = $this->member();

        $this->actingAs($user)
            ->put(route('admin.profile.password'), [
                'current_password' => 'salah-total',
                'password' => 'SandiBaru2026!',
                'password_confirmation' => 'SandiBaru2026!',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('Rahasia2026!', $user->fresh()->password));
    }

    public function test_member_can_change_password_and_login_with_it(): void
    {
        $user = $this->member();

        $this->actingAs($user)
            ->put(route('admin.profile.password'), [
                'current_password' => 'Rahasia2026!',
                'password' => 'SandiBaru2026!',
                'password_confirmation' => 'SandiBaru2026!',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $this->assertTrue(Hash::check('SandiBaru2026!', $user->fresh()->password));

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'pegawai@bps.go.id',
            'password' => 'SandiBaru2026!',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_new_password_must_be_confirmed(): void
    {
        $user = $this->member();

        $this->actingAs($user)
            ->put(route('admin.profile.password'), [
                'current_password' => 'Rahasia2026!',
                'password' => 'SandiBaru2026!',
                'password_confirmation' => 'Beda2026!',
            ])
            ->assertSessionHasErrors('password');
    }

    /* ------------------------------------------------------------------ */
    /* Header keamanan & halaman galat                                     */
    /* ------------------------------------------------------------------ */

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_custom_404_page_is_used(): void
    {
        $this->get('/alamat-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_error_views_are_renderable(): void
    {
        $this->view('errors.419')->assertSee('Sesi Anda telah berakhir');
        $this->view('errors.500')->assertSee('Terjadi gangguan pada sistem');
        $this->view('errors.503')->assertSee('sedang dalam pemeliharaan');
    }

    public function test_robots_file_disallows_admin_area(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /admin', $robots);
    }

    /* ------------------------------------------------------------------ */
    /* Statistik dashboard berbasis data nyata                             */
    /* ------------------------------------------------------------------ */

    public function test_dashboard_uses_live_statistics(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Tersebar pada 5 kategori')
            ->assertDontSee('Seluruhnya aktif');
    }
}
