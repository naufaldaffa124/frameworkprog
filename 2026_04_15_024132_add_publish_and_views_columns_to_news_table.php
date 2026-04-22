<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // Cek apakah kolom belum ada sebelum menambahkannya
            if (!Schema::hasColumn('news', 'excerpt')) {
                $table->text('excerpt')->nullable()->after('content');
            }
            
            if (!Schema::hasColumn('news', 'is_published')) {
                $table->boolean('is_published')->default(false)->after('category_id');
            }
            
            if (!Schema::hasColumn('news', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_published');
            }
            
            if (!Schema::hasColumn('news', 'views')) {
                $table->integer('views')->default(0)->after('published_at');
            }
            
            // Tambahkan index untuk optimasi query
            if (!Schema::hasIndex('news', ['is_published', 'published_at'])) {
                $table->index(['is_published', 'published_at']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['excerpt', 'is_published', 'published_at', 'views']);
        });
    }
};
