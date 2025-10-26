<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class JadwalPraktikum extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_id',
        'mata_kuliah',
        'kelas',
        'dosen',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'timestamp_mulai',
        'is_active',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'timestamp_mulai' => 'datetime',
        'is_active' => 'boolean',
    ];

    /* ====================
       RELASI MODEL
       ==================== */

    // Jadwal milik satu lab
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    // Jadwal memiliki banyak catatan penggunaan komputer
    public function penggunaanKomputers(): HasMany
    {
        return $this->hasMany(PenggunaanKomputer::class, 'jadwal_id');
    }

    /* ====================
       CUSTOM ATTRIBUTEs
       ==================== */

    // Cek apakah praktikum sudah dimulai
    public function hasStarted(): bool
    {
        return !is_null($this->timestamp_mulai);
    }

    // Formatting waktu otomatis
    public function getWaktuPraktikumAttribute(): string
    {
        $mulai = Carbon::parse($this->jam_mulai)->format('H:i');
        $selesai = Carbon::parse($this->jam_selesai)->format('H:i');
        return "$mulai - $selesai";
    }

    /* ====================
       QUERY SCOPES
       ==================== */

    // Ambil jadwal aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Ambil jadwal hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', today());
    }

    // Ambil berdasarkan kelas
    public function scopeByKelas($query, string $kelas)
    {
        return $query->where('kelas', $kelas);
    }
}
