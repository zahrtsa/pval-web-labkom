<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'npm',
        'nama',
        'jurusan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function penggunaanKomputers(): HasMany
    {
        return $this->hasMany(PenggunaanKomputer::class);
    }

    public function currentUsage()
    {
        return $this->hasOne(PenggunaanKomputer::class)
            ->whereNull('waktu_selesai')
            ->latest();
    }

    public function isUsingKomputer(): bool
    {
        return $this->penggunaanKomputers()
            ->whereNull('waktu_selesai')
            ->exists();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Relationship ke User (via NPM)
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'npm', 'npm');
    }
}
