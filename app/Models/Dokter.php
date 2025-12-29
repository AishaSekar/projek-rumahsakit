<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'idDokter',
        'namaDokter',
        'tanggalLahir',
        'spesialisasi',
        'lokasiPraktik',
        'jamPraktik'
    ];

    protected $casts = [
        'tanggalLahir' => 'date'
    ];

    // Relasi dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}