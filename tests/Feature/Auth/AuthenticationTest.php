<?php

use App\Models\User;
use Illuminate\Support\Facades\Http;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'username' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'username' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('campus login refreshes only the local display name from the profile response', function () {
    config(['services.campus_api.url' => 'https://bridge.uinssc.ac.id']);
    Http::fake([
        'bridge.uinssc.ac.id/api/v2/portal/login' => Http::response([
            'status' => true,
            'data' => ['token' => 'test-campus-token'],
        ]),
        'bridge.uinssc.ac.id/api/v2/profil' => Http::response([
            'status' => true,
            'message' => 'Berhasil',
            'data' => [
                'id' => 123,
                'nama' => 'Nama Mahasiswa',
                'nim' => '12345678',
                'email' => 'campus@example.com',
                'role' => 'mahasiswa',
            ],
        ]),
    ]);

    $user = User::factory()->create([
        'name' => 'User Demo',
        'email' => 'local@example.com',
        'campus_id' => '12345678',
        'role' => 'admin',
    ]);

    $response = $this->post('/login', [
        'username' => '12345678',
        'password' => 'campus-password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
    expect($user->fresh()->name)->toBe('Nama Mahasiswa')
        ->and($user->fresh()->email)->toBe('local@example.com')
        ->and($user->fresh()->role)->toBe('admin')
        ->and(session('campus_api_token'))->toBe('test-campus-token');

    Http::assertSent(fn ($request) => $request->url() === 'https://bridge.uinssc.ac.id/api/v2/profil'
        && $request->method() === 'GET'
        && $request->hasHeader('Authorization', 'Bearer test-campus-token'));
});

test('first successful campus login creates a standard local account', function () {
    config(['services.campus_api.url' => 'https://bridge.uinssc.ac.id']);
    Http::fake([
        'bridge.uinssc.ac.id/api/v2/portal/login' => Http::response([
            'status' => true,
            'data' => ['token' => 'test-campus-token'],
        ]),
        'bridge.uinssc.ac.id/api/v2/profil' => Http::response([
            'status' => true,
            'message' => 'Data Found',
            'data' => [
                'nim' => '22334455',
                'nama' => 'Mahasiswa Baru',
                'email' => 'student@example.com',
                'email_kampus' => 'student@campus.example',
                'role' => 'mahasiswa',
            ],
        ]),
    ]);

    $response = $this->post('/login', [
        'username' => '22334455',
        'password' => 'campus-password',
    ]);

    $user = User::where('campus_id', '22334455')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
    expect($user->name)->toBe('Mahasiswa Baru')
        ->and($user->email)->toBe('student@campus.example')
        ->and($user->role)->toBe('user')
        ->and($user->email_verified_at)->not->toBeNull()
        ->and($user->password)->not->toBe('campus-password');

    Http::assertSent(fn ($request) => $request->url() === 'https://bridge.uinssc.ac.id/api/v2/portal/login'
        && $request->method() === 'POST'
        && $request->data() === [
            'username' => '22334455',
            'password' => 'campus-password',
        ]
        && $request->hasHeader('Content-Type', 'application/x-www-form-urlencoded'));
});

test('first campus login does not claim an email used by another local account', function () {
    config(['services.campus_api.url' => 'https://bridge.uinssc.ac.id']);
    Http::fake([
        'bridge.uinssc.ac.id/api/v2/portal/login' => Http::response([
            'status' => true,
            'data' => ['token' => 'test-campus-token'],
        ]),
        'bridge.uinssc.ac.id/api/v2/profil' => Http::response([
            'status' => true,
            'data' => [
                'nim' => '22334455',
                'nama' => 'Mahasiswa Baru',
                'email' => 'same@example.com',
            ],
        ]),
    ]);

    $existingUser = User::factory()->create([
        'email' => 'same@example.com',
        'campus_id' => '99887766',
        'role' => 'admin',
    ]);

    $response = $this->from('/login')->post('/login', [
        'username' => '22334455',
        'password' => 'campus-password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
    $linkedCampusUser = User::where('campus_id', '22334455')->firstOrFail();
    expect($linkedCampusUser->email)->toBe('kampus-' . hash('sha256', '22334455') . '@sipadok.local')
        ->and($existingUser->fresh()->campus_id)->toBe('99887766')
        ->and($existingUser->fresh()->role)->toBe('admin');
});

test('lecturers can log in with NIP when the profile has no student-style name fields', function () {
    config(['services.campus_api.url' => 'https://bridge.uinssc.ac.id']);
    Http::fake([
        'bridge.uinssc.ac.id/api/v2/portal/login' => Http::response([
            'status' => true,
            'data' => ['token' => 'test-campus-token'],
        ]),
        'bridge.uinssc.ac.id/api/v2/profil' => Http::response([
            'status' => true,
            'data' => ['nip' => '198701012010011001', 'role' => 'dosen'],
        ]),
    ]);

    $response = $this->from('/login')->post('/login', [
        'username' => '198701012010011001',
        'password' => 'campus-password',
    ]);

    $user = User::where('campus_id', '198701012010011001')->firstOrFail();
    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
    expect($user->name)->toBe('Pengguna Kampus 198701012010011001')
        ->and($user->member_type)->toBe('dosen')
        ->and($user->role)->toBe('user')
        ->and(str_ends_with($user->email, '@sipadok.local'))->toBeTrue();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('campus logout calls the API and still logs out locally', function () {
    config(['services.campus_api.url' => 'https://bridge.uinssc.ac.id']);
    Http::fake(['bridge.uinssc.ac.id/api/v2/logout' => Http::response(['status' => true])]);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->withSession([
        'campus_api_token' => 'test-campus-token',
    ])->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
    Http::assertSent(fn ($request) => $request->url() === 'https://bridge.uinssc.ac.id/api/v2/logout'
        && $request->method() === 'POST'
        && $request->hasHeader('Authorization', 'Bearer test-campus-token'));
});
