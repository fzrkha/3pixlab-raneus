<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\GambarHasil;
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

    public function gallery(Request $request)
    {
        $idPackage = array_key_first($request->query());

        $package = Package::with('gambarHasil')->findOrFail($idPackage);

        return view('admin.package_img', compact('package'));
    }

    public function storeImage(Request $request)
    {
        $request->validate([
            'id_package' => 'required|exists:packages,id_package',
            'pict'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'alt'        => 'required|string|max:255',
        ]);

        $idPackage = $request->id_package;
        $folder = public_path('img/package/' . $idPackage);

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $imageName = $request->file('pict')->hashName();

        $request->file('pict')->move($folder, $imageName);

        do {
            $idPict = Str::upper(Str::random(6));
        } while (GambarHasil::where('id_pict', $idPict)->exists());

        GambarHasil::create([
            'id_pict'    => $idPict,
            'pict'       => 'package/' . $idPackage . '/' . $imageName,
            'alt'        => $request->alt,
            'id_package' => $idPackage,
        ]);

        return redirect('/admin/package/img?' . $idPackage)
            ->with('success', 'Gambar berhasil ditambahkan!');
    }

    public function destroyImage(string $id)
    {
        $gambar = GambarHasil::findOrFail($id);

        $idPackage = $gambar->id_package;
        $package = Package::findOrFail($idPackage);

        // Cegah penghapusan gambar utama
        if ($package->pict_package == $gambar->pict) {
            return redirect('/admin/package/img?' . $idPackage)
                ->with('error', 'Gambar utama tidak bisa dihapus!');
        }

        // Hapus file gambar
        $file = public_path('img/' . $gambar->pict);

        if (file_exists($file)) {
            unlink($file);
        }

        $gambar->delete();

        return redirect('/admin/package/img?' . $idPackage)
            ->with('success', 'Gambar berhasil dihapus!');
    }

    public function updateImage(Request $request, string $id)
    {
        $gambar = GambarHasil::findOrFail($id);

        $request->validate([
            'alt' => 'required|string|max:255',
        ]);

        $gambar->update([
            'alt' => $request->alt,
        ]);

        return redirect('/admin/package/img?' . $gambar->id_package)
            ->with('success', 'Deskripsi gambar berhasil diperbarui!');
    }

    public function updateMainImage(Request $request, string $id)
    {
        $request->validate([
            'is_main' => 'required|accepted',
        ]);

        $gambar = GambarHasil::findOrFail($id);

        $package = Package::findOrFail($gambar->id_package);

        $package->update([
            'pict_package' => $gambar->pict,
        ]);

        return redirect('/admin/package/img?' . $gambar->id_package)
            ->with('success', 'Gambar utama berhasil diperbarui!');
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

        // Generate ID Gambar
        do {
            $idPict = Str::upper(Str::random(6));
        } while (GambarHasil::where('id_pict', $idPict)->exists());

        // Simpan gambar ke tabel gambar_hasil
        GambarHasil::create([
            'id_pict'    => $idPict,
            'pict'       => 'package/' . $idPackage . '/' . $imageName,
            'alt'        => $request->package,
            'id_package' => $idPackage,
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
        ]);

        $data = [
            'package'      => $request->package,
            'code'         => $request->code,
            'price'        => $request->price,
            'status'       => $request->status,
            'desc_package' => $request->desc_package,
        ];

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

        // Hapus seluruh data galeri dari tabel gambar_hasil
        $package->gambarHasil()->delete();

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
