<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $pasien = Pasien::where('user_id', $user->id)->first();
        return view('profile.edit', compact('user', 'pasien'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;

        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama jika ada
            if ($user->profile_photo && file_exists(public_path('uploads/profile/' . $user->profile_photo))) {
                unlink(public_path('uploads/profile/' . $user->profile_photo));
            }

            // Upload foto baru
            $filename = time() . '.' . $request->profile_photo->extension();
            $request->profile_photo->move(public_path('uploads/profile'), $filename);
            $user->profile_photo = $filename;
        }

        $user->save();

        // Pasien logic
        if ($request->has('pasien_form')) {
            $data = $request->validate([
                // 'namaPasien' => 'required|string|max:255', // HAPUS validasi namaPasien
                'tanggalLahir' => 'required|date',
                'jenisKelamin' => 'required|string',
                'alamatPasien' => 'required|string',
                'kotaPasien' => 'required|string',
            ]);

            // Nama pasien selalu sama dengan nama user
            $data['namaPasien'] = $user->name;

            // Hitung usia otomatis dari tanggal lahir
            $usia = \Carbon\Carbon::parse($data['tanggalLahir'])->age;
            $data['usiaPasien'] = $usia;

            $pasien = Pasien::where('user_id', $user->id)->first();

            if ($pasien) {
                $pasien->update($data);
            } else {
                $last = \App\Models\Pasien::orderBy('id', 'desc')->first();
                $nextNumber = $last ? ((int)substr($last->nomorPasien, 1)) + 1 : 1;
                $nomorPasien = 'P' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                \App\Models\Pasien::create(array_merge($data, [
                    'nomorPasien' => $nomorPasien,
                    'user_id' => $user->id,
                ]));
            }
        }

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}