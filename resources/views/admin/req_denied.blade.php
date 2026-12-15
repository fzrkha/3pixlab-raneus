@extends('layouts.app')
@section('title', 'Pesanan Ditolak')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .manage-content {
            min-width: 0;
            margin-left: 230px;
        }

        .denied-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border-radius: 18px;
            padding: 22px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .denied-info p {
            font-size: 13px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .denied-info strong {
            color: var(--main-dark);
        }

        .badge-denied {
            display: inline-block;
            background-color: #DC2626;
            color: #FFFFFF;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .reason-box {
            background-color: #FEF2F2;
            border-left: 4px solid #DC2626;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #7F1D1D;
            margin-top: 10px;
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

        @media (max-width: 991.98px) {
            .manage-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }
    </style>

    <div class="manage-content flex-grow-1 p-4">

        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div>
                <h2 class="text-white fw-bold mb-1">Pesanan Ditolak</h2>
                <p class="text-white-50 small mb-0">Daftar request yang ditolak beserta alasan dan kewajiban refund 100% DP.</p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>
                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                         width="45" height="45"
                         class="rounded-circle ms-2">
                </a>
            </div>
        </div>

        {{-- Search --}}
        <form action="{{ url()->current() }}" method="GET" class="mb-4 d-flex gap-2" style="max-width: 500px;">
            <input type="text"
                   name="search"
                   class="form-control search-admin"
                   placeholder="Cari nama, invoice, atau nomor telepon..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn btn-search">
                <i class="bi bi-search"></i> Search
            </button>
        </form>

        {{-- Daftar Pesanan Ditolak --}}
        <div class="row g-4">
            @forelse ($declinedBookings as $booking)
                @php
                    $req = $booking->reqBooking;
                    $mapsUrl = ($req && $req->latitude && $req->longitude)
                        ? "https://www.google.com/maps?q={$req->latitude},{$req->longitude}"
                        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($req->alamat ?? '');
                @endphp

                <div class="col-xl-6 col-12">
                    <div class="denied-card">
                        {{-- Nama dan Status --}}
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $req->nama ?? '-' }}</h5>
                                <small class="text-muted">Invoice: {{ $req->invoice ?? '-' }}</small>
                            </div>
                            <span class="badge-denied">Ditolak</span>
                        </div>

                        {{-- Detail Pesanan --}}
                        <div class="denied-info">
                            <p><strong>Paket:</strong> {{ $req->package->package ?? '-' }}</p>
                            <p><strong>Email:</strong> {{ $req->email ?? '-' }}</p>
                            <p><strong>No. Telepon:</strong> {{ $req->no_telp ?? '-' }}</p>
                            <p>
                                <strong>Lokasi:</strong> {{ $req->alamat ?? '-' }}
                                <a href="{{ $mapsUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2 ms-1"
                                   style="font-size: 11px;">
                                    <i class="bi bi-geo-alt-fill"></i> Google Maps
                                </a>
                            </p>
                            <p>
                                <strong>Jadwal Diajukan:</strong>
                                {{ $req ? \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') : '-' }}
                                ({{ $req ? \Carbon\Carbon::parse($req->waktu)->format('H:i') : '-' }} WIB)
                            </p>
                            <p>
                                <strong>Wajib Refund 100% DP:</strong>
                                <span class="text-danger fw-bold">
                                    Rp{{ number_format($req->dp_nominal ?? 0, 0, ',', '.') }}
                                </span>
                            </p>
                            <p>
                                <strong>Ditolak Oleh:</strong>
                                {{ $booking->pengguna->nama ?? $booking->username }}
                            </p>

                            <div class="reason-box">
                                <strong>Alasan Penolakan:</strong><br>
                                {!! nl2br(e($booking->response ?? '-')) !!}
                            </div>
                        </div>

                        <hr class="mt-auto">

                        {{-- Hanya Tombol Hapus --}}
                        <form action="{{ route('admin.declined.destroy', $booking->id_booking) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus riwayat pesanan ditolak ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill py-2 fw-semibold">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="denied-card text-center py-5">
                        <i class="bi bi-check-circle fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada pesanan yang ditolak.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $declinedBookings->withQueryString()->links() }}
        </div>

    </div>
</div>
@endsection