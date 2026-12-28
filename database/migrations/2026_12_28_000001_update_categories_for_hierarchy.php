<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'parent_id')) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('categories')
                    ->nullOnDelete();
            }

            $dropCols = array_filter(
                ['description', 'meta_title', 'meta_description'],
                fn ($col) => Schema::hasColumn('categories', $col)
            );

            if (! empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });

        Schema::table('category_translations', function (Blueprint $table) {
            $dropTransCols = array_filter(
                ['description', 'meta_title', 'meta_description'],
                fn ($col) => Schema::hasColumn('category_translations', $col)
            );

            if (! empty($dropTransCols)) {
                $table->dropColumn($dropTransCols);
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'parent_id')) {
                $table->dropConstrainedForeignId('parent_id');
            }

            if (! Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable()->after('slug');
            }
            if (! Schema::hasColumn('categories', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('description');
            }
            if (! Schema::hasColumn('categories', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
        });

        Schema::table('category_translations', function (Blueprint $table) {
            if (! Schema::hasColumn('category_translations', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (! Schema::hasColumn('category_translations', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('description');
            }
            if (! Schema::hasColumn('category_translations', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
        });
    }
};
