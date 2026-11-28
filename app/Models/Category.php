<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'max_file_size_mb',
    ];

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}