<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Resident extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nik',
        'name',
        'password',
        'gender',
        'birth_place',
        'birth_date',
        'religion',
        'occupation',
        'education',
        'marital_status',
        'address',
        'rt',
        'rw',
        'phone',
        'meta',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'password'   => 'hashed',
            'meta'       => 'array',
        ];
    }

    /**
     * Relasi One-to-Many: Satu penduduk dapat mengajukan banyak surat.
     */
    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class);
    }
}