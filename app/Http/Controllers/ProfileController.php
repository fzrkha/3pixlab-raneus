<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile');
    }

    public function update(Request $request)
    {
        $pengguna = Auth::user();

        $validated = $request->validate([
            'nama' => 'required|string|max:100',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')
                    ->ignore($pengguna->username, 'username'),
            ],

            'no_telp' => [
                'required',
                'string',
                'max:16',
                Rule::unique('pengguna', 'no_telp')
                    ->ignore($pengguna->username, 'username'),
            ],

            'alamat' => 'required|string',

            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $pengguna->nama = $validated['nama'];
        $pengguna->email = $validated['email'];
        $pengguna->no_telp = $validated['no_telp'];
        $pengguna->alamat = $validated['alamat'];

        $oldProfile = $pengguna->profile;
        $newProfilePath = null;

        if ($request->hasFile('profile_image')) {
            $directory = public_path('img/profile/' . $pengguna->username);

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $filename = Str::uuid() . '.jpg';

            // Simpan foto baru
            $request->file('profile_image')->move($directory, $filename);

            $newProfilePath = 'profile/' . $pengguna->username . '/' . $filename;

            $pengguna->profile = $newProfilePath;
        }

        try {
            $pengguna->save();
        } catch (\Throwable $e) {
            // Hapus file baru jika penyimpanan database gagal
            if ($newProfilePath) {
                $newFile = public_path('img/' . $newProfilePath);

                if (File::exists($newFile)) {
                    File::delete($newFile);
                }
            }

            throw $e;
        }

        // Hapus foto lama setelah database berhasil diperbarui
        if (
            $newProfilePath &&
            $oldProfile &&
            str_starts_with(
                $oldProfile,
                'profile/' . $pengguna->username . '/'
            )
        ) {
            $oldFile = public_path('img/' . $oldProfile);

            if (File::exists($oldFile)) {
                File::delete($oldFile);
            }
        }

        return redirect('/admin/profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
