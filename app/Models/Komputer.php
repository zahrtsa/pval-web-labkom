<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Komputer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'lab_id',
        'nomor_komputer',
        'status',
        'keterangan',
    ];

    /**
     * Get the lab that owns the komputer
     */
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    /**
     * Get all penggunaan records for this komputer
     */
    public function penggunaanKomputers(): HasMany
    {
        return $this->hasMany(PenggunaanKomputer::class);
    }

    /**
     * Get current active usage
     */
    public function currentUsage()
    {
        return $this->hasOne(PenggunaanKomputer::class)
            ->whereNull('waktu_selesai')
            ->latest();
    }

    /**
     * Check if komputer is currently in use
     */
    public function isInUse(): bool
    {
        return $this->penggunaanKomputers()
            ->whereNull('waktu_selesai')
            ->exists();
    }

    /**
     * Scope untuk komputer yang aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope untuk komputer yang tersedia (aktif & tidak digunakan)
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'aktif')
            ->whereDoesntHave('penggunaanKomputers', function($q) {
                $q->whereNull('waktu_selesai');
            });
    }
}
