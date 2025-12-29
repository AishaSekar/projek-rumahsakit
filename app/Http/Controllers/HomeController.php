<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Ruangan;
use App\Models\Kunjungan;
use App\Models\Riwayat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // Landing page publik (sebelum login)
    public function landing()
    {
        if (auth()->check()) {
            return redirect()->route('home');
        }
        return view('landing');
    }

    // Halaman utama setelah login
    public function home()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Statistik dasar (untuk operator dan dokter)
        if ($user->role === 'operator' || $user->role === 'dokter') {
            $totalDokter = Dokter::count();
            $totalPasien = Pasien::count();
            $totalRuangan = Ruangan::count();
            
            // Status pasien dari tabel riwayats
            $pasienSembuh = Riwayat::where('status', 'sembuh')->count();
            $pasienSakit = Riwayat::where('status', 'sakit')->count();

            // Data untuk charts (hanya untuk operator)
            if ($user->role === 'operator') {
                // Data untuk pie chart - Pasien berdasarkan ruangan dari riwayats
                $pasienPerRuangan = DB::table('riwayats')
                    ->join('ruangan', 'riwayats.ruangan_id', '=', 'ruangan.id')
                    ->select('ruangan.namaRuangan', DB::raw('count(*) as jumlah'))
                    ->whereNotNull('riwayats.ruangan_id')
                    ->groupBy('ruangan.namaRuangan')
                    ->get();

                // Data untuk bar chart - Penyakit pasien dari riwayats
                $pasienPerPenyakit = Riwayat::select('penyakitPasien', DB::raw('count(*) as jumlah'))
                    ->groupBy('penyakitPasien')
                    ->orderBy('jumlah', 'desc')
                    ->limit(10) // Batasi 10 penyakit teratas
                    ->get();

                // Data untuk line chart - Jenis kelamin dari pasiens melalui kunjungans
                $pasienPerJenisKelamin = DB::table('pasiens')
                    ->join('kunjungans', 'pasiens.id', '=', 'kunjungans.pasien_id')
                    ->select('pasiens.jenisKelamin', DB::raw('count(distinct pasiens.id) as jumlah'))
                    ->groupBy('pasiens.jenisKelamin')
                    ->get();

                // Data untuk line chart berdasarkan bulan dan jenis kelamin (tahun ini)
                $currentYear = date('Y');
                $pasienPerBulanJenisKelamin = DB::table('kunjungans')
                    ->join('pasiens', 'kunjungans.pasien_id', '=', 'pasiens.id')
                    ->select(
                        DB::raw('MONTH(STR_TO_DATE(kunjungans.tanggal_kunjungan, "%Y-%m-%d")) as bulan'),
                        DB::raw('YEAR(STR_TO_DATE(kunjungans.tanggal_kunjungan, "%Y-%m-%d")) as tahun'),
                        'pasiens.jenisKelamin',
                        DB::raw('count(distinct pasiens.id) as jumlah')
                    )
                    ->whereNotNull('kunjungans.tanggal_kunjungan')
                    ->whereRaw('YEAR(STR_TO_DATE(kunjungans.tanggal_kunjungan, "%Y-%m-%d")) = ?', [$currentYear])
                    ->groupBy(DB::raw('YEAR(STR_TO_DATE(kunjungans.tanggal_kunjungan, "%Y-%m-%d"))'), 
                             DB::raw('MONTH(STR_TO_DATE(kunjungans.tanggal_kunjungan, "%Y-%m-%d"))'), 
                             'pasiens.jenisKelamin')
                    ->orderBy('tahun')
                    ->orderBy('bulan')
                    ->get();

                return view('home', compact(
                    'totalDokter',
                    'totalPasien', 
                    'totalRuangan',
                    'pasienSembuh',
                    'pasienSakit',
                    'pasienPerRuangan',
                    'pasienPerPenyakit',
                    'pasienPerJenisKelamin',
                    'pasienPerBulanJenisKelamin'
                ));
            }

            // Untuk dokter, tambahkan statistik spesifik dokter
            if ($user->role === 'dokter') {
                $dokterData = Dokter::where('user_id', $user->id)->first();
                
                $kunjunganHariIni = 0;
                $totalPasienDitangani = 0;
                
                if ($dokterData) {
                    // Kunjungan hari ini untuk dokter ini
                    $kunjunganHariIni = Kunjungan::where('dokter_id', $dokterData->id)
                        ->whereDate('created_at', today())
                        ->count();
                    
                    // Total pasien yang pernah ditangani dokter ini
                    $totalPasienDitangani = Kunjungan::where('dokter_id', $dokterData->id)
                        ->distinct('pasien_id')
                        ->count();
                }

                return view('home', compact(
                    'totalDokter',
                    'totalPasien', 
                    'totalRuangan',
                    'pasienSembuh',
                    'pasienSakit',
                    'kunjunganHariIni',
                    'totalPasienDitangani'
                ));
            }

            // Untuk user biasa, return dengan data minimal
            return view('home', compact(
                'totalDokter',
                'totalPasien', 
                'totalRuangan',
                'pasienSembuh',
                'pasienSakit'
            ));
        }

        // Untuk user, return dengan data kosong atau minimal
        return view('home', [
            'totalDokter' => 0,
            'totalPasien' => 0,
            'totalRuangan' => 0,
            'pasienSembuh' => 0,
            'pasienSakit' => 0,
            'pasienPerRuangan' => collect(),
            'pasienPerPenyakit' => collect(),
            'pasienPerJenisKelamin' => collect(),
            'pasienPerBulanJenisKelamin' => collect(),
        ]);
    }
}