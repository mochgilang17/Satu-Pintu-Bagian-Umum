<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained()->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // link | document | information
            $table->string('content_type', 20)->default('link')->index();

            // Berkas yang diunggah ke storage privat
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type', 120)->nullable();

            // Tautan luar (Google Drive, aplikasi kedinasan, dsb.)
            $table->text('external_url')->nullable();
            $table->string('drive_id', 120)->nullable();

            // Jejak halaman asal di situs lama, untuk keperluan audit migrasi
            $table->string('source_url')->nullable();

            // Isi teks untuk konten bertipe information
            $table->longText('body')->nullable();

            // public | internal
            $table->string('access_level', 20)->default('public')->index();

            // draft | published
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();

            $table->unsignedBigInteger('views_count')->default(0);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status', 'published_at']);
            $table->index(['subcategory_id', 'status']);
            $table->index(['content_type', 'access_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
