<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kunjungan_id',
        'ruangan_id',
        'penyakitPasien',
        'diagnosa_dokter',
        'perawatan',
        'obat',
        'dosis',
        'tanggalMasuk',
        'tanggalKeluar',
        'status'
    ];

    // Tidak perlu cast karena field adalah text di migration
    // protected $casts = [
    //     'tanggalMasuk' => 'date',
    //     'tanggalKeluar' => 'date'
    // ];

    /**
     * Relationship dengan Kunjungan
     * Riwayat belongs to Kunjungan
     */
    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id', 'id');
    }

    /**
     * Relationship dengan Ruangan
     * Riwayat belongs to Ruangan
     */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id', 'id');
    }

    /**
     * Get pasien through kunjungan
     */
    public function pasien()
    {
        return $this->hasOneThrough(Pasien::class, Kunjungan::class, 'id', 'id', 'kunjungan_id', 'pasien_id');
    }

    /**
     * Get dokter through kunjungan
     */
    public function dokter()
    {
        return $this->hasOneThrough(Dokter::class, Kunjungan::class, 'id', 'id', 'kunjungan_id', 'dokter_id');
    }

    /**
     * Scope untuk filter status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter bulan tertentu
     */
    public function scopeByMonth($query, $month, $year = null)
    {
        if ($year) {
            return $query->whereMonth('tanggalMasuk', $month)
                         ->whereYear('tanggalMasuk', $year);
        }
        return $query->whereMonth('tanggalMasuk', $month);
    }
}