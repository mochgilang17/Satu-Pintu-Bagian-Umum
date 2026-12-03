<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Content;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalAccessTest extends TestCase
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

    public function test_home_page_renders_with_categories(): void
    {
        $this->category();

        $this->get('/')->assertOk()->assertSee('Selamat Datang di Portal SPBU');
    }

    public function test_category_page_renders(): void
    {
        $category = $this->category();
        $this->makeContent($category);

        $this->get('/kategori/'.$category->slug)
            ->assertOk()
            ->assertSee('Kepegawaian')
            ->assertSee('Dokumen Contoh');
    }

    public function test_guest_can_view_public_content(): void
    {
        $category = $this->category();
        $content = $this->makeContent($category);

        $this->get('/konten/'.$content->slug)->assertOk()->assertSee($content->title);
    }

    public function test_guest_is_redirected_to_login_for_internal_content(): void
    {
        $category = $this->category();
        $content = $this->makeContent($category, [
            'title' => 'Konten Internal',
            'slug' => 'konten-internal',
            'access_level' => Content::ACCESS_INTERNAL,
        ]);

        $this->get('/konten/'.$content->slug)->assertRedirect('/login');
    }

    public function test_user_can_view_internal_content_after_login(): void
    {
        $category = $this->category();
        $content = $this->makeContent($category, [
            'title' => 'Konten Internal',
            'slug' => 'konten-internal',
            'access_level' => Content::ACCESS_INTERNAL,
        ]);

        $user = User::create([
            'name' => 'Pegawai',
            'email' => 'pegawai@bps.go.id',
            'password' => 'Rahasia2026!',
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        $this->actingAs($user)->get('/konten/'.$content->slug)->assertOk();
    }

    public function test_draft_content_is_not_accessible(): void
    {
        $category = $this->category();
        $content = $this->makeContent($category, [
            'title' => 'Draf',
            'slug' => 'draf-konten',
            'status' => Content::STATUS_DRAFT,
        ]);

        $this->get('/konten/'.$content->slug)->assertNotFound();
    }

    public function test_draft_content_is_not_listed_on_category_page(): void
    {
        $category = $this->category();
        $this->makeContent($category, [
            'title' => 'Tampil',
            'slug' => 'tampil',
        ]);
        $this->makeContent($category, [
            'title' => 'Tersembunyi',
            'slug' => 'tersembunyi',
            'status' => Content::STATUS_DRAFT,
        ]);

        $this->get('/kategori/'.$category->slug)
            ->assertSee('Tampil')
            ->assertDontSee('Tersembunyi');
    }

    public function test_guest_sees_locked_indicator_for_internal_content(): void
    {
        $category = $this->category();
        $this->makeContent($category, [
            'title' => 'Publik Terlihat',
            'slug' => 'publik-terlihat',
        ]);
        $this->makeContent($category, [
            'title' => 'Internal Terkunci',
            'slug' => 'internal-terkunci',
            'access_level' => Content::ACCESS_INTERNAL,
        ]);

        $this->get('/kategori/' . $category->slug)
            ->assertSee('Publik Terlihat')
            ->assertSee('Internal Terkunci')
            ->assertSee('Terkunci');

        $this->get('/konten/internal-terkunci')
            ->assertRedirect(route('login'));
    }

    public function test_search_returns_matching_content(): void
    {
        $category = $this->category();
        $this->makeContent($category, ['title' => 'Surat Masuk', 'slug' => 'surat-masuk']);
        $this->makeContent($category, ['title' => 'Kartu Kendali', 'slug' => 'kartu-kendali']);

        $this->get('/pencarian?q=surat')
            ->assertOk()
            ->assertSee('Surat Masuk')
            ->assertDontSee('Kartu Kendali');
    }

    public function test_unknown_page_returns_404(): void
    {
        $this->get('/kategori/tidak-ada')->assertNotFound();
    }

    public function test_subcategory_filter_works(): void
    {
        $category = $this->category();

        $subcategory = Subcategory::create([
            'category_id' => $category->id,
            'name' => 'Layanan',
            'slug' => 'layanan',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->makeContent($category, [
            'title' => 'Di Layanan',
            'slug' => 'di-layanan',
            'subcategory_id' => $subcategory->id,
        ]);
        $this->makeContent($category, [
            'title' => 'Tanpa Layanan',
            'slug' => 'tanpa-layanan',
        ]);

        $this->get('/kategori/'.$category->slug.'?subkategori=layanan')
            ->assertOk()
            ->assertSee('Di Layanan')
            ->assertDontSee('Tanpa Layanan');
    }
}
