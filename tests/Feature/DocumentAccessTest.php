<?php

use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentAccessRequest;
use App\Models\User;
use App\Notifications\DocumentAccessNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

function makeAccessTestDocument(string $level = 'terbatas'): Document
{
    $owner = User::factory()->create(['role' => 'user']);
    $category = Category::create(['name' => ucfirst(str_replace('_', ' ', $level))]);
    $path = "documents/{$level}-test.pdf";
    Storage::disk('local')->put($path, '%PDF-1.4 test');

    return Document::create([
        'user_id' => $owner->id,
        'category_id' => $category->id,
        'title' => 'Dokumen Uji',
        'description' => 'Dokumen uji akses',
        'file_path' => $path,
        'file_disk' => 'local',
        'file_name' => basename($path),
        'file_size' => 15,
        'status' => 'approved',
        'visibility' => 'public',
        'access_level' => $level,
    ]);
}

beforeEach(function () {
    Storage::fake('local');
    Notification::fake();
});

test('a restricted document is denied until an active grant exists', function () {
    $document = makeAccessTestDocument('terbatas');
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)->get(route('documents.view', $document))->assertForbidden();

    DB::table('document_user_access')->insert([
        'document_id' => $document->id,
        'user_id' => $user->id,
        'granted_by' => $document->user_id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $this->actingAs($user)->get(route('documents.view', $document))->assertOk();

    DB::table('document_user_access')->where('document_id', $document->id)->where('user_id', $user->id)->update(['revoked_at' => now()]);
    $this->actingAs($user)->get(route('documents.view', $document))->assertForbidden();
});

test('a user can request access and admin approval grants it and notifies the requester', function () {
    $document = makeAccessTestDocument('rahasia');
    $user = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($user)->post(route('documents.access-requests.store', $document), ['reason' => 'Diperlukan untuk tugas penelitian.'])
        ->assertSessionHas('success');
    $accessRequest = DocumentAccessRequest::where('document_id', $document->id)->where('user_id', $user->id)->firstOrFail();
    expect($accessRequest->status)->toBe('pending');

    $this->actingAs($admin)->patch(route('access-requests.decide', $accessRequest), ['decision' => 'approved'])
        ->assertSessionHas('success');
    expect(DB::table('document_user_access')->where('document_id', $document->id)->where('user_id', $user->id)->whereNull('revoked_at')->exists())->toBeTrue();
    Notification::assertSentTo($user, DocumentAccessNotification::class);
});

test('sangat rahasia documents cannot be opened by another user even when a pivot grant exists', function () {
    $document = makeAccessTestDocument('sangat_rahasia');
    $user = User::factory()->create(['role' => 'user']);
    DB::table('document_user_access')->insert([
        'document_id' => $document->id,
        'user_id' => $user->id,
        'granted_by' => $document->user_id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($user)->get(route('documents.view', $document))->assertForbidden();
});
