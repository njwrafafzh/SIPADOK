
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'visibility')) {
                $table->string('visibility', 20)
                    ->default('public');
            }

            if (!Schema::hasColumn('documents', 'retention_years')) {
                // NULL berarti selamanya.
                $table->unsignedTinyInteger('retention_years')
                    ->nullable();
            }

            if (!Schema::hasColumn('documents', 'retention_started_at')) {
                $table->timestamp('retention_started_at')
                    ->nullable();
            }

            if (!Schema::hasColumn('documents', 'expires_at')) {
                $table->timestamp('expires_at')
                    ->nullable()
                    ->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'expires_at')) {
                $table->dropIndex(['expires_at']);
                $table->dropColumn('expires_at');
            }

            foreach ([
                'retention_started_at',
                'retention_years',
                'visibility',
            ] as $column) {
                if (Schema::hasColumn('documents', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
