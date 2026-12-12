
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
                    <a href="{{ url('/manajemen-admin/tambah') }}" class="btn-add">
                        <i class="bi bi-plus-lg"></i> Tambah Admin
                    </a>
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

                                    <a href="{{ url('/manajemen-admin/' . $pengguna->username . '/edit') }}"
                                        class="btn-edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form
                                        action="{{ url('/manajemen-admin/' . $pengguna->username) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus admin ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>

                                </div>
                            @endif
                        @endauth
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
</div>

@endsection
