<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class Slug
{
    /**
     * Membuat slug unik untuk sebuah tabel, tanpa mengubah slug yang sudah ada
     * (baris $ignoreId dikesampingkan saat pemeriksaan duplikat).
     */
    public static function make(string $text, string $table, int|string|null $ignoreId = null): string
    {
        $base = Str::slug($text);

        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $suffix = 2;

        while (true) {
            $exists = DB::table($table)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists();

            if (! $exists) {
                break;
            }

            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
