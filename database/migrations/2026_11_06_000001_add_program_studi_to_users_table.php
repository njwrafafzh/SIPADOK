<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'program_studi')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('program_studi', 150)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'program_studi')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('program_studi');
            });
        }
    }
};
