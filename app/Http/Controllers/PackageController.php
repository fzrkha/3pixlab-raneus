<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->sort;
        $filterCode = $request->filter_code;

        $packages = Package::with(['pengguna', 'gambarHasil'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('package', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhereHas('pengguna', function ($user) use ($search) {
                            $user->where('nama', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filterCode === 'ada', function ($query) {
                $query->whereNotNull('code');
            })
            ->when($filterCode === 'tidak', function ($query) {
                $query->whereNull('code');
            })
            ->when(in_array($sort, ['asc', 'desc']), function ($query) use ($sort) {
                $query->orderBy('price', $sort);
            })
            ->paginate(10)
            ->withQueryString();

        return view('admin.package', compact('packages'));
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
        $request->validate([
            'package'      => 'required|string|max:255|unique:packages,package',
            'code'         => 'nullable|string|max:10',
            'price'        => 'required|integer|min:0',
            'status'       => 'required|in:available,unavailable',
            'desc_package' => 'required|string',
            'pict_package' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Generate ID Paket
        do {
            $idPackage = Str::upper(Str::random(6));
        } while (Package::where('id_package', $idPackage)->exists());

        // Folder penyimpanan gambar
        $folder = public_path('img/package/' . $idPackage);

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        // Simpan gambar
        $imageName = $request->file('pict_package')->hashName();

        $request->file('pict_package')->move($folder, $imageName);

        // Simpan data paket
        Package::create([
            'id_package'   => $idPackage,
            'username'     => Auth::user()->username,
            'pict_package' => 'package/' . $idPackage . '/' . $imageName,
            'package'      => $request->package,
            'desc_package' => $request->desc_package,
            'price'        => $request->price,
            'status'       => $request->status,
            'code'         => $request->code,
        ]);

        return redirect('/admin/package')
            ->with('success', 'Paket berhasil ditambahkan!');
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
    public function update(Request $request, string $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'package'      => 'required|string|max:255|unique:packages,package,' . $id . ',id_package',
            'code'         => 'nullable|string|max:10',
            'price'        => 'required|integer|min:0',
            'status'       => 'required|in:available,unavailable',
            'desc_package' => 'required|string',
            'pict_package' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'package'      => $request->package,
            'code'         => $request->code,
            'price'        => $request->price,
            'status'       => $request->status,
            'desc_package' => $request->desc_package,
        ];

        // Jika ada gambar baru
        if ($request->hasFile('pict_package')) {
            $folder = public_path('img/package/' . $id);

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $imageName = $request->file('pict_package')->hashName();

            $request->file('pict_package')->move($folder, $imageName);

            // Hapus gambar lama
            $oldImage = public_path('img/' . $package->pict_package);

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

            $data['pict_package'] = 'package/' . $id . '/' . $imageName;
        }

        $package->update($data);

        return redirect('/admin/package')
            ->with('success', 'Paket berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $package = Package::findOrFail($id);

        // Hapus seluruh folder gambar paket
        $folder = public_path('img/package/' . $id);

        if (is_dir($folder)) {
            $files = glob($folder . '/*');

            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            rmdir($folder);
        }

        // Hapus data paket
        $package->delete();

        return redirect('/admin/package')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
