<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Content;
use App\Models\Setting;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'email' => 'admin@spbu.test',
            'password' => 'Rahasia2026!',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

    private function member(): User
    {
        return User::create([
            'name' => 'Pegawai Biasa',
            'email' => 'pegawai@spbu.test',
            'password' => 'Rahasia2026!',
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);
    }

    private function category(string $name = 'Kepegawaian'): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'icon' => 'users',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Akses & otorisasi                                                   */
    /* ------------------------------------------------------------------ */

    public function test_guest_is_redirected_to_login_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/kategori')->assertRedirect('/login');
        $this->get('/admin/konten')->assertRedirect('/login');
    }

    public function test_non_admin_user_is_redirected_to_portal_overview(): void
    {
        $user = $this->member();

        foreach (['/admin', '/admin/kategori', '/admin/konten', '/admin/pengguna', '/admin/pengaturan', '/admin/log'] as $uri) {
            $this->actingAs($user)->get($uri)->assertRedirect(route('admin.overview'));
        }
    }

    public function test_admin_sees_all_menu_pages(): void
    {
        $admin = $this->admin();
        $this->category();

        foreach (['/admin', '/admin/kategori', '/admin/subkategori', '/admin/konten', '/admin/pengumuman', '/admin/pengguna', '/admin/pengaturan', '/admin/log'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_content_list_can_be_filtered_by_file_availability(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $category = $this->category();

        Content::create([
            'category_id' => $category->id,
            'title' => 'Sudah di Portal',
            'slug' => 'sudah-di-portal',
            'content_type' => Content::TYPE_DOCUMENT,
            'external_url' => 'https://drive.google.com/file/d/1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t/view',
            'drive_id' => '1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t',
            'file_path' => 'contents/sudah.pdf',
            'file_name' => 'sudah.pdf',
            'mime_type' => 'application/pdf',
            'file_source' => 'drive',
            'file_fetched_at' => now(),
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        Content::create([
            'category_id' => $category->id,
            'title' => 'Masih di Drive',
            'slug' => 'masih-di-drive',
            'content_type' => Content::TYPE_DOCUMENT,
            'external_url' => 'https://drive.google.com/file/d/1rgJFTGxli3LCD32Oyhh9M8pTEuRYTyWT/view',
            'drive_id' => '1rgJFTGxli3LCD32Oyhh9M8pTEuRYTyWT',
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)->get('/admin/konten?berkas=lokal')
            ->assertOk()
            ->assertSee('Sudah di Portal')
            ->assertDontSee('Masih di Drive');

        $this->actingAs($admin)->get('/admin/konten?berkas=drive')
            ->assertOk()
            ->assertSee('Masih di Drive')
            ->assertDontSee('Sudah di Portal');
    }

    public function test_create_forms_render(): void
    {
        $admin = $this->admin();
        $this->category();

        $this->actingAs($admin)->get('/admin/kategori/tambah')->assertOk()->assertSee('Nama kategori');
        $this->actingAs($admin)->get('/admin/subkategori/tambah')->assertOk()->assertSee('Kategori induk');
        $this->actingAs($admin)->get('/admin/konten/tambah')->assertOk()->assertSee('Jenis konten');
        $this->actingAs($admin)->get('/admin/pengumuman/tambah')->assertOk()->assertSee('Isi pengumuman');
        $this->actingAs($admin)->get('/admin/pengguna/tambah')->assertOk()->assertSee('Kata sandi');
    }

    /* ------------------------------------------------------------------ */
    /* Kategori                                                            */
    /* ------------------------------------------------------------------ */

    public function test_admin_can_create_category(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/admin/kategori', [
            'name' => 'Kearsipan',
            'description' => 'Dokumen arsip.',
            'sort_order' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Kearsipan',
            'slug' => 'kearsipan',
            'is_active' => 1,
        ]);

        $this->assertTrue(
            ActivityLog::where('module', 'kategori')
                ->where('action', 'create')
                ->where('description', 'like', '%Kearsipan%')
                ->exists()
        );
    }

    public function test_category_name_is_required(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from('/admin/kategori/tambah')
            ->post('/admin/kategori', ['name' => ''])
            ->assertRedirect('/admin/kategori/tambah')
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)
            ->put('/admin/kategori/'.$category->slug, [
                'name' => 'Kepegawaian dan SDM',
                'slug' => 'kepegawaian',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Kepegawaian dan SDM',
        ]);
    }

    public function test_category_with_contents_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        Content::create([
            'category_id' => $category->id,
            'title' => 'Dokumen Terkait',
            'slug' => 'dokumen-terkait',
            'content_type' => Content::TYPE_LINK,
            'external_url' => 'https://example.com/a',
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete('/admin/kategori/'.$category->slug)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    /* ------------------------------------------------------------------ */
    /* Subkategori                                                         */
    /* ------------------------------------------------------------------ */

    public function test_admin_can_create_subcategory(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/subkategori', [
            'category_id' => $category->id,
            'name' => 'Layanan Kepegawaian',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.subcategories.index'));

        $this->assertDatabaseHas('subcategories', [
            'category_id' => $category->id,
            'name' => 'Layanan Kepegawaian',
            'slug' => 'layanan-kepegawaian',
        ]);
    }

    public function test_subcategory_from_another_category_is_rejected(): void
    {
        $admin = $this->admin();
        $categoryA = $this->category('Kepegawaian');
        $categoryB = $this->category('Keuangan');

        $subcategory = Subcategory::create([
            'category_id' => $categoryB->id,
            'name' => 'Anggaran',
            'slug' => 'anggaran',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/konten', [
                'category_id' => $categoryA->id,
                'subcategory_id' => $subcategory->id,
                'title' => 'Salah Pilih',
                'content_type' => Content::TYPE_LINK,
                'external_url' => 'https://example.com/x',
                'access_level' => Content::ACCESS_PUBLIC,
                'status' => Content::STATUS_PUBLISHED,
            ])
            ->assertSessionHasErrors('subcategory_id');
    }

    /* ------------------------------------------------------------------ */
    /* Konten                                                              */
    /* ------------------------------------------------------------------ */

    public function test_admin_can_create_link_content(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Data Pegawai',
            'content_type' => 'link',
            'external_url' => 'https://docs.google.com/spreadsheets/d/abc',
            'drive_id' => 'abc123',
            'access_level' => 'internal',
            'status' => 'published',
        ])->assertStatus(302);

        $content = Content::where('slug', 'data-pegawai')->firstOrFail();

        $this->assertSame('internal', $content->access_level);
        $this->assertSame('published', $content->status);
        $this->assertNotNull($content->published_at);
        $this->assertSame($admin->id, $content->created_by);

        $this->assertTrue(ActivityLog::where('module', 'konten')->exists());
    }

    public function test_link_content_requires_url(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Tanpa Tautan',
            'content_type' => 'link',
            'external_url' => '',
            'access_level' => 'public',
            'status' => 'draft',
        ])->assertSessionHasErrors('external_url');
    }

    public function test_information_content_requires_body(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Informasi Kosong',
            'content_type' => 'information',
            'body' => '',
            'access_level' => 'public',
            'status' => 'draft',
        ])->assertSessionHasErrors('body');
    }

    public function test_admin_can_create_information_content(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Jam Layanan',
            'content_type' => 'information',
            'body' => 'Layanan buka pukul 08.00 sampai 16.00 WITA.',
            'access_level' => 'public',
            'status' => 'published',
        ])->assertStatus(302);

        $this->assertDatabaseHas('contents', [
            'slug' => 'jam-layanan',
            'content_type' => 'information',
        ]);

        $this->get('/konten/jam-layanan')->assertOk()->assertSee('08.00');
    }

    public function test_document_content_requires_uploaded_file(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Tanpa Berkas',
            'content_type' => 'document',
            'access_level' => 'public',
            'status' => 'draft',
        ])->assertSessionHasErrors('file');
    }

    public function test_unsupported_file_type_is_rejected(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Berkas Berbahaya',
            'content_type' => 'document',
            'file' => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
            'access_level' => 'public',
            'status' => 'draft',
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseMissing('contents', ['title' => 'Berkas Berbahaya']);
    }

    public function test_admin_can_upload_document_and_download_it(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Laporan Tahunan 2025',
            'content_type' => 'document',
            'file' => UploadedFile::fake()->create('laporan.pdf', 120, 'application/pdf'),
            'access_level' => 'public',
            'status' => 'published',
        ])->assertStatus(302);

        $content = Content::where('slug', 'laporan-tahunan-2025')->firstOrFail();

        $this->assertNotNull($content->file_path);
        $this->assertSame('laporan.pdf', $content->file_name);
        $this->assertSame('application/pdf', $content->mime_type);
        Storage::disk('local')->assertExists($content->file_path);

        $this->get('/konten/'.$content->slug.'/berkas')
            ->assertOk()
            ->assertDownload('laporan.pdf');
    }

    public function test_internal_document_requires_login_to_download(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('contents/internal.pdf', 'isi dokumen internal');

        $category = $this->category();

        $content = Content::create([
            'category_id' => $category->id,
            'title' => 'Dokumen Internal',
            'slug' => 'dokumen-internal',
            'content_type' => Content::TYPE_DOCUMENT,
            'file_path' => 'contents/internal.pdf',
            'file_name' => 'internal.pdf',
            'file_size' => 18,
            'mime_type' => 'application/pdf',
            'access_level' => Content::ACCESS_INTERNAL,
            'status' => Content::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $this->get('/konten/'.$content->slug.'/berkas')->assertRedirect('/login');

        $this->actingAs($this->member())
            ->get('/konten/'.$content->slug.'/berkas')
            ->assertOk()
            ->assertDownload('internal.pdf');
    }

    public function test_draft_document_cannot_be_downloaded(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Draf Berkas',
            'content_type' => 'document',
            'file' => UploadedFile::fake()->create('draf.pdf', 20, 'application/pdf'),
            'access_level' => 'public',
            'status' => 'draft',
        ]);

        $content = Content::where('slug', 'draf-berkas')->firstOrFail();

        $this->actingAs($admin)->get('/konten/'.$content->slug.'/berkas')->assertNotFound();
    }

    public function test_admin_can_update_content(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $content = Content::create([
            'category_id' => $category->id,
            'title' => 'Sebelum Ubah',
            'slug' => 'sebelum-ubah',
            'content_type' => Content::TYPE_INFORMATION,
            'body' => 'Isi lama.',
            'access_level' => Content::ACCESS_PUBLIC,
            'status' => Content::STATUS_DRAFT,
        ]);

        $this->actingAs($admin)->put('/admin/konten/'.$content->slug, [
            'category_id' => $category->id,
            'title' => 'Sesudah Ubah',
            'slug' => 'sebelum-ubah',
            'content_type' => 'information',
            'body' => 'Isi baru.',
            'access_level' => 'public',
            'status' => 'published',
        ])->assertRedirect(route('admin.contents.edit', $content));

        $content->refresh();

        $this->assertSame('Sesudah Ubah', $content->title);
        $this->assertSame('published', $content->status);
        $this->assertSame($admin->id, $content->updated_by);
    }

    public function test_admin_can_delete_content_and_file(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)->post('/admin/konten', [
            'category_id' => $category->id,
            'title' => 'Akan Dihapus',
            'content_type' => 'document',
            'file' => UploadedFile::fake()->create('hapus.pdf', 10, 'application/pdf'),
            'access_level' => 'public',
            'status' => 'published',
        ]);

        $content = Content::where('slug', 'akan-dihapus')->firstOrFail();
        $path = $content->file_path;

        $this->actingAs($admin)
            ->delete('/admin/konten/'.$content->slug)
            ->assertRedirect(route('admin.contents.index'));

        $this->assertSoftDeleted('contents', ['id' => $content->id]);
        Storage::disk('local')->assertMissing($path);
    }

    /* ------------------------------------------------------------------ */
    /* Pengumuman                                                          */
    /* ------------------------------------------------------------------ */

    public function test_admin_can_create_announcement(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/pengumuman', [
            'title' => 'Libur Natal 2026',
            'excerpt' => 'Jadwal layanan selama libur.',
            'body' => 'Layanan tutup pada 24–26 Desember 2026.',
            'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = \App\Models\Announcement::where('slug', 'libur-natal-2026')->firstOrFail();

        $this->assertSame('published', $announcement->status);
        $this->assertSame($admin->id, $announcement->created_by);

        $this->get('/pengumuman')->assertOk()->assertSee('Libur Natal 2026');
    }

    public function test_draft_announcement_is_not_public(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/pengumuman', [
            'title' => 'Rencana Rapat',
            'body' => 'Rapat internal.',
            'status' => 'draft',
        ]);

        $announcement = \App\Models\Announcement::where('slug', 'rencana-rapat')->firstOrFail();

        $this->get('/pengumuman')->assertOk()->assertDontSee('Rencana Rapat');
        $this->get('/pengumuman/'.$announcement->slug)->assertNotFound();
    }

    /* ------------------------------------------------------------------ */
    /* Pengguna                                                            */
    /* ------------------------------------------------------------------ */

    public function test_admin_can_create_user(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/pengguna', [
            'name' => 'Kasubag Umum',
            'email' => 'kasubag@spbu.test',
            'password' => 'KataSandi2026!',
            'password_confirmation' => 'KataSandi2026!',
            'role' => 'user',
            'is_active' => '1',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'kasubag@spbu.test')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertNotSame('KataSandi2026!', $user->password);
    }

    public function test_password_confirmation_is_required_on_create(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/pengguna', [
            'name' => 'Tanpa Konfirmasi',
            'email' => 'tanpa@spbu.test',
            'password' => 'KataSandi2026!',
            'role' => 'user',
        ])->assertSessionHasErrors('password');
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete('/admin/pengguna/'.$admin->id)
            ->assertStatus(302)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_deactivate_user_without_changing_password(): void
    {
        $admin = $this->admin();
        $member = $this->member();
        $originalPassword = $member->password;

        $this->actingAs($admin)->put('/admin/pengguna/'.$member->id, [
            'name' => $member->name,
            'email' => $member->email,
            'password' => '',
            'role' => 'user',
        ])->assertRedirect(route('admin.users.index'));

        $member->refresh();

        $this->assertFalse($member->is_active);
        $this->assertSame($originalPassword, $member->password);
    }

    /* ------------------------------------------------------------------ */
    /* Pengaturan & log                                                    */
    /* ------------------------------------------------------------------ */

    public function test_admin_can_update_settings(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/pengaturan', [
            'site_name' => 'Portal SPBU BPS Nunukan',
            'site_tagline' => 'Tagline baru',
            'office_name' => 'Badan Pusat Statistik Kabupaten Nunukan',
            'address' => 'Jl. Contoh No. 1',
            'phone' => '(0556) 2027937',
            'fax' => '(0556) 2027938',
            'email' => 'bps6504@bps.go.id',
            'vision' => 'Visi baru.',
            'missions' => "Misi pertama\n\nMisi kedua",
            'copyright' => '© 2026 BPS Kabupaten Nunukan',
        ])->assertRedirect(route('admin.settings.index'));

        $this->assertSame('Portal SPBU BPS Nunukan', Setting::get('site_name'));
        $this->assertSame(['Misi pertama', 'Misi kedua'], Setting::array('missions'));

        $this->get('/')->assertOk()->assertSee('Portal SPBU BPS Nunukan');
    }

    public function test_settings_require_site_name(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/pengaturan', ['site_name' => ''])
            ->assertSessionHasErrors('site_name');
    }

    public function test_activity_log_page_shows_records(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/kategori', ['name' => 'Kearsipan', 'sort_order' => 5]);

        $this->actingAs($admin)->get('/admin/log')
            ->assertOk()
            ->assertSee('Log Aktivitas')
            ->assertSee('Kearsipan');
    }

    public function test_activity_log_can_be_filtered(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/kategori', ['name' => 'Kearsipan', 'sort_order' => 5]);

        $this->actingAs($admin)->get('/admin/log?action=create&module=kategori')
            ->assertOk()
            ->assertSee('Kearsipan');

        $this->actingAs($admin)->get('/admin/log?action=hapus&module=tidak-ada')
            ->assertOk()
            ->assertDontSee('Kearsipan');
    }
}
