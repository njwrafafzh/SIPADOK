<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('subcategories')) {
            Schema::create('subcategories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->timestamps();
            });
        }

        $now = now();
        $names = [
            'Akademik',
            'Administrasi',
            'Kemahasiswaan',
            'Keuangan',
            'Kepegawaian',
            'Sarana dan Prasarana',
            'Penelitian',
            'Pengabdian kepada Masyarakat',
            'Kerja Sama',
            'Perencanaan',
            'Teknologi Informasi',
            'Perpustakaan',
            'Humas dan Protokol',
            'Lainnya',
        ];

        DB::table('subcategories')->insertOrIgnore(
            array_map(fn (string $name) => [
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ], $names)
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('subcategories');
    }
};
