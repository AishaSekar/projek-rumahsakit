<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PasienController extends Controller
{
    /**
     * Generate Nomor Pasien otomatis
     */
    private function generateNomorPasien()
    {
        $lastPasien = Pasien::orderBy('id', 'desc')->first();
        
        if (!$lastPasien) {
            return 'P0001';
        }
        
        $lastId = $lastPasien->nomorPasien;
        $lastNumber = (int) substr($lastId, 1);
        $newNumber = $lastNumber + 1;
        
        return 'P' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasiens = Pasien::with('user')->latest()->paginate(5);
        return view('pasiens.index', compact('pasiens'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil users yang role-nya 'user' dan belum memiliki data pasien
        $availableUsers = User::where('role', 'user')
                             ->whereDoesntHave('pasien')
                             ->get();
        
        // Generate nomor pasien otomatis
        $nextNomorPasien = $this->generateNomorPasien();
        
        return view('pasiens.create', compact('availableUsers', 'nextNomorPasien'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi dinamis berdasarkan user_option
        $rules = [
            'user_option' => 'required|in:existing,new',
            'namaPasien' => 'required|string|max:255',
            'tanggalLahir' => 'required|date|before:today',
            'jenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'alamatPasien' => 'required|string',
            'kotaPasien' => 'required|string|max:255',
        ];

        $messages = [
            'user_option.required' => 'Pilihan user wajib dipilih.',
            'namaPasien.required' => 'Nama Pasien wajib diisi.',
            'namaPasien.max' => 'Nama Pasien maksimal 255 karakter.',
            'tanggalLahir.required' => 'Tanggal Lahir wajib diisi.',
            'tanggalLahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggalLahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'jenisKelamin.required' => 'Jenis Kelamin wajib dipilih.',
            'jenisKelamin.in' => 'Jenis Kelamin harus Laki-laki atau Perempuan.',
            'alamatPasien.required' => 'Alamat Pasien wajib diisi.',
            'kotaPasien.required' => 'Kota Pasien wajib diisi.',
            'kotaPasien.max' => 'Kota Pasien maksimal 255 karakter.',
        ];

        if ($request->user_option === 'existing') {
            $rules['user_id'] = 'required|exists:users,id';
            $messages['user_id.required'] = 'User wajib dipilih jika menggunakan user yang sudah ada.';
            $messages['user_id.exists'] = 'User yang dipilih tidak valid.';
        } else {
            // Untuk user baru
            $rules['username'] = 'required|string|max:255|unique:users,username';
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|string|min:8';
            $messages['username.required'] = 'Username wajib diisi untuk user baru.';
            $messages['username.unique'] = 'Username sudah digunakan.';
            $messages['email.required'] = 'Email wajib diisi untuk user baru.';
            $messages['email.unique'] = 'Email sudah digunakan.';
            $messages['password.required'] = 'Password wajib diisi untuk user baru.';
            $messages['password.min'] = 'Password minimal 8 karakter.';
        }

        $request->validate($rules, $messages);

        DB::beginTransaction();
        
        try {
            $userId = null;
            
            if ($request->user_option === 'new') {
                // Buat user baru dengan nama yang sama dengan nama pasien
                $user = User::create([
                    'name' => $request->namaPasien,
                    'username' => $request->username,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'user',
                ]);
                $userId = $user->id;
            } else {
                // Gunakan user yang sudah ada
                $userId = $request->user_id;
                
                // Update nama user agar sama dengan nama pasien
                $user = User::findOrFail($userId);
                $user->update([
                    'name' => $request->namaPasien,
                ]);
            }

            // Hitung usia dari tanggal lahir
            $tanggalLahir = Carbon::parse($request->tanggalLahir);
            $usia = $tanggalLahir->age;

            // Generate nomor pasien otomatis
            $nomorPasien = $this->generateNomorPasien();

            // Buat data pasien (sesuai dengan schema baru)
            Pasien::create([
                'user_id' => $userId,
                'nomorPasien' => $nomorPasien,
                'namaPasien' => $request->namaPasien,
                'tanggalLahir' => $request->tanggalLahir,
                'jenisKelamin' => $request->jenisKelamin,
                'alamatPasien' => $request->alamatPasien,
                'kotaPasien' => $request->kotaPasien,
                'usiaPasien' => $usia,
            ]);

            DB::commit();
            return redirect()->route('pasiens.index')->with('success', 'Data Pasien Berhasil di Input');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pasien = Pasien::with('user')->findOrFail($id);
        return view('pasiens.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pasien = Pasien::with('user')->findOrFail($id);
        
        // Ambil users yang tersedia (role 'user' dan belum punya data pasien, atau user yang sudah terkait dengan pasien ini)
        $availableUsers = User::where('role', 'user')
                             ->where(function($query) use ($pasien) {
                                 $query->whereDoesntHave('pasien')
                                       ->orWhere('id', $pasien->user_id);
                             })
                             ->get();
        
        return view('pasiens.edit', compact('pasien', 'availableUsers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        // Validasi dinamis berdasarkan user_option
        $rules = [
            'user_option' => 'required|in:existing,new',
            'namaPasien' => 'required|string|max:255',
            'tanggalLahir' => 'required|date|before:today',
            'jenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'alamatPasien' => 'required|string',
            'kotaPasien' => 'required|string|max:255',
            'nomorPasien' => 'required|unique:pasiens,nomorPasien,' . $pasien->id,
        ];

        $messages = [
            'user_option.required' => 'Pilihan user wajib dipilih.',
            'namaPasien.required' => 'Nama Pasien wajib diisi.',
            'namaPasien.max' => 'Nama Pasien maksimal 255 karakter.',
            'tanggalLahir.required' => 'Tanggal Lahir wajib diisi.',
            'tanggalLahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggalLahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'jenisKelamin.required' => 'Jenis Kelamin wajib dipilih.',
            'jenisKelamin.in' => 'Jenis Kelamin harus Laki-laki atau Perempuan.',
            'alamatPasien.required' => 'Alamat Pasien wajib diisi.',
            'kotaPasien.required' => 'Kota Pasien wajib diisi.',
            'kotaPasien.max' => 'Kota Pasien maksimal 255 karakter.',
            'nomorPasien.required' => 'Nomor Pasien wajib diisi.',
            'nomorPasien.unique' => 'Nomor Pasien sudah digunakan.',
        ];

        if ($request->user_option === 'existing') {
            $rules['user_id'] = 'required|exists:users,id';
            $messages['user_id.required'] = 'User wajib dipilih jika menggunakan user yang sudah ada.';
            $messages['user_id.exists'] = 'User yang dipilih tidak valid.';
        } else {
            // Untuk user baru
            $rules['username'] = 'required|string|max:255|unique:users,username,' . ($pasien->user ? $pasien->user->id : '');
            $rules['email'] = 'required|email|unique:users,email,' . ($pasien->user ? $pasien->user->id : '');
            $rules['password'] = 'nullable|string|min:8';
            $messages['username.required'] = 'Username wajib diisi untuk user baru.';
            $messages['username.unique'] = 'Username sudah digunakan.';
            $messages['email.required'] = 'Email wajib diisi untuk user baru.';
            $messages['email.unique'] = 'Email sudah digunakan.';
            $messages['password.min'] = 'Password minimal 8 karakter.';
        }

        $request->validate($rules, $messages);

        DB::beginTransaction();
        
        try {
            $userId = null;
            $oldUserId = $pasien->user_id;
            
            if ($request->user_option === 'new') {
                // Buat user baru dengan nama pasien
                $userData = [
                    'name' => $request->namaPasien,
                    'username' => $request->username,
                    'email' => $request->email,
                    'role' => 'user',
                ];
                
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                
                $user = User::create($userData);
                $userId = $user->id;
            } else {
                // Gunakan user yang sudah ada
                $userId = $request->user_id;
                
                // Update user dengan nama pasien
                $user = User::findOrFail($userId);
                $user->update([
                    'name' => $request->namaPasien,
                ]);
            }

            // Hitung usia dari tanggal lahir
            $usia = Carbon::parse($request->tanggalLahir)->age;

            // Update data pasien (sesuai dengan schema baru)
            $pasien->update([
                'user_id' => $userId,
                'nomorPasien' => $request->nomorPasien,
                'namaPasien' => $request->namaPasien,
                'tanggalLahir' => $request->tanggalLahir,
                'jenisKelamin' => $request->jenisKelamin,
                'alamatPasien' => $request->alamatPasien,
                'kotaPasien' => $request->kotaPasien,
                'usiaPasien' => $usia,
            ]);

            // Jika user_id berubah dan user lama tidak digunakan oleh pasien lain
            if ($oldUserId !== $userId) {
                $oldUser = User::find($oldUserId);
                if ($oldUser && !$oldUser->pasien()->exists()) {
                    // User lama tidak digunakan oleh pasien lain, bisa dihapus atau dibiarkan
                    // Sesuai kebutuhan bisnis, di sini kita biarkan saja
                }
            }

            DB::commit();
            return redirect()->route('pasiens.index')->with('success', 'Data pasien berhasil diperbarui.');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            $user = $pasien->user;
            
            $pasien->delete();
            
            // Cek apakah user masih memiliki relasi lain
            $hasOtherRelations = $user && ($user->pasien()->exists() || $user->dokter()->exists());
            
            if ($user && !$hasOtherRelations) {
                $user->delete();
                $message = 'Data pasien dan User berhasil dihapus';
            } else {
                $message = 'Data pasien berhasil dihapus';
            }
            
            DB::commit();
            return redirect()->route('pasiens.index')->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove only patient data, keep the user account
     */
    public function destroyPatientOnly(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            $pasien->delete();
            
            DB::commit();
            return redirect()->route('pasiens.index')->with('success', 'Data pasien berhasil dihapus, user account dipertahankan.');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Soft destroy - alias untuk destroyPatientOnly
     */
    public function softDestroy(string $id)
    {
        return $this->destroyPatientOnly($id);
    }

    /**
     * Get available users (AJAX)
     */
    public function getAvailableUsers()
    {
        $users = User::where('role', 'user')
                    ->whereDoesntHave('pasien')
                    ->select('id', 'name', 'email', 'username')
                    ->get();
        
        return response()->json($users);
    }

    /**
     * Check if Nomor Pasien already exists (AJAX)
     * Untuk real-time validation
     */
    public function checkNomorPasien(Request $request)
    {
        $nomorPasien = $request->input('nomor_pasien');
        $excludeId = $request->input('exclude_id'); // untuk edit form
        
        $query = Pasien::where('nomorPasien', $nomorPasien);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        $exists = $query->exists();
        
        return response()->json([
            'exists' => $exists,
            'message' => $exists ? 'Nomor Pasien sudah digunakan' : 'Nomor Pasien tersedia'
        ]);
    }
}