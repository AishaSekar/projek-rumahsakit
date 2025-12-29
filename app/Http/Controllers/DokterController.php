<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\User;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    /**
     * Generate ID Dokter otomatis
     */
    private function generateIdDokter()
    {
        $lastDokter = Dokter::orderBy('id', 'desc')->first();
        
        if (!$lastDokter) {
            return 'D0001';
        }
        
        $lastId = $lastDokter->idDokter;
        $lastNumber = (int) substr($lastId, 1);
        $newNumber = $lastNumber + 1;
        
        return 'D' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dktr = Dokter::with('user')->latest()->paginate(5);
        return view('dktr.index', compact('dktr'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ruangans = Ruangan::all();
        
        $availableUsers = User::where('role', 'dokter')
                             ->whereDoesntHave('dokter')
                             ->get();
        
        $nextIdDokter = $this->generateIdDokter();
        
        return view('dktr.create', compact('ruangans', 'availableUsers', 'nextIdDokter'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi dinamis berdasarkan user_option
        $rules = [
            'user_option' => 'required|in:existing,new',
            'namaDokter' => 'required|string|max:255', // Hanya 1 field nama untuk kedua tabel
            'tanggalLahir' => 'required|date',
            'spesialisasi' => 'required|string|max:255',
            'lokasiPraktik' => 'required|string|max:255',
            'jamPraktik' => 'required|string|max:255',
        ];

        $messages = [
            'user_option.required' => 'Pilihan user wajib dipilih.',
            'namaDokter.required' => 'Nama Dokter wajib diisi.',
            'tanggalLahir.required' => 'Tanggal Lahir wajib diisi.',
            'tanggalLahir.date' => 'Format tanggal lahir tidak valid.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'lokasiPraktik.required' => 'Lokasi Praktik wajib diisi.',
            'jamPraktik.required' => 'Jam Praktik wajib diisi.',
        ];

        if ($request->user_option === 'existing') {
            $rules['user_id'] = 'required|exists:users,id';
            $messages['user_id.required'] = 'User wajib dipilih jika menggunakan user yang sudah ada.';
            $messages['user_id.exists'] = 'User yang dipilih tidak valid.';
        } else {
            // Untuk user baru, username dan email tetap diperlukan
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
                // Buat user baru dengan nama yang sama dengan nama dokter
                $user = User::create([
                    'name' => $request->namaDokter, // Gunakan namaDokter untuk field name di users
                    'username' => $request->username,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'dokter',
                ]);
                $userId = $user->id;
            } else {
                // Gunakan user yang sudah ada
                $userId = $request->user_id;
                
                // Update nama user agar sama dengan nama dokter
                $user = User::findOrFail($userId);
                $user->update([
                    'name' => $request->namaDokter, // Sinkronkan nama
                    'role' => 'dokter'
                ]);
            }

            // Generate ID Dokter otomatis
            $idDokter = $this->generateIdDokter();

            // Buat data dokter dengan nama yang sama
            Dokter::create([
                'user_id' => $userId,
                'idDokter' => $idDokter,
                'namaDokter' => $request->namaDokter, // Nama yang sama
                'tanggalLahir' => $request->tanggalLahir,
                'spesialisasi' => $request->spesialisasi,
                'lokasiPraktik' => $request->lokasiPraktik,
                'jamPraktik' => $request->jamPraktik,
            ]);

            DB::commit();
            return redirect()->route('dktr.index')->with('success', 'Data Dokter Berhasil di Input');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokter $dktr)
    {
        $dktr->load('user');
        return view('dktr.show', compact('dktr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dktr)
    {
        $dktr->load('user');
        
        $ruangans = Ruangan::all();
        
        $availableUsers = User::where('role', 'dokter')
                             ->where(function($query) use ($dktr) {
                                 $query->whereDoesntHave('dokter')
                                       ->orWhere('id', $dktr->user_id);
                             })
                             ->get();
        
        return view('dktr.edit', compact('dktr', 'ruangans', 'availableUsers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dktr)
    {
        // Validasi dinamis berdasarkan user_option
        $rules = [
            'user_option' => 'required|in:existing,new',
            'namaDokter' => 'required|string|max:255', // Hanya 1 field nama
            'tanggalLahir' => 'required|date',
            'spesialisasi' => 'required|string|max:255',
            'lokasiPraktik' => 'required|string|max:255',
            'jamPraktik' => 'required|string|max:255',
            'idDokter' => 'required|unique:dokters,idDokter,' . $dktr->id,
        ];

        $messages = [
            'user_option.required' => 'Pilihan user wajib dipilih.',
            'namaDokter.required' => 'Nama Dokter wajib diisi.',
            'tanggalLahir.required' => 'Tanggal Lahir wajib diisi.',
            'tanggalLahir.date' => 'Format tanggal lahir tidak valid.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'lokasiPraktik.required' => 'Lokasi Praktik wajib diisi.',
            'jamPraktik.required' => 'Jam Praktik wajib diisi.',
            'idDokter.required' => 'ID Dokter wajib diisi.',
            'idDokter.unique' => 'ID Dokter sudah digunakan.',
        ];

        if ($request->user_option === 'existing') {
            $rules['user_id'] = 'required|exists:users,id';
            $messages['user_id.required'] = 'User wajib dipilih jika menggunakan user yang sudah ada.';
            $messages['user_id.exists'] = 'User yang dipilih tidak valid.';
        } else {
            // Untuk user baru, username dan email tetap diperlukan
            $rules['username'] = 'required|string|max:255|unique:users,username,' . ($dktr->user ? $dktr->user->id : '');
            $rules['email'] = 'required|email|unique:users,email,' . ($dktr->user ? $dktr->user->id : '');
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
            $oldUserId = $dktr->user_id;
            
            if ($request->user_option === 'new') {
                // Buat user baru dengan nama dokter
                $userData = [
                    'name' => $request->namaDokter, // Gunakan namaDokter
                    'username' => $request->username,
                    'email' => $request->email,
                    'role' => 'dokter',
                ];
                
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                
                $user = User::create($userData);
                $userId = $user->id;
            } else {
                // Gunakan user yang sudah ada
                $userId = $request->user_id;
                
                // Update user dengan nama dokter
                $user = User::findOrFail($userId);
                $user->update([
                    'name' => $request->namaDokter, // Sinkronkan nama
                    'role' => 'dokter'
                ]);
            }

            // Update data dokter
            $dktr->update([
                'user_id' => $userId,
                'idDokter' => $request->idDokter,
                'namaDokter' => $request->namaDokter, // Nama yang sama
                'tanggalLahir' => $request->tanggalLahir,
                'spesialisasi' => $request->spesialisasi,
                'lokasiPraktik' => $request->lokasiPraktik,
                'jamPraktik' => $request->jamPraktik,
            ]);

            // Jika user_id berubah dan user lama tidak digunakan oleh dokter lain
            if ($oldUserId !== $userId) {
                $oldUser = User::find($oldUserId);
                if ($oldUser && !$oldUser->dokter()->exists()) {
                    $oldUser->update(['role' => 'user']);
                }
            }

            DB::commit();
            return redirect()->route('dktr.index')->with('success', 'Dokter Berhasil di Update');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dktr)
    {
        DB::beginTransaction();
        
        try {
            $user = $dktr->user;
            
            $dktr->delete();
            
            $hasOtherRelations = $user && $user->dokter()->exists();
            
            if ($user && !$hasOtherRelations) {
                $user->delete();
                $message = 'Dokter dan User Berhasil di Hapus';
            } else {
                $message = 'Dokter Berhasil di Hapus';
            }
            
            DB::commit();
            return redirect()->route('dktr.index')->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove only doctor data, keep the user account
     */
    public function destroyDoctorOnly(Dokter $dktr)
    {
        DB::beginTransaction();
        
        try {
            $user = $dktr->user;
            
            $dktr->delete();
            
            if ($user) {
                $user->update(['role' => 'user']);
            }
            
            DB::commit();
            return redirect()->route('dktr.index')->with('success', 'Data dokter berhasil dihapus, user account dipertahankan.');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function softDestroy(Dokter $dktr)
    {
        return $this->destroyDoctorOnly($dktr);
    }

    public function getAvailableUsers()
    {
        $users = User::where('role', 'dokter')
                    ->whereDoesntHave('dokter')
                    ->select('id', 'name', 'email', 'username')
                    ->get();
        
        return response()->json($users);
    }
}