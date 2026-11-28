
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('activity_logs', 'user_id')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')
                    ->nullable()
                    ->change();
            });
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan ke NOT NULL karena log sistem
        // yang sudah tercatat boleh tetap memiliki user_id NULL.
    }
};
