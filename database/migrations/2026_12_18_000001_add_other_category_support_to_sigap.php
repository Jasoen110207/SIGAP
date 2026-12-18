<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }
            if (! Schema::hasColumn('categories', 'is_other')) {
                $table->boolean('is_other')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('categories', 'is_promoted')) {
                $table->boolean('is_promoted')->default(false)->after('is_other');
            }
        });

        Schema::table('reports', function (Blueprint $table) {
            if (! Schema::hasColumn('reports', 'other_category_note')) {
                $table->string('other_category_note', 100)->nullable()->after('category_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            if (Schema::hasColumn('reports', 'other_category_note')) {
                $table->dropColumn('other_category_note');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            foreach (['is_promoted', 'is_other', 'is_active'] as $col) {
                if (Schema::hasColumn('categories', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
