<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Content;
use App\Models\Setting;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    /**
     * Mengimpor hasil inventarisasi Tahap 1 ke database.
     *
     * Sumber: _migration/inventory.json (lihat docs/TAHAP-1-...).
     * Seeder ini idempoten: dijalankan ulang tidak menggandakan data,
     * karena setiap baris dicocokkan berdasarkan slug.
     */
    public function run(): void
    {
        $path = base_path('_migration/inventory.json');

        if (! is_file($path)) {
            $this->command?->error("Berkas inventaris tidak ditemukan: {$path}");

            return;
        }

        $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $categoryIds = $this->seedCategories($data['categories'] ?? []);
        $subcategoryIds = $this->seedSubcategories($data['subcategories'] ?? [], $categoryIds);

        $this->seedContents($data['contents'] ?? [], $categoryIds, $subcategoryIds);
        $this->seedSettings($data['site_settings'] ?? []);

        $this->command?->info(sprintf(
            'Inventaris diimpor: %d kategori, %d subkategori, %d konten.',
            Category::count(),
            Subcategory::count(),
            Content::count()
        ));
    }

    /**
     * @return array<string, int> slug => id
     */
    private function seedCategories(array $categories): array
    {
        $ids = [];

        foreach ($categories as $category) {
            $model = Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'] ?? null,
                    'icon' => $category['icon'] ?? null,
                    'color' => $category['color'] ?? null,
                    'sort_order' => $category['sort_order'] ?? 0,
                    'is_active' => $category['is_active'] ?? true,
                ]
            );

            $ids[$category['slug']] = $model->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, int>  $categoryIds
     * @return array<string, int> slug => id
     */
    private function seedSubcategories(array $subcategories, array $categoryIds): array
    {
        $ids = [];

        foreach ($subcategories as $subcategory) {
            $categoryId = $categoryIds[$subcategory['category']] ?? null;

            if (! $categoryId) {
                $this->command?->warn("Subkategori dilewati (kategori tidak dikenal): {$subcategory['slug']}");

                continue;
            }

            $model = Subcategory::updateOrCreate(
                ['slug' => $subcategory['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $subcategory['name'],
                    'description' => $subcategory['description'] ?? null,
                    'sort_order' => $subcategory['sort_order'] ?? 0,
                    'is_active' => true,
                ]
            );

            $ids[$subcategory['slug']] = $model->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, int>  $categoryIds
     * @param  array<string, int>  $subcategoryIds
     */
    private function seedContents(array $contents, array $categoryIds, array $subcategoryIds): void
    {
        $usedSlugs = [];
        $baseDate = Carbon::parse('2026-02-01 08:00:00');

        foreach ($contents as $index => $content) {
            $categoryId = $categoryIds[$content['category']] ?? null;

            if (! $categoryId) {
                $this->command?->warn("Konten dilewati (kategori tidak dikenal): {$content['title']}");

                continue;
            }

            $slug = $this->uniqueSlug(Str::slug($content['title']), $usedSlugs);

            Content::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'subcategory_id' => $subcategoryIds[$content['subcategory'] ?? ''] ?? null,
                    'title' => $content['title'],
                    'description' => $content['description'] ?? null,
                    'content_type' => $this->mapType($content['content_type'] ?? 'link'),
                    'external_url' => $content['external_url'] ?? null,
                    'drive_id' => $content['drive_id'] ?? null,
                    'source_url' => $content['source_url'] ?? null,
                    'body' => $content['body'] ?? null,
                    'access_level' => $content['access_level'] ?? Content::ACCESS_PUBLIC,
                    'status' => Content::STATUS_PUBLISHED,
                    'published_at' => $baseDate->copy()->addMinutes($index),
                ]
            );
        }
    }

    private function uniqueSlug(string $slug, array &$used): string
    {
        $slug = $slug !== '' ? $slug : 'konten';
        $candidate = $slug;
        $suffix = 2;

        while (isset($used[$candidate])) {
            $candidate = $slug.'-'.$suffix;
            $suffix++;
        }

        $used[$candidate] = true;

        return $candidate;
    }

    private function mapType(string $type): string
    {
        return match ($type) {
            'info' => Content::TYPE_INFORMATION,
            'document' => Content::TYPE_DOCUMENT,
            default => Content::TYPE_LINK,
        };
    }

    private function seedSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::put(
                $key,
                is_array($value) ? $value : (string) $value,
                'situs'
            );
        }
    }
}
