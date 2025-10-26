<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'kode_lab',
        'nama_lab',
        'lokasi',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all komputers for this lab
     */
    public function komputers(): HasMany
    {
        return $this->hasMany(Komputer::class, 'lab_id');
    }

    /**
     * Get all jadwal praktikums for this lab
     */
    public function jadwalPraktikums(): HasMany
    {
        return $this->hasMany(JadwalPraktikum::class);
    }

    /**
     * Scope untuk lab yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }



}
