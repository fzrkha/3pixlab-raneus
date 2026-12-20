<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Models\PaymentSetting;
use App\Services\QrisService;

class ProfileController extends Controller
{
    public function index()
    {
        $paymentSetting = PaymentSetting::first();

        return view('admin.profile', compact('paymentSetting'));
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
            $request->file('profile_image')->move($directory, $filename);

            $newProfilePath = 'profile/' . $pengguna->username . '/' . $filename;
            $pengguna->profile = $newProfilePath;
        }

        try {
            $pengguna->save();
        } catch (\Throwable $e) {
            if ($newProfilePath) {
                $newFile = public_path('img/' . $newProfilePath);
                if (File::exists($newFile)) {
                    File::delete($newFile);
                }
            }

            throw $e;
        }

        if (
            $newProfilePath &&
            $oldProfile &&
            str_starts_with($oldProfile, 'profile/' . $pengguna->username . '/')
        ) {
            $oldFile = public_path('img/' . $oldProfile);
            if (File::exists($oldFile)) {
                File::delete($oldFile);
            }
        }

        return redirect('/admin/profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Simpan Gambar & Payload QRIS Statis Studio
     */
    public function updateQris(Request $request)
    {
        $request->validate([
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'qris_payload' => 'required|string|max:2000',
        ], [
            'qris_payload.required' => 'Kode QRIS tidak terbaca. Pastikan gambar QRIS jelas atau tempelkan string payload QRIS secara manual.',
        ]);

        try {
            $info = QrisService::validateAndExtractInfo($request->qris_payload);
        } catch (\Throwable $e) {
            return back()->withErrors(['qris_payload' => $e->getMessage()])->withInput();
        }

        $setting = PaymentSetting::first() ?? new PaymentSetting();
        $oldImage = $setting->qris_image;
        $newImagePath = null;

        if ($request->hasFile('qris_image')) {
            $directory = public_path('img/qris');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $ext = $request->file('qris_image')->getClientOriginalExtension() ?: 'png';
            $filename = 'qris-static-' . Str::uuid() . '.' . $ext;
            $request->file('qris_image')->move($directory, $filename);

            $newImagePath = 'qris/' . $filename;
            $setting->qris_image = $newImagePath;
        }

        $setting->qris_payload = trim($request->qris_payload);
        $setting->merchant_name = $info['merchant_name'];
        $setting->merchant_city = $info['merchant_city'];
        $setting->updated_by = Auth::user()->username;
        $setting->save();

        if ($newImagePath && $oldImage && File::exists(public_path('img/' . $oldImage))) {
            File::delete(public_path('img/' . $oldImage));
        }

        return redirect('/admin/profil')
            ->with('success', "QRIS Statis berhasil disimpan ({$info['merchant_name']} - {$info['merchant_city']}) dan siap dikonversi otomatis ke nominal DP pelanggan!");
    }
}