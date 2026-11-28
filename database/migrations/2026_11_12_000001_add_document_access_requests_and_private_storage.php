<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'member_type')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('member_type', 20)->nullable()->after('role'));
        }

        if (Schema::hasTable('documents') && !Schema::hasColumn('documents', 'file_disk')) {
            Schema::table('documents', fn (Blueprint $table) => $table->string('file_disk', 30)->default('public')->after('file_path'));
        }

        if (Schema::hasTable('document_user_access')) {
            Schema::table('document_user_access', function (Blueprint $table) {
                if (!Schema::hasColumn('document_user_access', 'revoked_at')) $table->timestamp('revoked_at')->nullable();
                if (!Schema::hasColumn('document_user_access', 'revoked_by')) $table->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('document_access_requests')) {
            Schema::create('document_access_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('document_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('reason')->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->text('decision_note')->nullable();
                $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('decided_at')->nullable();
                $table->timestamps();
                $table->index(['document_id', 'user_id'], 'document_access_requests_document_user_index');
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive: requests, grants, and notifications may contain user data.
    }
};
