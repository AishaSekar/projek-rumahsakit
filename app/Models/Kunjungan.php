<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;

class Kunjungan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomorRekamMedis',
        'user_id',
        'pasien_id',
        'operator_id',
        'dokter_id',
        'keluhan',
        'jenis_perawatan',
        'tanggal_request',
        'tanggal_kunjungan',
        'status'
    ];

    protected $casts = [
        // Tidak perlu cast karena field tanggal_request dan tanggal_kunjungan adalah text
        // 'tanggal_request' => 'datetime',
        // 'tanggal_kunjungan' => 'datetime'
    ];

    /**
     * Relationship dengan User (yang request)
     * Kunjungan belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relationship dengan Pasien
     * Kunjungan belongs to Pasien
     */
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id', 'id');
    }

    /**
     * Relationship dengan Operator
     * Kunjungan belongs to User (operator)
     */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id', 'id');
    }

    /**
     * Relationship dengan Dokter
     * Kunjungan belongs to Dokter
     */
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'id');
    }

    /**
     * Relationship dengan Riwayat
     * Kunjungan has many Riwayat
     */
    public function riwayats()
    {
        return $this->hasMany(Riwayat::class, 'kunjungan_id', 'id');
    }

    /**
     * Get latest riwayat
     */
    public function latestRiwayat()
    {
        return $this->hasOne(Riwayat::class, 'kunjungan_id', 'id')->latest();
    }

    /**
     * Scope untuk filter status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter berdasarkan user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk filter berdasarkan dokter
     */
    public function scopeByDokter($query, $dokterId)
    {
        return $query->where('dokter_id', $dokterId);
    }

    /**
     * Scope untuk filter berdasarkan operator
     */
    public function scopeByOperator($query, $operatorId)
    {
        return $query->where('operator_id', $operatorId);
    }

    /**
     * Scope untuk filter bulan tertentu
     */
    public function scopeByMonth($query, $month, $year = null)
    {
        if ($year) {
            return $query->whereMonth('created_at', $month)
                         ->whereYear('created_at', $year);
        }
        return $query->whereMonth('created_at', $month);
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'diproses' => 'info',
            'diterima' => 'success',
            'ditolak' => 'danger',
            'selesai' => 'primary',
            'dibatalkan' => 'secondary'
        ];

        return $colors[$this->status] ?? 'secondary';
    }
}