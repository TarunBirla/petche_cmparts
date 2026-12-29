<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (!Schema::hasColumn('blogs', 'meta_title')) {
                    $table->string('meta_title')->nullable()->after('description');
                }
                if (!Schema::hasColumn('blogs', 'meta_keywords')) {
                    $table->text('meta_keywords')->nullable()->after('meta_title');
                }
                if (!Schema::hasColumn('blogs', 'geo_region')) {
                    $table->string('geo_region')->nullable()->after('meta_keywords');
                }
                if (!Schema::hasColumn('blogs', 'geo_placename')) {
                    $table->string('geo_placename')->nullable()->after('geo_region');
                }
                if (!Schema::hasColumn('blogs', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('geo_placename');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                foreach (['meta_title', 'meta_keywords', 'geo_region', 'geo_placename', 'meta_description'] as $col) {
                    if (Schema::hasColumn('blogs', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
