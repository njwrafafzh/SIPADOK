<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'member_type',
    'campus_id',
    'program_studi',
    'faculty',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const FACULTIES = [
        'Fakultas Ilmu Tarbiyah dan Keguruan (FITK)',
        'Fakultas Ekonomi dan Bisnis Islam (FEBI)',
        'Fakultas Syariah',
        'Fakultas Dakwah dan Komunikasi Islam (FDKI)',
        'Fakultas Ushuluddin dan Adab (FUA)',
    ];

    public static function normalizeFaculty(mixed $faculty): ?string
    {
        if (is_object($faculty)) {
            $faculty = (array) $faculty;
        }

        if (is_array($faculty)) {
            foreach ([
                'nama_fakultas', 'fakultas_nama', 'faculty_name', 'nama fakultas',
                'fakultas', 'faculty', 'nama', 'name', 'label',
            ] as $key) {
                if (array_key_exists($key, $faculty)) {
                    $normalized = self::normalizeFaculty($faculty[$key]);
                    if ($normalized !== null) {
                        return $normalized;
                    }
                }
            }

            return null;
        }

        if (! is_string($faculty) || trim($faculty) === '') {
            return null;
        }

        $value = mb_strtolower(trim($faculty));

        return match (true) {
            str_contains($value, 'fitk'), str_contains($value, 'ilmu tarbiyah'), str_contains($value, 'tarbiyah dan keguruan') => self::FACULTIES[0],
            str_contains($value, 'febi'), str_contains($value, 'ekonomi dan bisnis islam'), str_contains($value, 'ekonomi syariah') => self::FACULTIES[1],
            str_contains($value, 'fdki'), str_contains($value, 'dakwah dan komunikasi') => self::FACULTIES[3],
            str_contains($value, 'fua'), str_contains($value, 'ushuluddin'), str_contains($value, 'ushuludin') => self::FACULTIES[4],
            str_contains($value, 'syariah') => self::FACULTIES[2],
            default => null,
        };
    }

    public function isFacultyAdmin(): bool
    {
        return $this->role === 'admin_fakultas';
    }

    public static function inferCampusMemberType(mixed $campusId): ?string
    {
        if (! is_string($campusId) || ! preg_match('/^\d+$/', trim($campusId))) {
            return null;
        }

        $length = strlen(trim($campusId));

        return $length === 18 ? 'dosen' : (($length >= 6 && $length <= 12) ? 'mahasiswa' : null);
    }

    public function campusAccountType(): ?string
    {
        return $this->member_type ?: self::inferCampusMemberType($this->campus_id);
    }

    public function isNimAccount(): bool
    {
        return $this->campusAccountType() === 'mahasiswa' && filled($this->campus_id);
    }

    public function isNipAccount(): bool
    {
        return $this->campusAccountType() === 'dosen' && filled($this->campus_id);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function documentAccessRequests()
    {
        return $this->hasMany(DocumentAccessRequest::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
