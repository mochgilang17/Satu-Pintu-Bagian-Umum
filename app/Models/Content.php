<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_LINK = 'link';
    public const TYPE_DOCUMENT = 'document';
    public const TYPE_INFORMATION = 'information';

    public const ACCESS_PUBLIC = 'public';
    public const ACCESS_INTERNAL = 'internal';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'title',
        'slug',
        'description',
        'content_type',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'file_source',
        'file_fetched_at',
        'external_url',
        'drive_id',
        'source_url',
        'body',
        'access_level',
        'status',
        'published_at',
        'views_count',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'file_size' => 'integer',
            'views_count' => 'integer',
            'file_fetched_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopePublicAccess(Builder $query): Builder
    {
        return $query->where('access_level', self::ACCESS_PUBLIC);
    }

    /**
     * Semua konten terbit ditampilkan di daftar (konten internal ditandai ikon gembok
     * dan tetap dilindungi saat dibuka oleh tamu yang belum masuk).
     */
    public function scopeVisibleTo(Builder $query, ?User $user = null): Builder
    {
        return $query;
    }

    public function isPublic(): bool
    {
        return $this->access_level === self::ACCESS_PUBLIC;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function isDocument(): bool
    {
        return $this->content_type === self::TYPE_DOCUMENT;
    }

    public function isLink(): bool
    {
        return $this->content_type === self::TYPE_LINK;
    }

    public function isInformation(): bool
    {
        return $this->content_type === self::TYPE_INFORMATION;
    }

    /**
     * URL tujuan untuk konten bertipe tautan/dokumen.
     *
     * Berkas yang sudah tersimpan di disk privat selalu diutamakan agar
     * tidak bergantung pada tautan Google Drive yang dapat ditarik pemiliknya.
     */
    public function targetUrl(): ?string
    {
        if ($this->file_path && \Illuminate\Support\Facades\Route::has('files.show')) {
            return route('files.show', $this);
        }

        if ($this->external_url) {
            return $this->external_url;
        }

        return null;
    }

    public function hasStoredFile(): bool
    {
        return $this->file_path !== null && \App\Support\FileStorage::exists($this->file_path);
    }

    public function hasDriveTrace(): bool
    {
        return $this->drive_id !== null && $this->drive_id !== '';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
