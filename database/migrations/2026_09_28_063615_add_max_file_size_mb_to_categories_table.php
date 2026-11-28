<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('categories', 'max_file_size_mb')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->unsignedInteger('max_file_size_mb')
                    ->default(1)
                    ->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('categories', 'max_file_size_mb')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('max_file_size_mb');
            });
        }
    }
};