<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentAccessRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = Auth::user();
    $isAdmin = $user->role === 'admin';

    if ($user->role === 'admin_fakultas') {
        abort_if(blank($user->faculty), 403, 'Akun admin fakultas belum ditetapkan fakultasnya.');

        $facultyQuery = Document::query()
            ->where('access_level', 'biasa')
            ->where('visibility', '!=', 'admin_only')
            ->whereHas('category', fn ($category) => $category->where('name', 'Biasa'))
            ->forFacultyAdminVisibility($user);

        return view('dashboard-faculty-admin', [
            'faculty' => $user->faculty,
            'totalDocuments' => (clone $facultyQuery)->count(),
            'approvedDocuments' => (clone $facultyQuery)->where('status', 'approved')->count(),
            'pendingDocuments' => (clone $facultyQuery)->where('status', 'pending')->count(),
            'documentGroups' => [
                [
                    'title' => 'Dokumen Biasa — Semua Orang',
                    'description' => 'Dokumen Biasa yang dapat dilihat semua pengguna.',
                    'documents' => (clone $facultyQuery)->where('audience_scope', 'all')
                        ->where('status', 'approved')->with(['category', 'user'])->latest()->take(6)->get(),
                ],
                [
                    'title' => 'Dokumen Fakultas',
                    'description' => 'Dokumen Biasa yang dibatasi untuk fakultas ini.',
                    'documents' => (clone $facultyQuery)->where('audience_scope', 'faculty')
                        ->with(['category', 'user'])->latest()->take(6)->get(),
                ],
            ],
        ]);
    }

    $myTotalDocuments = 0;
    $myApprovedDocuments = 0;
    $myPendingDocuments = 0;
    $myRejectedDocuments = 0;
    $latestOwnDocument = null;

    if ($isAdmin) {
        /*
        |--------------------------------------------------------------------------
        | Dashboard Admin
        |--------------------------------------------------------------------------
        */

        // Statistik seluruh dokumen.
        $totalDocuments = Document::count();
        $totalCategories = Category::count();

        $pendingDocuments = Document::where('status', 'pending')->count();
        $approvedDocuments = Document::where('status', 'approved')->count();
        $rejectedDocuments = Document::where('status', 'rejected')->count();

        // Dokumen publik terbaru.
        $dashboardDocuments = Document::with(['category', 'user'])
            ->where('visibility', 'public')
            ->latest()
            ->take(5)
            ->get();

        // Dokumen khusus admin.
        $dashboardAdminOnlyDocuments = Document::with(['category', 'user'])
            ->where('visibility', 'admin_only')
            ->latest()
            ->take(5)
            ->get();

        // Aktivitas terbaru.
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();

    } else {
        /*
        |--------------------------------------------------------------------------
        | Dashboard User Biasa
        |--------------------------------------------------------------------------
        |
        | User biasa hanya melihat dokumen kategori Biasa yang sudah disetujui.
        | Kategori Terbatas, Rahasia, dan Sangat Rahasia tidak ditampilkan di
        | dashboard ini. Pengecekan izin khusus untuk kategori Terbatas,
        | Rahasia, dan Sangat Rahasia perlu diterapkan pada sistem akses dokumen.
        |--------------------------------------------------------------------------
        */

        // Statistik dokumen kategori Biasa milik user.
        $myTotalDocuments = Document::where('user_id', $user->id)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->count();

        $myApprovedDocuments = Document::where('user_id', $user->id)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->where('status', 'approved')
            ->count();

        $myPendingDocuments = Document::where('user_id', $user->id)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->where('status', 'pending')
            ->count();

        $myRejectedDocuments = Document::where('user_id', $user->id)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->where('status', 'rejected')
            ->count();

        // Hanya dokumen kategori Biasa yang sudah disetujui.
        $dashboardDocuments = Document::with(['category', 'user'])
            ->where('visibility', 'public')
            ->where('status', 'approved')
            ->where('access_level', 'biasa')
            ->forAudience($user)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->latest()
            ->take(5)
            ->get();

        // Dokumen kategori Biasa terbaru milik user.
        $latestOwnDocument = Document::where('user_id', $user->id)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->latest()
            ->first();

        // Statistik publik hanya menghitung kategori Biasa yang disetujui.
        $totalDocuments = Document::where('visibility', 'public')
            ->where('status', 'approved')
            ->where('access_level', 'biasa')
            ->forAudience($user)
            ->whereHas('category', function ($query) {
                $query->where('name', 'Biasa');
            })
            ->count();

        $totalCategories = Category::where('name', 'Biasa')
            ->whereHas('documents', function ($query) use ($user) {
                $query->where('visibility', 'public')
                    ->where('status', 'approved')
                    ->where('access_level', 'biasa')
                    ->forAudience($user);
            })
            ->count();

        // Statistik status untuk dashboard user.
        $pendingDocuments = $myPendingDocuments;
        $approvedDocuments = $myApprovedDocuments;
        $rejectedDocuments = $myRejectedDocuments;

        // Informasi khusus admin tidak ditampilkan kepada user.
        $dashboardAdminOnlyDocuments = collect();
        $recentActivities = collect();
    }

    return view('dashboard', compact(
        'totalDocuments',
        'totalCategories',
        'pendingDocuments',
        'approvedDocuments',
        'rejectedDocuments',
        'recentActivities',
        'isAdmin',
        'dashboardDocuments',
        'dashboardAdminOnlyDocuments',
        'myTotalDocuments',
        'myApprovedDocuments',
        'myPendingDocuments',
        'myRejectedDocuments',
        'latestOwnDocument'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Semua Pengguna yang Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dokumen Arsip
    |--------------------------------------------------------------------------
    */

    Route::get('/documents', [DocumentController::class, 'index'])
        ->name('documents.index');

    Route::get('/documents/create', [DocumentController::class, 'create'])
        ->name('documents.create');

    Route::post('/documents', [DocumentController::class, 'store'])
        ->name('documents.store');

    Route::post('/documents/{document}/access-requests', [DocumentAccessRequestController::class, 'store'])->whereNumber('document')->name('documents.access-requests.store');
    Route::get('/my-access-requests', [DocumentAccessRequestController::class, 'mine'])->name('access-requests.mine');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{notification}', [NotificationController::class, 'open'])->name('notifications.open');


    /*
    |--------------------------------------------------------------------------
    | Preview dan Download Dokumen
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/documents/{document}/view',
        [DocumentController::class, 'view']
    )
        ->whereNumber('document')
        ->name('documents.view');

    Route::get(
        '/documents/{document}/download',
        [DocumentController::class, 'download']
    )
        ->whereNumber('document')
        ->name('documents.download');


    /*
    |--------------------------------------------------------------------------
    | Profile Pengguna
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Khusus Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->group(function () {

        Route::get('/documents/faculties', [DocumentController::class, 'facultyDocuments'])
            ->name('documents.faculties');

        Route::get('/access-requests', [DocumentAccessRequestController::class, 'index'])->name('access-requests.index');
        Route::patch('/access-requests/{accessRequest}', [DocumentAccessRequestController::class, 'decide'])->whereNumber('accessRequest')->name('access-requests.decide');
        Route::delete('/access-requests/{accessRequest}', [DocumentAccessRequestController::class, 'revoke'])->whereNumber('accessRequest')->name('access-requests.revoke');

        // Manajemen User.
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('users.role.update');
        Route::resource('users', UserController::class)
            ->except(['show']);

        // Manajemen Kategori Arsip.
        Route::post('/categories/subcategories', [CategoryController::class, 'storeSubcategory'])
            ->name('categories.subcategories.store');
        Route::delete('/categories/subcategories/{subcategory}', [CategoryController::class, 'destroySubcategory'])
            ->name('categories.subcategories.destroy');

        Route::resource('categories', CategoryController::class);


        /*
        |--------------------------------------------------------------------------
        | Rekap Dokumen Per Kategori Per Bulan
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/documents/recap/monthly',
            [DocumentController::class, 'monthlyRecap']
        )->name('documents.recap');


        /*
        |--------------------------------------------------------------------------
        | Pengaturan Akses dan Masa Tampil Dokumen
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/documents/{document}/settings',
            [DocumentController::class, 'editSettings']
        )
            ->whereNumber('document')
            ->name('documents.settings.edit');

        Route::patch(
            '/documents/{document}/settings',
            [DocumentController::class, 'updateSettings']
        )
            ->whereNumber('document')
            ->name('documents.settings.update');


        /*
        |--------------------------------------------------------------------------
        | Edit Dokumen
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/documents/{document}/edit',
            [DocumentController::class, 'edit']
        )
            ->whereNumber('document')
            ->name('documents.edit');

        Route::put(
            '/documents/{document}',
            [DocumentController::class, 'update']
        )
            ->whereNumber('document')
            ->name('documents.update');

        Route::patch(
            '/documents/{document}',
            [DocumentController::class, 'update']
        )
            ->whereNumber('document')
            ->name('documents.update.patch');


        /*
        |--------------------------------------------------------------------------
        | Hapus Dokumen
        |--------------------------------------------------------------------------
        */

        Route::delete(
            '/documents/{document}',
            [DocumentController::class, 'destroy']
        )
            ->whereNumber('document')
            ->name('documents.destroy');


        /*
        |--------------------------------------------------------------------------
        | Approval Dokumen
        |--------------------------------------------------------------------------
        */

        Route::patch(
            '/documents/{document}/status',
            [DocumentController::class, 'updateStatus']
        )
            ->whereNumber('document')
            ->name('documents.status');


        /*
        |--------------------------------------------------------------------------
        | Log Aktivitas
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/activity-logs',
            [ActivityLogController::class, 'index']
        )->name('activity_logs.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Detail Dokumen
    |--------------------------------------------------------------------------
    */

    Route::get('/documents/{document}', [DocumentController::class, 'show'])
        ->whereNumber('document')
        ->name('documents.show');
});


/*
|--------------------------------------------------------------------------
| Autentikasi Laravel
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
