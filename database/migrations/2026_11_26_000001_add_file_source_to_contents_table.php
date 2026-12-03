<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->string('file_source', 20)->nullable()->after('mime_type');
            $table->timestamp('file_fetched_at')->nullable()->after('file_source');
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn(['file_source', 'file_fetched_at']);
        });
    }
};
