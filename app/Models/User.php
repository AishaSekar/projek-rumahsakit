<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi dengan Dokter
    public function dokter()
    {
        return $this->hasOne(Dokter::class);
    }

    public function pasien()
    {
        return $this->hasOne(Pasien::class);
    }

    public function isPatient()
    {
        return $this->role === 'patient' || $this->role === 'user';
    }

    // Method untuk cek apakah user adalah dokter
    public function isDokter()
    {
        return $this->role === 'dokter';
    }

    // Method untuk cek apakah user memiliki data dokter
    public function hasDokterData()
    {
        return $this->dokter()->exists();
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}