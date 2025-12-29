<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use App\Models\Kunjungan;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    // =================================
    // DOKTER METHODS - Create and manage medical records
    // =================================

    /**
     * Store/Update medical record by doctor
     */
    public function dokterStore(Request $request, Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        // Check if doctor owns this visit
        if ($kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if (!in_array($kunjungan->status, ['diterima', 'diproses'])) {
            return redirect()->back()->with('error', 'Kunjungan tidak dapat diproses');
        }

        $request->validate([
            'penyakitPasien' => 'required|string|max:1000',
            'diagnosa_dokter' => 'nullable|string|max:1000', 
            'perawatan' => 'nullable|string|max:1000',
            'obat' => 'required|string|max:500',
            'dosis' => 'required|string|max:255',
            'status' => 'required|in:sakit,sembuh',
            'needHospitalization' => 'sometimes|boolean',
            'ruangan_id' => 'nullable|exists:ruangan,id',
            'tanggalMasuk' => 'nullable|date',
            'tanggalKeluar' => 'nullable|date|after_or_equal:tanggalMasuk',
            'save_as_draft' => 'sometimes|boolean'
        ]);

        // Check if room is available if hospitalization needed
        if ($request->has('needHospitalization') && $request->ruangan_id) {
            $ruangan = Ruangan::find($request->ruangan_id);
            if (!$ruangan) {
                return redirect()->back()
                    ->with('error', 'Ruangan tidak tersedia')
                    ->withInput();
            }
            
            // Check room capacity - menggunakan method isAvailable() dari model Ruangan
            if (!$ruangan->isAvailable()) {
                return redirect()->back()
                    ->with('error', 'Ruangan sudah penuh')
                    ->withInput();
            }
        }

        try {
            DB::beginTransaction();

            // Check if riwayat already exists (for edit)
            $riwayat = $kunjungan->riwayats()->first();
            
            $riwayatData = [
                'kunjungan_id' => $kunjungan->id,
                'penyakitPasien' => $request->penyakitPasien,
                'diagnosa_dokter' => $request->diagnosa_dokter,
                'perawatan' => $request->perawatan,
                'obat' => $request->obat,
                'dosis' => $request->dosis,
                'status' => $request->status,
                'ruangan_id' => $request->has('needHospitalization') && $request->ruangan_id ? $request->ruangan_id : null,
                'tanggalMasuk' => $request->has('needHospitalization') && $request->tanggalMasuk ? $request->tanggalMasuk : null,
                'tanggalKeluar' => $request->tanggalKeluar
            ];

            if ($riwayat) {
                // Update existing record
                $riwayat->update($riwayatData);
            } else {
                // Create new record
                Riwayat::create($riwayatData);
            }

            // Update kunjungan status
            $newStatus = $request->has('save_as_draft') ? 'diproses' : 'selesai';
            $kunjungan->update([
                'status' => $newStatus
            ]);

            DB::commit();

            $message = $request->has('save_as_draft') ? 'Draft hasil pemeriksaan berhasil disimpan' : 'Pemeriksaan berhasil diselesaikan';
            
            return redirect()->route('kunjungan.dokter.show', $kunjungan)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan hasil pemeriksaan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update medical record by doctor - same as store
     */
    public function dokterUpdate(Request $request, Kunjungan $kunjungan)
    {
        return $this->dokterStore($request, $kunjungan);
    }

    /**
     * Show medical record for doctor
     */
    public function dokterShow(Riwayat $riwayat)
    {
        $user = Auth::user();
        
        if (!$user->isDokter()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        // Check if doctor owns this record - using actual schema relationships
        if ($riwayat->kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        // Load relationships using actual schema column names
        $riwayat->load([
            'kunjungan.pasien', 
            'kunjungan.user', 
            'ruangan'
        ]);

        return view('riwayat.dokter.show', compact('riwayat'));
    }

    // =================================
    // USER METHODS - View own medical records
    // =================================

    /**
     * Display user's medical records
     */
    public function userIndex()
    {
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $riwayats = Riwayat::whereHas('kunjungan', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['kunjungan.pasien', 'ruangan'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('riwayat.user.index', compact('riwayats'));
    }

    /**
     * Show medical record for user
     */
    public function userShow(Riwayat $riwayat)
    {
        $user = Auth::user();
        
        if (!$user->isPatient() || $riwayat->kunjungan->user_id !== $user->id) {
            return redirect()->route('riwayat.user.index')->with('error', 'Akses ditolak');
        }

        $riwayat->load(['kunjungan.pasien', 'ruangan']);

        return view('riwayat.user.show', compact('riwayat'));
    }

    // =================================
    // OPERATOR METHODS - View all medical records
    // =================================

    /**
     * Display all medical records for operator
     */
    public function operatorIndex()
    {
        $user = Auth::user();
        
        if (!($user->isAdmin() || $user->role === 'operator')) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $riwayats = Riwayat::with(['kunjungan.user', 'kunjungan.pasien', 'ruangan'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('riwayat.operator.index', compact('riwayats'));
    }

    /**
     * Show medical record for operator
     */
    public function operatorShow(Riwayat $riwayat)
    {
        $user = Auth::user();
        
        if (!($user->isAdmin() || $user->role === 'operator')) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $riwayat->load(['kunjungan.user', 'kunjungan.pasien', 'ruangan']);

        return view('riwayat.operator.show', compact('riwayat'));
    }

    // =================================
    // UTILITY METHODS
    // =================================

    /**
     * Get current room occupancy - using actual schema
     */
    private function getCurrentRoomOccupancy($ruanganId)
    {
        return Riwayat::where('ruangan_id', $ruanganId)
            ->where('status', 'sakit')
            ->whereNull('tanggalKeluar')
            ->count();
    }

    /**
     * Get available rooms for AJAX - using actual schema column names
     */
    public function getAvailableRooms()
    {
        $ruangans = Ruangan::all()->map(function($ruangan) {
            $currentOccupancy = $ruangan->pasiens()->where('status', 'sakit')->count();
            $capacity = (int)$ruangan->dayaTampung;
            $available = $capacity - $currentOccupancy;
            
            return [
                'id' => $ruangan->id,
                'kodeRuangan' => $ruangan->kodeRuangan,
                'namaRuangan' => $ruangan->namaRuangan,
                'lokasi' => $ruangan->lokasi,
                'dayaTampung' => $capacity,
                'currentOccupancy' => $currentOccupancy,
                'available' => $available,
                'isAvailable' => $available > 0
            ];
        });

        return response()->json($ruangans);
    }

    /**
     * Get patient statistics for dashboard - using actual schema
     */
    public function getPatientStats($patientId)
    {
        $stats = [
            'total_kunjungan' => 0,
            'kunjungan_tahun_ini' => 0,
            'total_rawat_inap' => 0,
            'status_kesehatan_terakhir' => null
        ];

        $riwayats = Riwayat::whereHas('kunjungan', function ($query) use ($patientId) {
            $query->where('user_id', $patientId);
        })->get();

        $stats['total_kunjungan'] = $riwayats->count();
        $stats['kunjungan_tahun_ini'] = $riwayats->filter(function ($riwayat) {
            return $riwayat->created_at->year === now()->year;
        })->count();
        
        $stats['total_rawat_inap'] = $riwayats->whereNotNull('ruangan_id')->count();
        
        $latestRiwayat = $riwayats->sortByDesc('created_at')->first();
        if ($latestRiwayat) {
            $stats['status_kesehatan_terakhir'] = $latestRiwayat->status;
        }

        return response()->json($stats);
    }

    /**
     * Get room statistics - using actual schema
     */
    public function getRoomStats()
    {
        $ruangans = Ruangan::all();
        $stats = [];

        foreach ($ruangans as $ruangan) {
            $currentOccupancy = $ruangan->pasiens()->where('status', 'sakit')->count();
            $capacity = (int)$ruangan->dayaTampung;
            
            $stats[] = [
                'ruangan' => $ruangan->namaRuangan,
                'kode' => $ruangan->kodeRuangan,
                'kapasitas' => $capacity,
                'terisi' => $currentOccupancy,
                'tersedia' => $capacity - $currentOccupancy,
                'persentase_okupansi' => $capacity > 0 ? round(($currentOccupancy / $capacity) * 100, 1) : 0
            ];
        }

        return response()->json($stats);
    }

    /**
     * Discharge patient from room
     */
    public function dischargePatient(Request $request, Riwayat $riwayat)
    {
        $user = Auth::user();
        
        if (!$user->isDokter()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        // Check if doctor owns this record
        if ($riwayat->kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if (!$riwayat->ruangan_id || $riwayat->tanggalKeluar) {
            return redirect()->back()
                ->with('error', 'Pasien tidak dalam perawatan inap atau sudah keluar');
        }

        $request->validate([
            'tanggalKeluar' => 'required|date|after_or_equal:' . $riwayat->tanggalMasuk
        ]);

        try {
            $riwayat->update([
                'tanggalKeluar' => $request->tanggalKeluar,
                'status' => 'sembuh' // Assume patient is healed when discharged
            ]);

            return redirect()->back()
                ->with('success', 'Pasien berhasil keluar dari perawatan inap');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengeluarkan pasien: ' . $e->getMessage());
        }
    }
}