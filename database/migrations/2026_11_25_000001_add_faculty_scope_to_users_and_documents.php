<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'faculty')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('faculty', 150)->nullable()->index()->after('program_studi');
            });
        }

        if (! Schema::hasColumn('documents', 'faculty')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->string('faculty', 150)->nullable()->index()->after('user_id');
            });
        }

        if (! Schema::hasColumn('documents', 'audience_scope')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->string('audience_scope', 20)->default('all')->after('faculty');
            });
        }

        if (Schema::hasColumn('users', 'faculty') && Schema::hasColumn('documents', 'faculty')) {
            DB::table('documents')
                ->join('users', 'documents.user_id', '=', 'users.id')
                ->whereNull('documents.faculty')
                ->whereNotNull('users.faculty')
                ->update(['documents.faculty' => DB::raw('users.faculty')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documents', 'audience_scope')) {
            Schema::table('documents', fn (Blueprint $table) => $table->dropColumn('audience_scope'));
        }

        if (Schema::hasColumn('documents', 'faculty')) {
            Schema::table('documents', fn (Blueprint $table) => $table->dropColumn('faculty'));
        }

        if (Schema::hasColumn('users', 'faculty')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn('faculty'));
        }
    }
};
