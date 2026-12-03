<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    private function category(): Category
    {
        return Category::create([
            'name' => 'Kepegawaian',
            'slug' => 'kepegawaian',
            'icon' => 'users',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    private function makeContent(Category $category, array $attributes = []): Content
    {
        $attributes = array_merge([
            'category_id' => $category->id,
            'title' => 'Dokumen Contoh',
            'slug' => Str::slug('Dokumen Contoh'),
            'description' => 'Ringkasan dokumen contoh.',
            'content_type' => Content::TYPE_LINK,
            'external_url' => 'https://example.com/dokumen',
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_PUBLISHED,
            'published_at' => now(),
        ], $attributes);

        return Content::create($attributes);
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'Rahasia2026!',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

    public function test_search_suggestions_return_matching_content(): void
    {
        $category = $this->category();
        $this->makeContent($category, ['title' => 'Surat Masuk', 'slug' => 'surat-masuk']);
        $this->makeContent($category, ['title' => 'Kartu Kendali', 'slug' => 'kartu-kendali']);

        $response = $this->getJson('/pencarian/saran?q=surat');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Surat Masuk');
    }

    public function test_search_suggestions_need_at_least_two_characters(): void
    {
        $this->getJson('/pencarian/saran?q=s')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_sitemap_lists_public_content_and_excludes_internal(): void
    {
        $category = $this->category();
        $this->makeContent($category, ['title' => 'Terbuka', 'slug' => 'terbuka']);
        $this->makeContent($category, [
            'title' => 'Rahasia',
            'slug' => 'rahasia',
            'access_level' => Content::ACCESS_INTERNAL,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('contents.show', 'terbuka'), false)
            ->assertDontSee(route('contents.show', 'rahasia'), false);
    }

    public function test_robots_txt_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_admin_can_export_activity_log_as_csv(): void
    {
        ActivityLog::create([
            'user_name' => 'Administrator',
            'action' => 'login',
            'module' => 'auth',
            'description' => 'Masuk ke sistem',
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->actingAs($this->admin())->get('/admin/log/ekspor');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Waktu,Pengguna,Tindakan', $response->streamedContent());
    }

    public function test_regular_user_cannot_export_activity_log(): void
    {
        $user = User::create([
            'name' => 'Pegawai',
            'email' => 'pegawai@example.com',
            'password' => 'Rahasia2026!',
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/admin/log/ekspor')
            ->assertRedirect(route('admin.overview'));
    }
}
