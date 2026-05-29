<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Profile; // model database profile

class ProfileController extends Controller
{
    public function uploadPhoto(Request $request)
    {
        // Validasi file
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Ambil data profile (sesuaikan jika pakai auth)
        $profile = Profile::first();

        if ($request->hasFile('profile_photo')) {

            // Hapus foto lama jika ada
            if ($profile->photo && file_exists(public_path('images/' . $profile->photo))) {
                unlink(public_path('images/' . $profile->photo));
            }

            $file = $request->file('profile_photo');

            // Nama file unik
            $fileName = 'foto_irsyad_' . time() . '.' . $file->getClientOriginalExtension();

            // Upload file ke public/images
            $file->move(public_path('images'), $fileName);

            // SIMPAN KE DATABASE
            $profile->photo = $fileName;
            $profile->save();

            return back()->with('success', 'Foto profil berhasil diperbarui!');
        }

        return back()->with('error', 'Gagal mengunggah foto.');
    }
}