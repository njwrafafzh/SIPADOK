<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('documents', 'physical_location')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->string('physical_location', 255)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documents', 'physical_location')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('physical_location');
            });
        }
    }
};
