<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Document extends Model
{
    use HasFactory;

    public function scopeForFaculty($query, string $faculty)
    {
        return $query->where(function ($scope) use ($faculty) {
            $scope->where('documents.faculty', $faculty)
                ->orWhere(function ($legacy) use ($faculty) {
                    $legacy->whereNull('documents.faculty')
                        ->whereHas('user', fn ($user) => $user->where('faculty', $faculty));
                });
        });
    }

    public function scopeForFacultyAdminVisibility($query, User $user)
    {
        return $query->where(function ($scope) use ($user) {
            $scope->forFaculty($user->faculty)
                ->orWhere(function ($public) {
                    $public->where('audience_scope', 'all')
                        ->where('status', 'approved');
                });
        });
    }

    public function canBeManagedByFacultyAdmin(User $user): bool
    {
        if (blank($user->faculty)
            || $this->access_level !== 'biasa'
            || $this->visibility === 'admin_only'
            || ! $this->category()->where('name', 'Biasa')->exists()) {
            return false;
        }

        $documentFaculty = $this->faculty
            ?: ($this->relationLoaded('user') ? $this->user?->faculty : $this->user()->value('faculty'));

        return $documentFaculty === $user->faculty
            || ($this->audience_scope === 'all' && $this->status === 'approved');
    }

    public function scopeForAudience($query, User $user)
    {
        return $query->where(function ($scope) use ($user) {
            $scope->where('audience_scope', 'all')
                ->orWhere(function ($sameFaculty) use ($user) {
                    $sameFaculty->where('audience_scope', 'faculty');

                    if (filled($user->faculty)) {
                        $sameFaculty->forFaculty($user->faculty);
                    } else {
                        $sameFaculty->whereRaw('1 = 0');
                    }
                });
        });
    }

    public const SUBCATEGORIES = [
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

    protected $fillable = [
        'user_id',
        'faculty',
        'audience_scope',
        'category_id',
        'subcategory',
        'physical_location',
        'title',
        'description',

        // Informasi surat
        'letter_number',
        'letter_date',
        'letter_recipient',

        // Klasifikasi dan pengaturan akses
        'access_level',
        'visibility',

        // Masa tampil dokumen
        'retention_years',
        'retention_started_at',
        'expires_at',

        // File dan status
        'rejection_reason',
        'file_path',
        'file_disk',
        'file_name',
        'file_size',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'letter_date' => 'date',
            'retention_started_at' => 'datetime',
            'expires_at' => 'datetime',
            'retention_years' => 'integer',
            'file_size' => 'integer',
        ];
    }

    /**
     * Pengguna yang mengunggah dokumen.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kategori dokumen di database.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Pengguna yang mendapat izin khusus untuk dokumen.
     */
    public function authorizedUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'document_user_access',
            'document_id',
            'user_id'
        )
        ->withPivot(['granted_by', 'revoked_at', 'revoked_by'])
        ->withTimestamps();
    }

    public function accessRequests()
    {
        return $this->hasMany(DocumentAccessRequest::class);
    }
}
