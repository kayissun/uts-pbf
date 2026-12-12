<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'content_template',
        'meta',
        'extra_fields',
    ];

    protected function casts(): array
    {
        return [
            'meta'         => 'array',
            'extra_fields' => 'array',
        ];
    }

    /**
     * Relasi One-to-Many: Satu template digunakan untuk banyak pengajuan surat.
     */
    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class);
    }
}