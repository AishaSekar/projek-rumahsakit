<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Ruangan;
use App\Models\Riwayat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KunjunganController extends Controller
{

    public function dokterStore(Request $request, Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter() || $kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'diterima' && $kunjungan->status !== 'diproses') {
            return redirect()->back()->with('error', 'Kunjungan tidak dapat diproses');
        }

        // Check if current date is before visit date - prevent early examination
        $tanggalKunjungan = Carbon::parse($kunjungan->tanggal_kunjungan);
        if (now()->toDateString() < $tanggalKunjungan->toDateString()) {
            return redirect()->back()->with('error', 'Pemeriksaan belum dapat dilakukan. Tanggal kunjungan adalah ' . $tanggalKunjungan->format('d/m/Y'));
        }

        $request->validate([
            'penyakitPasien' => 'required|string|max:1000',
            'diagnosa_dokter' => 'nullable|string|max:1000', 
            'perawatan' => 'nullable|string|max:1000',
            'obat' => 'required|string|max:500',
            'dosis' => 'required|string|max:255',
            'status' => 'required|in:sakit,sembuh',
            'needHospitalization' => 'nullable|in:1',
            'ruangan_id' => 'nullable|exists:ruangan,id',
            'tanggalMasuk' => 'nullable|date',
            'tanggalKeluar' => 'nullable|date|after_or_equal:tanggalMasuk'
        ]);

        // Validasi kondisional untuk rawat inap
        if ($request->input('needHospitalization') == '1') {
            $request->validate([
                'ruangan_id' => 'required|exists:ruangan,id',
                'tanggalMasuk' => 'required|date'
            ]);
        }

        // Check if room is available if hospitalization needed
        if ($request->has('needHospitalization') && $request->ruangan_id) {
            $ruangan = Ruangan::find($request->ruangan_id);
            if (!$ruangan || !$ruangan->isAvailable()) {
                return redirect()->back()
                    ->with('error', 'Ruangan tidak tersedia')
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
                'ruangan_id' => $request->input('needHospitalization') == '1' && $request->ruangan_id ? $request->ruangan_id : null,
                'tanggalMasuk' => $request->input('needHospitalization') == '1' && $request->tanggalMasuk ? $request->tanggalMasuk : null,
                'tanggalKeluar' => $request->tanggalKeluar
            ];

            if ($riwayat) {
                // Update existing record
                $riwayat->update($riwayatData);
            } else {
                // Create new record
                Riwayat::create($riwayatData);
            }

            // Update jenis_perawatan berdasarkan needHospitalization
            $jenisPerawatan = ($request->input('needHospitalization') == '1') ? 'rawat_inap' : 'rawat_jalan';
            
            // Update kunjungan status and jenis_perawatan
            $kunjungan->update([
                'status' => $request->has('save_as_draft') ? 'diproses' : 'selesai',
                'jenis_perawatan' => $jenisPerawatan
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

    public function dokterEdit(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter() || $kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if (!in_array($kunjungan->status, ['diterima', 'diproses'])) {
            return redirect()->back()
                ->with('error', 'Kunjungan tidak dapat diperiksa pada status ini');
        }

        // Check if current date is before visit date - prevent early examination
        $tanggalKunjungan = Carbon::parse($kunjungan->tanggal_kunjungan);
        if (now()->toDateString() < $tanggalKunjungan->toDateString()) {
            return redirect()->back()->with('error', 'Pemeriksaan belum dapat dilakukan. Tanggal kunjungan adalah ' . $tanggalKunjungan->format('d/m/Y'));
        }

        // Get existing riwayat if exists
        $riwayat = $kunjungan->riwayats()->first();
        
        // Get available rooms for inpatient care
        $ruangans = Ruangan::all();

        $kunjungan->load(['pasien', 'user']);

        return view('kunjungan.dokter.edit', compact('kunjungan', 'riwayat', 'ruangans'));
    }

    /**
     * Update examination results for doctor
     */
    public function dokterUpdate(Request $request, Kunjungan $kunjungan)
    {
        return $this->dokterStore($request, $kunjungan);
    }

    /**
     * Complete examination by doctor
     */
    public function dokterComplete(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter() || $kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'diproses') {
            return redirect()->back()
                ->with('error', 'Kunjungan belum dalam status pemeriksaan');
        }

        // Check if riwayat exists
        if (!$kunjungan->riwayats()->exists()) {
            return redirect()->back()
                ->with('error', 'Hasil pemeriksaan belum diisi. Silakan isi terlebih dahulu.');
        }

        try {
            $kunjungan->update([
                'status' => 'selesai'
            ]);

            return redirect()->route('kunjungan.dokter.index')
                ->with('success', 'Pemeriksaan berhasil diselesaikan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyelesaikan pemeriksaan: ' . $e->getMessage());
        }
    }

    // Add these additional methods to RiwayatController as well:

    /**
     * Get available rooms for AJAX
     */
    public function getAvailableRooms()
    {
        $ruangans = Ruangan::where('dayaTampung', '>', function($query) {
                $query->selectRaw('COUNT(DISTINCT kunjungan_id)')
                    ->from('riwayats')
                    ->whereColumn('riwayats.ruangan_id', 'ruangan.id')
                    ->where('riwayats.status', 'sakit')
                    ->whereNull('riwayats.tanggalKeluar');
            })
            ->orWhereDoesntHave('riwayats')
            ->get()
            ->map(function($ruangan) {
                return [
                    'id' => $ruangan->id,
                    'kodeRuangan' => $ruangan->kodeRuangan,
                    'namaRuangan' => $ruangan->namaRuangan,
                    'lokasi' => $ruangan->lokasi,
                    'dayaTampung' => $ruangan->dayaTampung,
                    'currentOccupancy' => $ruangan->pasiens()->where('status', 'sakit')->count(),
                    'available' => $ruangan->isAvailable()
                ];
            });

        return response()->json($ruangans);
    }
    
    // =================================
    // AJAX HELPER METHODS
    // =================================

    /**
     * Get doctors by specialization
     */
    public function getDokterBySpesialisasi($spesialisasi)
    {
        $dokters = Dokter::with('user')
            ->where('spesialisasi', 'LIKE', '%' . $spesialisasi . '%')
            ->orWhere('spesialisasi', 'umum')
            ->get()
            ->map(function ($dokter) {
                return [
                    'id' => $dokter->id,
                    'nama' => $dokter->user->name,
                    'spesialisasi' => $dokter->spesialisasi,
                    'jadwal' => $dokter->jadwal_praktek
                ];
            });

        return response()->json($dokters);
    }

    /**
     * Get available rooms
     */
    public function getRuanganTersedia()
    {
        $ruangans = Ruangan::where('status', 'tersedia')
            ->get()
            ->map(function ($ruangan) {
                return [
                    'id' => $ruangan->id,
                    'nama_ruangan' => $ruangan->nama_ruangan,
                    'jenis_ruangan' => $ruangan->jenis_ruangan,
                    'kapasitas' => $ruangan->kapasitas
                ];
            });

        return response()->json($ruangans);
    }

    /**
     * Get doctor's schedule
     */
    public function getJadwalDokter($dokter_id)
    {
        $dokter = Dokter::find($dokter_id);
        
        if (!$dokter) {
            return response()->json(['error' => 'Dokter tidak ditemukan'], 404);
        }

        // Get busy dates (existing appointments)
        $busyDates = Kunjungan::where('dokter_id', $dokter_id)
            ->whereIn('status', ['diterima', 'diproses'])
            ->pluck('tanggal_kunjungan')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();

        return response()->json([
            'jadwal_praktek' => $dokter->jadwal_praktek,
            'busy_dates' => $busyDates
        ]);
    }

    // =================================
    // LEGACY METHODS (for backward compatibility)
    // =================================

    /**
     * Legacy index method - redirects based on role
     * @deprecated Use role-specific methods instead
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->role === 'operator') {
            return redirect()->route('kunjungan.operator.index');
        } elseif ($user->isDokter()) {
            return redirect()->route('kunjungan.dokter.index');
        } else {
            return redirect()->route('kunjungan.user.index');
        }
    }

    /**
     * Legacy create method
     * @deprecated Use userCreate instead
     */
    public function create()
    {
        return $this->userCreate();
    }

    /**
     * Legacy store method
     * @deprecated Use userStore instead
     */
    public function store(Request $request)
    {
        return $this->userStore($request);
    }

    /**
     * Legacy show method - redirects based on role
     * @deprecated Use role-specific methods instead
     */
    public function show(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->role === 'operator') {
            return $this->operatorShow($kunjungan);
        } elseif ($user->isDokter()) {
            return $this->dokterShow($kunjungan);
        } else {
            return $this->userShow($kunjungan);
        }
    }

    /**
     * Legacy edit method - redirects based on role
     * @deprecated Use role-specific methods instead
     */
    public function edit(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->role === 'operator') {
            return $this->operatorEdit($kunjungan);
        } else {
            return $this->userEdit($kunjungan);
        }
    }

    /**
     * Legacy update method - redirects based on role
     * @deprecated Use role-specific methods instead
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->role === 'operator') {
            return $this->operatorUpdate($request, $kunjungan);
        } else {
            return $this->userUpdate($request, $kunjungan);
        }
    }

    /**
     * Delete visit - only for admin
     */
    public function destroy(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya admin yang dapat menghapus data.');
        }

        try {
            DB::beginTransaction();
            
            // Delete related riwayats first
            $kunjungan->riwayats()->delete();
            
            // Then delete the visit
            $kunjungan->delete();
            
            DB::commit();

            return redirect()->back()
                ->with('success', 'Kunjungan berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal menghapus kunjungan: ' . $e->getMessage());
        }
    }

    // USER/PATIENT METHODS
    // =================================
    
    /**
     * Display user's own visits
     */
    public function userIndex(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        // Query dasar dengan eager loading
        $query = Kunjungan::with(['pasien', 'dokter', 'operator'])
            ->whereHas('pasien', function($query) use($user) {
                $query->where('user_id', $user->id);
            });

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal jika ada
        if ($request->has('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month);
                    break;
            }
        }

        // Order by dan pagination
        $kunjungans = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->query());

        return view('kunjungan.user.index', compact('kunjungans'));
    }

    /**
     * Show form for creating new visit
     */
    public function userCreate()
    {
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        // Get user's patient data
        $pasien = Pasien::where('user_id', $user->id)->first();

        if (!$pasien) {
            return redirect()->route('profile.show')
                ->with('warning', 'Silakan lengkapi Data Pasien di profile Anda terlebih dahulu sebelum membuat kunjungan.');
        }

        // Check if user has active visits that prevent creating new ones
        $activeVisit = Kunjungan::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'diproses', 'diterima'])
            ->first();

        if ($activeVisit) {
            $statusMessage = [
                'pending' => 'Anda masih memiliki kunjungan dengan status <strong>pending</strong> yang menunggu konfirmasi operator.',
                'diproses' => 'Anda masih memiliki kunjungan dengan status <strong>diproses</strong> yang sedang ditangani.',
                'diterima' => 'Anda masih memiliki kunjungan dengan status <strong>diterima</strong> yang siap untuk pemeriksaan.'
            ];

            return redirect()->route('kunjungan.user.index')
                ->with('warning', $statusMessage[$activeVisit->status] . ' Silakan selesaikan kunjungan tersebut terlebih dahulu sebelum membuat kunjungan baru.');
        }

        return view('kunjungan.user.create', compact('pasien'));
    }

    /**
     * Store new visit by user
     */
    /**
     * Store new visit by user
     */
    public function userStore(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        // Get user's patient data
        $pasien = Pasien::where('user_id', $user->id)->first();

        if (!$pasien) {
            return redirect()->route('profile.show')
                ->with('error', 'Data pasien tidak ditemukan');
        }

        // Double check for active visits before processing
        $activeVisit = Kunjungan::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'diproses', 'diterima'])
            ->first();

        if ($activeVisit) {
            $statusMessage = [
                'pending' => 'pending yang menunggu konfirmasi',
                'diproses' => 'diproses yang sedang ditangani', 
                'diterima' => 'diterima yang siap untuk pemeriksaan'
            ];

            return redirect()->route('kunjungan.user.index')
                ->with('error', 'Tidak dapat membuat kunjungan baru. Anda masih memiliki kunjungan dengan status ' . $statusMessage[$activeVisit->status] . '.');
        }

        // Debug: Tampilkan data request
        \Log::info('Store Request Data:', $request->all());

        $request->validate([
            'keluhan' => 'required|string|min:10|max:1000',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'jenis_perawatan' => 'required|in:rawat_jalan,rawat_inap'
        ]);

        try {
            DB::beginTransaction();

            // Generate nomor rekam medis otomatis
            $nomorRekamMedis = $this->generateNomorRekamMedis();

            $kunjungan = Kunjungan::create([
                'nomorRekamMedis' => $nomorRekamMedis,
                'user_id' => $user->id,
                'pasien_id' => $pasien->id,
                'keluhan' => $request->keluhan,
                'tanggal_request' => now(),
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'jenis_perawatan' => $request->jenis_perawatan,
                'status' => 'pending'
            ]);

            DB::commit();

            return redirect()->route('kunjungan.user.index')
                ->with('success', 'Kunjungan berhasil diajukan dengan nomor rekam medis: ' . $nomorRekamMedis . '. Menunggu konfirmasi operator.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal mengajukan kunjungan: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function canUserCreateNewVisit($userId)
    {
        $activeVisit = Kunjungan::where('user_id', $userId)
            ->whereIn('status', ['pending', 'diproses', 'diterima'])
            ->exists();
        
        return !$activeVisit;
    }

    /**
     * Get user's active visit information
     */
    private function getUserActiveVisit($userId)
    {
        return Kunjungan::where('user_id', $userId)
            ->whereIn('status', ['pending', 'diproses', 'diterima'])
            ->first();
    }

    /**
     * Generate nomor rekam medis otomatis
     */
    private function generateNomorRekamMedis()
    {
        // Cari nomor rekam medis terakhir
        $lastKunjungan = Kunjungan::whereNotNull('nomorRekamMedis')
            ->orderByRaw('CAST(SUBSTRING(nomorRekamMedis, 3) AS UNSIGNED) DESC')
            ->first();

        if ($lastKunjungan) {
            // Ambil angka dari nomor terakhir (misal: RM0001 -> 0001)
            $lastNumber = (int) substr($lastKunjungan->nomorRekamMedis, 2);
            $newNumber = $lastNumber + 1;
        } else {
            // Jika belum ada data, mulai dari 1
            $newNumber = 1;
        }

        // Format dengan padding 4 digit (RM0001, RM0002, dst)
        return 'RM' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Show specific visit for user
     */
    public function userShow(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isPatient() || $kunjungan->user_id !== $user->id) {
            return redirect()->route('kunjungan.user.index')->with('error', 'Akses ditolak');
        }

        // Load semua relasi yang diperlukan dengan benar
        $kunjungan->load(['pasien', 'dokter', 'operator', 'riwayats.ruangan']);
        
        return view('kunjungan.user.show', compact('kunjungan'));
    }

    /**
     * Edit visit by user (only pending visits)
     */
    public function userEdit(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isPatient() || $kunjungan->user_id !== $user->id) {
            return redirect()->route('kunjungan.user.index')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya kunjungan dengan status pending yang dapat diedit');
        }

        $pasiens = Pasien::where('user_id', $user->id)->get();
        
        return view('kunjungan.user.edit', compact('kunjungan', 'pasiens'));
    }

    /**
     * Update visit by user
     */
    public function userUpdate(Request $request, Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isPatient() || $kunjungan->user_id !== $user->id) {
            return redirect()->route('kunjungan.user.index')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya kunjungan dengan status pending yang dapat diedit');
        }

        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'keluhan' => 'required|string|min:10|max:1000',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'spesialisasi' => 'required|string|max:100',
            'jenis_perawatan' => 'required|in:rawat_jalan,rawat_inap'
        ]);

        // Verify pasien belongs to user
        $pasien = Pasien::where('id', $request->pasien_id)
            ->where('user_id', $user->id)
            ->first();
            
        if (!$pasien) {
            return redirect()->back()->with('error', 'Data pasien tidak valid');
        }

        try {
            $kunjungan->update([
                'pasien_id' => $request->pasien_id,
                'keluhan' => $request->keluhan,
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'spesialisasi' => $request->spesialisasi,
                'jenis_perawatan' => $request->jenis_perawatan
            ]);

            return redirect()->route('kunjungan.user.index')
                ->with('success', 'Kunjungan berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui kunjungan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Cancel visit by user
     */
    public function userCancel(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isPatient() || $kunjungan->user_id !== $user->id) {
            return redirect()->route('kunjungan.user.index')->with('error', 'Akses ditolak');
        }

        if (!in_array($kunjungan->status, ['pending', 'diproses'])) {
            return redirect()->back()
                ->with('error', 'Kunjungan tidak dapat dibatalkan pada status ini');
        }

        try {
            $kunjungan->update([
                'status' => 'dibatalkan',
                'catatan_pembatalan' => 'Dibatalkan oleh pasien'
            ]);

            return redirect()->route('kunjungan.user.index')
                ->with('success', 'Kunjungan berhasil dibatalkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal membatalkan kunjungan: ' . $e->getMessage());
        }
    }

    // =================================
    // OPERATOR METHODS
    // =================================

    /**
     * Display all visits for operator
     */
    public function operatorIndex()
    {
        if (Auth::user()->role !== 'operator') {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $kunjungans = Kunjungan::with(['pasien', 'dokter', 'operator'])
            ->orderByRaw("CASE 
                WHEN status = 'pending' THEN 1
                WHEN status = 'diproses' THEN 2
                ELSE 3
            END")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('kunjungan.operator.index', compact('kunjungans'));
    }

    /**
     * Show specific visit for operator
     */
    public function operatorShow(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!($user->isAdmin() || $user->role === 'operator')) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $kunjungan->load(['user', 'pasien', 'dokter.user', 'operator', 'riwayats.ruangan']);
        
        return view('kunjungan.operator.show', compact('kunjungan'));
    }

    /**
     * Edit visit for operator (assign doctor)
     */
    public function operatorEdit(Kunjungan $kunjungan)
    {
        if (Auth::user()->role !== 'operator') {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $dokters = Dokter::with('user')->get();
        return view('kunjungan.operator.edit', compact('kunjungan', 'dokters'));
    }

    /**
     * Update visit by operator
     */
    public function operatorUpdate(Request $request, Kunjungan $kunjungan)
    {
        if (Auth::user()->role !== 'operator') {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'nullable|date|after_or_equal:today'
        ]);

        try {
            $updateData = [
                'dokter_id' => $request->dokter_id,
                'operator_id' => Auth::id(),
                'status' => 'diproses'
            ];
            
            if ($request->tanggal_kunjungan) {
                $updateData['tanggal_kunjungan'] = $request->tanggal_kunjungan;
            }

            $kunjungan->update($updateData);

            return redirect()->route('kunjungan.operator.index')
                ->with('success', 'Kunjungan berhasil diupdate dan sedang diproses');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate kunjungan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Approve visit by operator
     */
    public function operatorApprove(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!($user->isAdmin() || $user->role === 'operator')) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'diproses' || !$kunjungan->dokter_id) {
            return redirect()->back()
                ->with('error', 'Kunjungan belum dapat disetujui. Pastikan dokter sudah ditugaskan dan status diproses.');
        }

        try {
            $kunjungan->update([
                'status' => 'diterima',
                'operator_id' => $user->id
            ]);

            return redirect()->route('kunjungan.operator.index')
                ->with('success', 'Kunjungan berhasil disetujui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyetujui kunjungan: ' . $e->getMessage());
        }
    }

    /**
     * Reject visit by operator
     */
    public function operatorReject(Request $request, Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!($user->isAdmin() || $user->role === 'operator')) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|min:10|max:500'
        ]);

        try {
            $kunjungan->update([
                'status' => 'ditolak',
                'operator_id' => $user->id,
                'alasan_penolakan' => $request->alasan_penolakan
            ]);

            return redirect()->route('kunjungan.operator.index')
                ->with('success', 'Kunjungan berhasil ditolak');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menolak kunjungan: ' . $e->getMessage());
        }
    }

    // =================================
    // DOKTER METHODS
    // =================================

    /**
     * Display visits assigned to doctor
     */
    public function dokterIndex()
    {
        $user = Auth::user();
        
        if (!$user->isDokter()) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }

        $dokter = $user->dokter;
        
        // Show visits assigned to this doctor with status 'diterima', 'diproses', or 'selesai'
        // 'diterima' = ready to be examined
        // 'diproses' = currently being examined
        // 'selesai' = completed examination
        $kunjungans = Kunjungan::with(['user', 'pasien', 'operator', 'riwayats'])
            ->where('dokter_id', $dokter->id)
            ->whereIn('status', ['diterima', 'diproses', 'selesai'])
            ->orderByRaw("FIELD(status, 'diterima', 'diproses', 'selesai')") // Priority order
            ->orderBy('tanggal_kunjungan', 'asc')
            ->paginate(15);
        
        return view('kunjungan.dokter.index', compact('kunjungans'));
    }

    /**
     * Show specific visit for doctor
     */
    public function dokterShow(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter() || $kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        $kunjungan->load(['user', 'pasien', 'operator', 'riwayats.ruangan']);
        
        return view('kunjungan.dokter.show', compact('kunjungan'));
    }

    /**
     * Start examination by doctor
     */
    public function dokterStartExamination(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter() || $kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'diterima') {
            return redirect()->back()
                ->with('error', 'Kunjungan belum dapat dimulai pemeriksaan');
        }

        try {
            $kunjungan->update([
                'status' => 'diproses',
                'waktu_mulai_pemeriksaan' => now()
            ]);

            return redirect()->route('riwayat.dokter.create', $kunjungan->id)
                ->with('success', 'Pemeriksaan dimulai. Silakan isi hasil pemeriksaan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memulai pemeriksaan: ' . $e->getMessage());
        }
    }

    /**
     * Complete visit by doctor
     */
    public function dokterCompleteVisit(Kunjungan $kunjungan)
    {
        $user = Auth::user();
        
        if (!$user->isDokter() || $kunjungan->dokter_id !== $user->dokter->id) {
            return redirect()->route('kunjungan.dokter.index')->with('error', 'Akses ditolak');
        }

        if ($kunjungan->status !== 'diproses') {
            return redirect()->back()
                ->with('error', 'Kunjungan belum dalam status pemeriksaan');
        }

        // Check if riwayat exists
        if (!$kunjungan->riwayats()->exists()) {
            return redirect()->back()
                ->with('error', 'Hasil pemeriksaan belum diisi. Silakan isi terlebih dahulu.');
        }

        try {
            $kunjungan->update([
                'status' => 'selesai'
            ]);

            return redirect()->route('kunjungan.dokter.index')
                ->with('success', 'Pemeriksaan berhasil diselesaikan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyelesaikan pemeriksaan: ' . $e->getMessage());
        }
    }
}