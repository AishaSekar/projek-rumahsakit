<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan';

    protected $fillable = [
        'kodeRuangan',
        'namaRuangan',
        'dayaTampung',
        'lokasi',
    ];

    /**
     * Relationship dengan Pasien
     * Ruangan has many Pasien berdasarkan nomorKamar
     */
    public function pasiens()
    {
        return $this->hasMany(Pasien::class, 'nomorKamar', 'id');
    }

    /**
     * Get jumlah pasien yang sedang menempati ruangan ini
     */
    public function getJumlahPasienAttribute()
    {
        return $this->pasiens()->where('status', 'sakit')->count();
    }

    public function riwayats()
    {
        return $this->hasMany(Riwayat::class, 'ruangan_id', 'id');
    }

    /**
     * Check apakah ruangan masih tersedia
     */

    public function getCurrentOccupancy()
    {
        return $this->riwayats()
            ->where('status', 'sakit')
            ->whereNull('tanggalKeluar')
            ->distinct('kunjungan_id')
            ->count();
    }

    /**
     * Check if room is available
     */
    public function isAvailable()
    {
        return $this->getCurrentOccupancy() < $this->dayaTampung;
    }

    /**
     * Get available capacity
     */
    public function getAvailableCapacity()
    {
        return $this->dayaTampung - $this->getCurrentOccupancy();
    }

    /**
     * Get occupancy percentage
     */
    public function getOccupancyPercentage()
    {
        if ($this->dayaTampung == 0) return 0;
        return ($this->getCurrentOccupancy() / $this->dayaTampung) * 100;
    }

    /**
     * Scope untuk filter ruangan yang tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->whereHas('riwayats', function($q) {
            $q->select(DB::raw('COUNT(DISTINCT kunjungan_id)'))
              ->where('status', 'sakit')
              ->whereNull('tanggalKeluar')
              ->havingRaw('COUNT(DISTINCT kunjungan_id) < ruangans.dayaTampung');
        }, '<', DB::raw('ruangans.dayaTampung'))
        ->orWhereDoesntHave('riwayats');
    }

    /**
     * Get patients currently in this room
     */
    public function currentPatients()
    {
        return $this->riwayats()
            ->where('status', 'sakit')
            ->whereNull('tanggalKeluar')
            ->with(['kunjungan.pasien'])
            ->get()
            ->pluck('kunjungan.pasien')
            ->unique('id');
    }

    /**
     * Get room status
     */
    public function getStatusAttribute()
    {
        $occupancy = $this->getCurrentOccupancy();
        
        if ($occupancy == 0) {
            return 'kosong';
        } elseif ($occupancy < $this->dayaTampung) {
            return 'tersedia';
        } else {
            return 'penuh';
        }
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        $status = $this->getStatusAttribute();
        
        switch ($status) {
            case 'kosong':
                return 'success';
            case 'tersedia':
                return 'warning';
            case 'penuh':
                return 'danger';
            default:
                return 'secondary';
        }
    }
}