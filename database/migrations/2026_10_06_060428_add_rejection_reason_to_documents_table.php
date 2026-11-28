<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom alasan penolakan.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('documents', 'rejection_reason')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->text('rejection_reason')
                    ->nullable()
                    ->after('description');
            });
        }
    }

    /**
     * Menghapus kolom alasan penolakan.
     */
    public function down(): void
    {
        if (Schema::hasColumn('documents', 'rejection_reason')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('rejection_reason');
            });
        }
    }
};