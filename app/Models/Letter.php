<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_template_id',
        'resident_id',
        'resident_snapshot',
        'village_snapshot',
        'official_snapshot',
        'title',
        'letter_number',
        'reference',
        'status',
        'payload',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'resident_snapshot' => 'array',
            'village_snapshot'  => 'array',
            'official_snapshot' => 'array',
            'payload'           => 'array',
            'meta'              => 'array',
        ];
    }

    /**
     * Relasi BelongsTo ke template surat.
     */
    public function letterTemplate(): BelongsTo
    {
        return $this->belongsTo(LetterTemplate::class);
    }

    /**
     * Relasi BelongsTo ke penduduk pemohon.
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }
}