
@extends('layouts.app')
@section('title', 'Galeri Paket')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .manage-content {
            min-width: 0;
            margin-left: 230px;
        }

        .gallery-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border-radius: 18px;
            padding: 16px;
            height: 100%;
        }

        .gallery-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 12px;
            cursor: pointer;
        }

        .gallery-info {
            font-size: 13px;
            overflow-wrap: anywhere;
            margin-top: 12px;
            margin-bottom: 14px;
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

        .btn-delete {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 6px 16px;
        }

        .gallery-modal-image {
            max-width: 100%;
            max-height: 70vh;
            object-fit: contain;
            transition: transform 0.2s ease;
            cursor: grab;
        }

        .zoom-container {
            overflow: auto;
            text-align: center;
            max-height: 75vh;
        }

        .btn-edit {
            background-color: var(--main-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 6px 16px;
        }

        .btn-edit:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        @media (max-width: 991.98px) {
            .manage-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }

        @media (max-width: 575.98px) {
            .manage-header {
                align-items: flex-start !important;
                flex-direction: column;
                gap: 15px;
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
            <div>
                <h2 class="text-white fw-bold mb-1">Galeri Paket</h2>

                <p class="text-white mb-0">
                    {{ $package->package }}
                </p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/admin/package') }}" class="btn" style="background-color:var(--main-dark);color:#ffffff">
                    <small>
                        <i class="bi bi-arrow-left"></i> Kembali
                    </small>
                </a>

                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>
                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                        width="45" height="45"
                        class="rounded-circle ms-2">
                </a>
            </div>
        </div>

        {{-- Tombol Tambah --}}
        <div class="d-flex justify-content-end mb-4">


            <button type="button" class="btn-add border-0"
                data-bs-toggle="modal" data-bs-target="#modalTambahGambar">
                <i class="bi bi-plus-lg"></i> Tambah Gambar
            </button>
        </div>

        {{-- Daftar Gambar --}}
        <div class="row g-4">

            @forelse ($package->gambarHasil as $gambar)

                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <div class="gallery-card">

                        <img src="{{ asset('img/' . $gambar->pict) }}"
                            class="gallery-image"
                            alt="{{ $gambar->alt }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPreviewGambar"
                            onclick="previewImage(this)">

                        <div class="gallery-info">
                            <strong>Deskripsi:</strong>
                            <p class="mb-0">{{ $gambar->alt }}</p>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditGambar{{ $gambar->id_pict }}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>

                            @if ($package->pict_package != $gambar->pict)
                                <button type="button" class="btn-delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapusGambar{{ $gambar->id_pict }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            @else
                                <button type="button" class="btn-delete" disabled
                                    style="opacity:0.5; cursor:not-allowed">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            @endif
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            <form action="{{ url('/admin/package/img/' . $gambar->id_pict . '/utama') }}"
                                method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="is_main" value="1">

                                <div class="form-check">
                                    <input type="checkbox"
                                        class="form-check-input"
                                        id="gambarUtama{{ $gambar->id_pict }}"
                                        {{ $package->pict_package == $gambar->pict ? 'checked disabled' : '' }}
                                        onchange="this.form.submit()">

                                    <label class="form-check-label fw-semibold"
                                        for="gambarUtama{{ $gambar->id_pict }}">
                                        Gambar Utama
                                    </label>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

                {{-- Modal Hapus --}}
                <div class="modal fade"
                    id="modalHapusGambar{{ $gambar->id_pict }}"
                    tabindex="-1"
                    data-bs-backdrop="static"
                    data-bs-keyboard="false">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header text-white"
                                style="background-color:var(--main-pink)">
                                <h5 class="modal-title fw-bold">Hapus Gambar</h5>
                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                Yakin ingin menghapus gambar ini?
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                    Batal
                                </button>

                                <form action="{{ url('/admin/package/img/' . $gambar->id_pict) }}"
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

                {{-- Modal Edit --}}
                <div class="modal fade"
                    id="modalEditGambar{{ $gambar->id_pict }}"
                    tabindex="-1"
                    data-bs-backdrop="static"
                    data-bs-keyboard="false">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header text-white"
                                style="background-color:var(--main-blue)">
                                <h5 class="modal-title fw-bold">Edit Deskripsi Gambar</h5>

                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ url('/admin/package/img/' . $gambar->id_pict) }}"
                                method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Gambar</label>

                                        <img src="{{ asset('img/' . $gambar->pict) }}"
                                            class="w-100 rounded"
                                            style="height:180px; object-fit:cover;">
                                    </div>

                                    <div>
                                        <label class="form-label fw-semibold">
                                            Deskripsi / Alt
                                        </label>

                                        <textarea name="alt" class="form-control"
                                            rows="3" required>{{ $gambar->alt }}</textarea>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button type="submit" class="btn text-white"
                                        style="background-color:var(--main-blue)">
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="gallery-card text-center">
                        <i class="bi bi-images fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada gambar untuk paket ini.</p>
                    </div>
                </div>

            @endforelse

        </div>
    </div>

    {{-- Modal Tambah Gambar --}}
    <div class="modal fade" id="modalTambahGambar" tabindex="-1"
        data-bs-backdrop="static" data-bs-keyboard="false">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header text-white"
                    style="background-color:var(--main-pink)">
                    <h5 class="modal-title fw-bold">Tambah Gambar</h5>
                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ url('/admin/package/img') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id_package"
                        value="{{ $package->id_package }}">

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Gambar
                            </label>
                            <input type="file" name="pict"
                                class="form-control" accept="image/*" required>
                        </div>

                        <div>
                            <label class="form-label fw-semibold">
                                Deskripsi / Alt
                            </label>
                            <textarea name="alt" class="form-control"
                                rows="3" required></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn text-white"
                            style="background-color:var(--main-pink)">
                            Simpan Gambar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Modal Preview Gambar --}}
    <div class="modal fade" id="modalPreviewGambar" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark">

                <div class="modal-header border-0">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light btn-sm"
                            onclick="zoomImage(0.2)">
                            <i class="bi bi-zoom-in"></i>
                        </button>

                        <button type="button" class="btn btn-light btn-sm"
                            onclick="zoomImage(-0.2)">
                            <i class="bi bi-zoom-out"></i>
                        </button>

                        <button type="button" class="btn btn-light btn-sm"
                            onclick="resetZoom()">
                            Reset
                        </button>
                    </div>

                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body zoom-container">
                    <img id="previewImage"
                        class="gallery-modal-image"
                        src="" alt="">
                </div>

            </div>
        </div>
    </div>

</div>

<script>
    let currentZoom = 1;

    function previewImage(element) {
        const preview = document.getElementById('previewImage');

        preview.src = element.src;
        preview.alt = element.alt;

        resetZoom();
    }

    function zoomImage(value) {
        currentZoom = Math.min(4, Math.max(0.5, currentZoom + value));

        document.getElementById('previewImage').style.transform =
            `scale(${currentZoom})`;
    }

    function resetZoom() {
        currentZoom = 1;
        document.getElementById('previewImage').style.transform = 'scale(1)';
    }
</script>

@endsection
