<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ManageAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = Pengguna::whereIn('level', ['admin', 'superadmin']);

        // Pencarian nama, username, atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $penggunas = $query->get();

        return view('admin.manage_adm', compact('penggunas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        abort_unless(Auth::user()->level == 'superadmin', 403);

        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => [
                'required',
                'string',
                'max:20',
                'regex:/^[a-zA-Z0-9._-]+$/',
                'unique:pengguna,username',
            ],
            'email' => 'required|email|max:255|unique:pengguna,email',
            'no_telp' => 'required|string|max:16|unique:pengguna,no_telp',
            'alamat' => 'required|string',
            'password' => 'required|string|min:8',
            'level' => 'required|in:admin,superadmin',
        ]);

        Pengguna::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
            'level' => $request->level,
            'profile' => 'default.png',
        ]);

        return redirect('/admin/admins')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $username)
    {
        abort_unless(Auth::user()->level == 'superadmin', 403);

        $pengguna = Pengguna::where('username', $username)->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:100',

            'username' => [
                'required',
                'string',
                'max:20',
                'regex:/^[a-zA-Z0-9._-]+$/',
                Rule::unique('pengguna', 'username')->ignore($username, 'username'),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')->ignore($username, 'username'),
            ],

            'no_telp' => [
                'required',
                'string',
                'max:16',
                Rule::unique('pengguna', 'no_telp')->ignore($username, 'username'),
            ],

            'alamat' => 'required|string',
            'password' => 'nullable|string|min:8',
            'level' => 'required|in:admin,superadmin',
        ]);

        $pengguna->nama = $request->nama;
        $pengguna->username = $request->username;
        $pengguna->email = $request->email;
        $pengguna->no_telp = $request->no_telp;
        $pengguna->alamat = $request->alamat;
        $pengguna->level = $request->level;

        // Password hanya diubah jika diisi
        if ($request->filled('password')) {
            $pengguna->password = Hash::make($request->password);
        }

        $pengguna->save();

        return redirect('/admin/admins')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($username)
    {
        abort_unless(Auth::user()->level == 'superadmin', 403);

        $pengguna = Pengguna::where('username', $username)->firstOrFail();

        // Mencegah superadmin menghapus akunnya sendiri
        if ($pengguna->username == Auth::user()->username) {
            return redirect('/admin/admins')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $pengguna->delete();

        return redirect('/admin/admins')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
