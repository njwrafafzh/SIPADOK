<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'letter_number')) {
                $table->string('letter_number', 100)->nullable();
            }

            if (!Schema::hasColumn('documents', 'letter_date')) {
                $table->date('letter_date')->nullable();
            }

            if (!Schema::hasColumn('documents', 'letter_recipient')) {
                $table->string('letter_recipient', 255)->nullable();
            }

            if (!Schema::hasColumn('documents', 'access_level')) {
                $table->string('access_level', 30)
                    ->default('biasa')
                    ->index();
            }
        });

        if (!Schema::hasTable('document_user_access')) {
            Schema::create('document_user_access', function (Blueprint $table) {
                $table->id();

                $table->foreignId('document_id')
                    ->constrained('documents')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->foreignId('granted_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->timestamps();

                $table->unique(
                    ['document_id', 'user_id'],
                    'document_user_access_unique'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('document_user_access');

        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'letter_number')) {
                $table->dropColumn('letter_number');
            }

            if (Schema::hasColumn('documents', 'letter_date')) {
                $table->dropColumn('letter_date');
            }

            if (Schema::hasColumn('documents', 'letter_recipient')) {
                $table->dropColumn('letter_recipient');
            }

            if (Schema::hasColumn('documents', 'access_level')) {
                $table->dropIndex(['access_level']);
                $table->dropColumn('access_level');
            }
        });
    }
};