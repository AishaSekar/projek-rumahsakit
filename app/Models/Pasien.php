<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomorPasien',
        'namaPasien', 
        'tanggalLahir',
        'jenisKelamin',
        'alamatPasien',
        'kotaPasien',
        'usiaPasien',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship dengan Dokter
     * Pasien belongs to Dokter berdasarkan idDokter
     */
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'idDokter', 'idDokter');
    }

    /**
     * Relationship dengan Ruangan
     * Pasien belongs to Ruangan berdasarkan nomorKamar
     */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'nomorKamar', 'id');
    }
}