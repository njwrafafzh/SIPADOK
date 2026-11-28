<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('documents', 'subcategory')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->string('subcategory', 100)
                    ->nullable()
                    ->after('category_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documents', 'subcategory')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('subcategory');
            });
        }
    }
};
