<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
        'is_other',
        'is_promoted',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_other' => 'boolean',
        'is_promoted' => 'boolean',
    ];

    /**
     * Petugas yang bertugas pada kategori ini.
     */
    public function petugas(): HasMany
    {
        return $this->hasMany(User::class)->where('role', User::ROLE_PETUGAS)->where('is_active', true);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
