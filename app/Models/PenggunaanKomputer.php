<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class PenggunaanKomputer extends Model
{
    use HasFactory;

    protected $fillable = [
        'komputer_id',
        'mahasiswa_id',
        'jadwal_praktikum_id',
        'jenis_penggunaan', // 'praktikum' atau 'mandiri'
        'alasan',
        'waktu_mulai',
        'waktu_selesai',
        'durasi_menit',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Event hook untuk auto-hitung durasi.
     */
    protected static function booted(): void
    {
        static::saving(function ($penggunaan) {
            if (!empty($penggunaan->waktu_mulai) && !empty($penggunaan->waktu_selesai)) {
                $mulai = Carbon::parse($penggunaan->waktu_mulai);
                $selesai = Carbon::parse($penggunaan->waktu_selesai);
                $penggunaan->durasi_menit = $mulai->diffInMinutes($selesai);
            }
        });
    }

    /* ===========================
       RELATIONSHIPS
    ============================ */

    public function komputer(): BelongsTo
    {
        return $this->belongsTo(Komputer::class)->withDefault([
            'nomor_komputer' => 'Tidak ditentukan',
        ]);
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class)->withDefault([
            'nama' => 'Tidak diketahui',
        ]);
    }

    public function jadwalPraktikum(): BelongsTo
    {
        return $this->belongsTo(JadwalPraktikum::class, 'jadwal_praktikum_id')->withDefault([
            'mata_kuliah' => 'Umum / Mandiri',
        ]);
    }

    /* ===========================
       ACCESSORS & HELPERS
    ============================ */

    // Cek apakah sedang aktif
    public function getIsActiveAttribute(): bool
    {
        return is_null($this->waktu_selesai);
    }

    // Format waktu mulai dan selesai
    public function getWaktuMulaiFormattedAttribute(): string
    {
        return $this->waktu_mulai ? $this->waktu_mulai->format('H:i:s d/m/Y') : '-';
    }

    public function getWaktuSelesaiFormattedAttribute(): string
    {
        return $this->waktu_selesai ? $this->waktu_selesai->format('H:i:s d/m/Y') : '-';
    }

    // Hitung durasi dalam jam:menit
    public function getDurasiFormattedAttribute(): string
    {
        if ($this->durasi_menit) {
            $jam = floor($this->durasi_menit / 60);
            $menit = $this->durasi_menit % 60;
            return ($jam > 0 ? "{$jam} jam " : '') . "{$menit} menit";
        }
        return '-';
    }

    // Status untuk tampilan
    public function getStatusLabelAttribute(): string
    {
        return $this->is_active
            ? 'Sedang Digunakan'
            : 'Selesai';
    }

    /* ===========================
       SCOPES
    ============================ */

    public function scopeActive($query)
    {
        return $query->whereNull('waktu_selesai');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('waktu_selesai');
    }

    public function scopePraktikum($query)
    {
        return $query->where('jenis_penggunaan', 'praktikum');
    }

    public function scopeMandiri($query)
    {
        return $query->where('jenis_penggunaan', 'mandiri');
    }
}
