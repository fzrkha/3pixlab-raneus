
@extends('layouts.app')
@section('title', 'Manajemen Paket')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .manage-content {
            min-width: 0;
            margin-left: 230px;
        }

        .package-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border-radius: 18px;
            padding: 22px;
            height: 100%;
        }

        .package-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 18px;
        }

        .package-info p {
            font-size: 13px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .package-info strong {
            color: var(--main-dark);
        }

        .package-status {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            color: #FFFFFF;
        }

        .status-available {
            background-color: #198754;
        }

        .status-unavailable {
            background-color: #6C757D;
        }

        .search-admin {
            border: 2px solid var(--main-blue);
            border-radius: 10px;
            padding: 10px 14px;
        }

        .search-admin:focus {
            border-color: var(--main-pink);
            box-shadow: none;
        }

        .btn-search {
            background-color: var(--main-dark);
            color: #FFFFFF;
            border-radius: 10px;
            padding: 10px 20px;
        }

        .btn-search:hover {
            background-color: var(--main-pink);
            color: #FFFFFF;
        }

        .btn-gallery {
            background-color: var(--main-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 7px 16px;
            text-decoration: none;
        }

        .btn-gallery:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        .btn-edit {
            background-color: var(--main-blue);
            color: #FFFFFF;
            border-radius: 20px;
            font-size: 12px;
            padding: 6px 16px;
            text-decoration: none;
        }

        .btn-delete {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 6px 16px;
        }

        .btn-add {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border-radius: 10px;
            padding: 10px 20px;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-add:hover {
            background-color: #FFFFFF;
            color: var(--main-pink);
        }

        .filter-select {
            width: 160px;
            flex: 0 0 160px;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 24px;
        }

        .package-desc-wrapper {
            min-height: 72px;
        }

        .package-desc {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .package-desc.show {
            display: block;
        }

        .btn-show-desc {
            color: var(--main-blue);
            font-size: 12px;
            font-weight: 600;
            border: none;
            background: none;
            padding: 0;
            margin-top: 3px;
        }

        .btn-show-desc:hover {
            color: var(--main-pink);
        }

        @media (max-width: 1199.98px) {
            .package-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 991.98px) {
            .manage-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }

        @media (max-width: 767.98px) {
            .package-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .manage-header {
                align-items: flex-start !important;
                flex-direction: column;
                gap: 15px;
            }

            .search-add-wrapper {
                flex-direction: column;
                align-items: stretch !important;
            }

            .search-form {
                flex-direction: column;
            }

            .search-form .btn-search,
            .btn-add {
                width: 100%;
                text-align: center;
            }

            .filter-select {
                width: 100%;
                flex: 1;
            }

            .package-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="manage-content flex-grow-1 p-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3 manage-header">
            <h2 class="text-white fw-bold">Manajemen Paket</h2>

            <div class="d-flex align-items-center gap-3">
                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>

                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                        width="45" height="45"
                        class="rounded-circle ms-2">
                </a>
            </div>
        </div>

        {{-- Search dan Tambah Data --}}
        <div class="d-flex align-items-center gap-3 mb-4 search-add-wrapper">
            <form action="{{ url()->current() }}" method="GET"
                class="d-flex gap-2 flex-grow-1 search-form">

                <input type="text"
                    name="search"
                    class="form-control search-admin"
                    placeholder="Cari nama paket, kode, atau pembuat..."
                    value="{{ request('search') }}">

                <select name="sort" class="form-select search-admin filter-select">
                    <option value="">Urutkan Harga</option>
                    <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>
                        Termurah
                    </option>
                    <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>
                        Termahal
                    </option>
                </select>

                <select name="filter_code" class="form-select search-admin filter-select">
                    <option value="">Semua Paket</option>
                    <option value="ada" {{ request('filter_code') == 'ada' ? 'selected' : '' }}>
                        Custom Package
                    </option>
                    <option value="tidak" {{ request('filter_code') == 'tidak' ? 'selected' : '' }}>
                        Regular Package
                    </option>
                </select>

                <button type="submit" class="btn btn-search">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>

            <button type="button" class="btn-add border-0"
                data-bs-toggle="modal" data-bs-target="#modalTambahPaket">
                <i class="bi bi-plus-lg"></i> Tambah Paket
            </button>
        </div>

        {{-- Daftar Paket --}}
        <div class="package-grid">

            @forelse ($packages as $package)

                <div>
                    <div class="package-card">

                        {{-- Foto Paket --}}
                        <img
                            src="{{ asset('img/' . $package->pict_package) }}"
                            class="package-image"
                            alt="Foto {{ $package->package }}">

                        {{-- Nama dan Status --}}
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <h5 class="fw-bold mb-0">
                                {{ $package->package }}
                            </h5>

                            <span class="package-status
                                {{ $package->status == 'available' ? 'status-available' : 'status-unavailable' }}">
                                {{ ucfirst($package->status) }}
                            </span>
                        </div>

                        {{-- Informasi Paket --}}
                        <div class="package-info">

                            <p>
                                <strong>Kode Paket:</strong>
                                {{ $package->code ?? '-' }}
                            </p>

                            <p>
                                <strong>Harga:</strong>
                                Rp{{ number_format($package->price, 0, ',', '.') }}
                            </p>

                            <p>
                                <strong>Dibuat oleh:</strong>
                                {{ $package->pengguna->nama ?? '-' }}
                            </p>

                            <p class="mb-1">
                                <strong>Deskripsi:</strong>
                            </p>

                            <div class="package-desc-wrapper">
                                <div class="package-desc" id="desc{{ $package->id_package }}">
                                    {{ $package->desc_package }}
                                </div>

                                <button type="button" class="btn-show-desc"
                                    onclick="toggleDesc('{{ $package->id_package }}', this)">
                                    Show More
                                </button>
                            </div>

                        </div>

                        <hr>

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <a href="#"
                                class="btn-gallery">
                                <i class="bi bi-images"></i>
                                Galeri ({{ $package->gambarHasil->count() }})
                            </a>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn-edit border-0"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditPaket{{ $package->id_package }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                <button type="button" class="btn-delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapusPaket{{ $package->id_package }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="modal fade"
                id="modalEditPaket{{ $package->id_package }}"
                tabindex="-1"
                aria-hidden="true"
                data-bs-backdrop="static"
                data-bs-keyboard="false">

                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">

                            <div class="modal-header text-white"
                                style="background-color:var(--main-pink)">
                                <h5 class="modal-title fw-bold">Edit Paket</h5>

                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ url('/admin/package/' . $package->id_package) }}"
                                method="POST" enctype="multipart/form-data">

                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <div class="row g-3">

                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Nama Paket</label>
                                            <input type="text" name="package"
                                                class="form-control"
                                                value="{{ $package->package }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Kode Paket</label>
                                            <input type="text" name="code"
                                                class="form-control"
                                                value="{{ $package->code }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Harga Paket</label>
                                            <input type="number" name="price"
                                                class="form-control"
                                                value="{{ $package->price }}"
                                                min="0" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Status Paket</label>
                                            <select name="status" class="form-select" required>
                                                <option value="available"
                                                    {{ $package->status == 'available' ? 'selected' : '' }}>
                                                    Available
                                                </option>

                                                <option value="unavailable"
                                                    {{ $package->status == 'unavailable' ? 'selected' : '' }}>
                                                    Unavailable
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-semibold">
                                                Deskripsi Paket
                                            </label>
                                            <textarea name="desc_package"
                                                class="form-control" rows="4"
                                                required>{{ $package->desc_package }}</textarea>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-semibold">
                                                Foto Utama Paket
                                            </label>

                                            <div class="mb-2">
                                                <img src="{{ asset('img/' . $package->pict_package) }}"
                                                    width="120" class="rounded">
                                            </div>

                                            <input type="file" name="pict_package"
                                                class="form-control" accept="image/*">
                                            <small class="text-muted">
                                                Kosongkan jika tidak ingin mengganti foto.
                                            </small>
                                        </div>

                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button type="submit" class="btn text-white"
                                        style="background-color:var(--main-pink)">
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
            </div>

            <div class="modal fade"
                id="modalHapusPaket{{ $package->id_package }}"
                tabindex="-1"
                aria-hidden="true"
                data-bs-backdrop="static"
                data-bs-keyboard="false">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header text-white"
                            style="background-color:var(--main-pink)">
                            <h5 class="modal-title fw-bold">Hapus Paket</h5>

                            <button type="button" class="btn-close btn-close-white"
                                data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            Apakah lu yakin ingin menghapus paket
                            <strong>{{ $package->package }}</strong>?
                            <br>
                            Seluruh gambar paket ini juga akan dihapus.
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <form action="{{ url('/admin/package/' . $package->id_package) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn text-white"
                                    style="background-color:var(--main-pink)">
                                    Ya, Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            @empty

                <div class="col-12">
                    <div class="package-card text-center">
                        <i class="bi bi-box-seam fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada data paket.</p>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $packages->withQueryString()->links() }}
        </div>

    </div>

    {{-- Modal Tambah Paket --}}
    <div class="modal fade" id="modalTambahPaket" tabindex="-1"
        aria-labelledby="modalTambahPaketLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header text-white"
                    style="background-color:var(--main-pink)">
                    <h5 class="modal-title fw-bold" id="modalTambahPaketLabel">
                        Tambah Paket
                    </h5>

                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Paket</label>
                                <input type="text" name="package"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kode Paket</label>
                                <input type="text" name="code"
                                    class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga Paket</label>
                                <input type="number" name="price"
                                    class="form-control" min="0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status Paket</label>
                                <select name="status" class="form-select" required>
                                    <option value="" selected disabled>
                                        Pilih Status
                                    </option>
                                    <option value="available">Available</option>
                                    <option value="unavailable">Unavailable</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Deskripsi Paket
                                </label>
                                <textarea name="desc_package"
                                    class="form-control" rows="4"
                                    required></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Foto Utama Paket
                                </label>
                                <input type="file" name="pict_package"
                                    class="form-control" accept="image/*" required>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn text-white"
                            style="background-color:var(--main-pink)">
                            Simpan Paket
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<script>
    document.querySelectorAll('.package-desc').forEach(desc => {
        if (desc.scrollHeight <= desc.clientHeight) {
            desc.nextElementSibling.style.visibility = 'hidden';
        }
    });

    function toggleDesc(id, button) {
        const desc = document.getElementById('desc' + id);

        desc.classList.toggle('show');

        button.textContent = desc.classList.contains('show')
            ? 'Show Less'
            : 'Show More';
    }
</script>

@endsection
