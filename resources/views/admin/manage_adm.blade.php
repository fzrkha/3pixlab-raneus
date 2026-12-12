
@extends('layouts.app')
@section('title', 'Manajemen Admin')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .manage-content {
            min-width: 0;
            margin-left: 230px;
        }

        .admin-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border-radius: 18px;
            padding: 22px;
            height: 100%;
        }

        .admin-profile {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--main-blue);
        }

        .admin-info p {
            font-size: 13px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .admin-info strong {
            color: var(--main-dark);
        }

        .admin-level {
            display: inline-block;
            background-color: var(--main-pink);
            color: #FFFFFF;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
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

        .btn-edit {
            background-color: var(--main-blue);
            color: #FFFFFF;
            border-radius: 20px;
            font-size: 12px;
            padding: 6px 16px;
            text-decoration: none;
        }

        .btn-edit:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        .btn-delete {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 6px 16px;
        }

        .btn-delete:hover {
            background-color: #c52d70;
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

            .admin-card {
                padding: 18px;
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
            <h2 class="text-white fw-bold">Manajemen Admin</h2>

            <div class="d-flex align-items-center gap-3">
                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>

                    <img src="{{ asset('images/default.png') }}"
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
                    placeholder="Cari nama, username, atau email..."
                    value="{{ request('search') }}">

                <button type="submit" class="btn btn-search">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>

            @auth
                @if (Auth::user()->level == 'superadmin')
                    <button type="button" class="btn-add border-0"
                        data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
                        <i class="bi bi-plus-lg"></i> Tambah Admin
                    </button>
                @endif
            @endauth
        </div>

        {{-- Daftar Admin --}}
        <div class="row g-4">

            @forelse ($penggunas as $pengguna)

                <div class="col-xl-6 col-12">
                    <div class="admin-card">

                        {{-- Foto dan Nama --}}
                        <div class="d-flex align-items-center gap-3 mb-4">

                            <img
                                src="{{ $pengguna->profile
                                    ? asset('storage/' . $pengguna->profile)
                                    : asset('images/default.png') }}"
                                class="admin-profile"
                                alt="Foto Profil">

                            <div>
                                <h5 class="fw-bold mb-1">
                                    {{ $pengguna->nama }}
                                </h5>

                                <span class="admin-level">
                                    {{ ucfirst($pengguna->level) }}
                                </span>
                            </div>

                        </div>

                        {{-- Informasi Admin --}}
                        <div class="admin-info">
                            <p>
                                <strong>Username:</strong>
                                {{ $pengguna->username }}
                            </p>

                            <p>
                                <strong>Email:</strong>
                                {{ $pengguna->email }}
                            </p>

                            <p>
                                <strong>No. Telepon:</strong>
                                {{ $pengguna->no_telp }}
                            </p>

                            <p>
                                <strong>Alamat:</strong>
                                {{ $pengguna->alamat }}
                            </p>
                        </div>

                        @auth
                            @if (Auth::user()->level == 'superadmin')           
                                <hr>

                                {{-- Tombol Aksi --}}
                                <div class="d-flex justify-content-end gap-2">

                                    <button type="button" class="btn-edit border-0"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $loop->index }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <button type="button" class="btn-delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapus{{ $pengguna->username }}">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>

                {{-- Modal Edit Admin --}}
                <div class="modal fade" id="modalEdit{{ $loop->index }}"
                    tabindex="-1" aria-hidden="true"
                        data-bs-backdrop="static"
                        data-bs-keyboard="false">

                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">

                            <div class="modal-header text-white"
                                style="background-color:var(--main-blue)">
                                <h5 class="modal-title fw-bold">Edit Pengguna</h5>

                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ url('/admin/admins/' . $pengguna->username) }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <div class="row g-3">

                                        <div class="col-md-6">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="nama"
                                                class="form-control"
                                                value="{{ $pengguna->nama }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Username</label>
                                            <input type="text" name="username"
                                                class="form-control"
                                                value="{{ $pengguna->username }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email"
                                                class="form-control"
                                                value="{{ $pengguna->email }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">No. Telepon</label>
                                            <input type="text" name="no_telp"
                                                class="form-control"
                                                value="{{ $pengguna->no_telp }}" required>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Alamat</label>
                                            <textarea name="alamat" class="form-control"
                                                rows="2" required>{{ $pengguna->alamat }}</textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Password Baru</label>
                                            <input type="password" name="password"
                                                class="form-control"
                                                placeholder="Kosongkan jika tidak diubah">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Level</label>
                                            <select name="level" class="form-select" required>
                                                <option value="admin"
                                                    {{ $pengguna->level == 'admin' ? 'selected' : '' }}>
                                                    Admin
                                                </option>

                                                <option value="superadmin"
                                                    {{ $pengguna->level == 'superadmin' ? 'selected' : '' }}>
                                                    Superadmin
                                                </option>
                                            </select>
                                        </div>

                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>

                                    <button type="submit" class="btn text-white"
                                        style="background-color:var(--main-blue)">
                                        <i class="bi bi-save"></i> Simpan Perubahan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                {{-- Modal Hapus Admin --}}
                <div class="modal fade" id="modalHapus{{ $pengguna->username }}"
                    tabindex="-1" aria-hidden="true"
                        data-bs-backdrop="static"
                        data-bs-keyboard="false">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header text-white"
                                style="background-color:var(--main-pink)">
                                <h5 class="modal-title fw-bold">Hapus Pengguna</h5>

                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body text-center p-4">

                                <i class="bi bi-exclamation-triangle fs-1"
                                    style="color:var(--main-pink)"></i>

                                <h5 class="fw-bold mt-3">
                                    Yakin ingin menghapus pengguna ini?
                                </h5>

                                <p class="mb-0">
                                    Data pengguna <strong>{{ $pengguna->nama }}</strong>
                                    akan dihapus secara permanen.
                                </p>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                    Batal
                                </button>

                                <form action="{{ url('/admin/admins/' . $pengguna->username) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn text-white"
                                        style="background-color:var(--main-pink)">
                                        <i class="bi bi-trash"></i> Ya, Hapus
                                    </button>

                                </form>
                            </div>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="admin-card text-center">
                        <i class="bi bi-person-x fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada data admin.</p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>

    {{-- Modal Tambah Admin --}}
    <div class="modal fade" id="modalTambahAdmin" tabindex="-1"
        aria-labelledby="modalTambahAdminLabel" aria-hidden="true"
            data-bs-backdrop="static"
            data-bs-keyboard="false">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header text-white"
                    style="background-color:var(--main-pink)">
                    <h5 class="modal-title fw-bold" id="modalTambahAdminLabel">
                        Tambah Admin
                    </h5>

                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ url('/admin/admins') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control"
                                    placeholder="Masukkan username" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                    placeholder="Masukkan email" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telp" class="form-control"
                                    placeholder="Masukkan nomor telepon">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2"
                                    placeholder="Masukkan alamat"></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Masukkan password" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Level Admin</label>
                                <select name="level" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Level --</option>
                                    <option value="admin">Admin</option>
                                    <option value="superadmin">Superadmin</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>

                        <button type="submit" class="btn text-white"
                            style="background-color:var(--main-pink)">
                            <i class="bi bi-plus-lg"></i> Simpan Admin
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
