<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Ruangan;
use App\Models\Kunjungan;
use App\Models\Riwayat;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User dengan role 'user'
        $user = User::factory()->create([
            'name' => 'Torda',
            'username' => 'torda',
            'email' => 'torda@gmail.com',
            'role' => 'user',
            'password' => bcrypt('torda123'),
        ]);

        $userPasien = User::factory()->create([
            'name' => 'Cina',
            'username' => 'cina',
            'email' => 'cina12@gmail.com',
            'role' => 'user',
            'password' => bcrypt('cina1234'),
        ]);

        // User dengan role 'operator'
        $operator = User::factory()->create([
            'name' => 'Asha',
            'username' => 'asha',
            'email' => 'asha12@gmail.com',
            'role' => 'operator',
            'password' => bcrypt('asha1234'),
        ]);

        // User dengan role 'dokter'
        $dokterUser = User::factory()->create([
            'name' => 'Dominik',
            'username' => 'dominik',
            'email' => 'dominik12@gmail.com',
            'role' => 'dokter',
            'password' => bcrypt('dominik123'),
        ]);

        // Pasien (relasi ke user)
        $pasien = Pasien::create([
            'nomorPasien' => 'P001',
            'namaPasien' => 'Torda Ibrani',
            'tanggalLahir' => '1990-01-01',
            'jenisKelamin' => 'Laki-laki',
            'alamatPasien' => 'Jl. Mawar No.1',
            'kotaPasien' => 'Jakarta',
            'usiaPasien' => '35',
            'user_id' => $user->id,
        ]);

        // Dokter (relasi ke user dokter)
        $dokter = Dokter::create([
            'user_id' => $dokterUser->id,
            'idDokter' => 'D001',
            'namaDokter' => 'Dominik',
            'tanggalLahir' => '1980-05-05',
            'spesialisasi' => 'Umum',
            'lokasiPraktik' => 'RS Mawar',
            'jamPraktik' => '08:00-16:00',
        ]);

        // Ruangan
        $ruangan1 = Ruangan::create([
            'kodeRuangan' => 'R001',
            'namaRuangan' => 'Ruangan Mawar',
            'dayaTampung' => 10,
            'lokasi' => 'Lantai 1',
        ]);

        $ruangan2 = Ruangan::create([
            'kodeRuangan' => 'R002',
            'namaRuangan' => 'Ruangan Anak',
            'dayaTampung' => 10,
            'lokasi' => 'Lantai 1',
        ]);

        // Kunjungan (hanya field yang ada di migrasi kunjungans)
        $kunjungan = Kunjungan::create([
            'user_id' => $user->id,
            'nomorRekamMedis' => 'RM0001',
            'pasien_id' => $pasien->id,
            'operator_id' => $operator->id,
            'dokter_id' => $dokter->id,
            'keluhan' => 'Demam tinggi',
            'jenis_perawatan' => 'Rawat Inap',
            'tanggal_request' => now(),
            'tanggal_kunjungan' => now(),
            'status' => 'selesai',
        ]);

        // Riwayat (field sesuai migrasi riwayats)
        Riwayat::create([
            'kunjungan_id' => $kunjungan->id,
            'ruangan_id' => $ruangan1->id,
            'penyakitPasien' => 'Demam tinggi',
            'diagnosa_dokter' => 'Infeksi virus',
            'perawatan' => 'Istirahat dan minum obat',
            'obat' => 'Paracetamol',
            'dosis' => '3x sehari',
            'tanggalMasuk' => now()->toDateString(),
            'tanggalKeluar' => null,
            'status' => 'sakit',
        ]);
    }
}
