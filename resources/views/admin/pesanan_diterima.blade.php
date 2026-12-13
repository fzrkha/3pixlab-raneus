@extends('layouts.app')
@section('title', 'Pesanan Diterima')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .accepted-content {
            min-width: 0;
            margin-left: 230px;
        }

        .accepted-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border-radius: 18px;
            padding: 22px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .accepted-info p {
            font-size: 13px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .accepted-info strong {
            color: var(--main-dark);
        }

        .badge-accepted-ongoing {
            display: inline-block;
            background-color: #16A34A;
            color: #FFFFFF;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-accepted-cleared {
            display: inline-block;
            background-color: var(--main-blue);
            color: #FFFFFF;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .note-box {
            background-color: #F0FDF4;
            border-left: 4px solid #16A34A;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #14532D;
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

        .filter-pill {
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .filter-pill.active {
            background-color: var(--main-pink);
            color: #FFFFFF;
        }

        .filter-pill.inactive {
            background-color: rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
        }

        .filter-pill.inactive:hover {
            background-color: rgba(255, 255, 255, 0.3);
            color: #FFFFFF;
        }

        @media (max-width: 991.98px) {
            .accepted-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }
    </style>

    <div class="accepted-content flex-grow-1 p-4">

        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div>
                <h2 class="text-white fw-bold mb-1">Pesanan Diterima</h2>
                <p class="text-white-50 small mb-0">Riwayat seluruh request booking yang telah disetujui studio.</p>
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

        {{-- Filter & Search --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <form action="{{ url()->current() }}" method="GET" class="d-flex gap-2 flex-grow-1" style="max-width: 520px;">
                @if (request('status_filter'))
                    <input type="hidden" name="status_filter" value="{{ request('status_filter') }}">
                @endif
                <input type="text"
                       name="search"
                       class="form-control search-admin"
                       placeholder="Cari nama, invoice, atau nomor telepon..."
                       value="{{ request('search') }}">

                <button type="submit" class="btn btn-search">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>

            {{-- Filter Tab Status --}}
            <div class="d-flex gap-2">
                <a href="{{ route('admin.accepted.index', array_filter(['search' => request('search')])) }}"
                   class="filter-pill {{ !request('status_filter') ? 'active' : 'inactive' }}">
                    Semua
                </a>
                <a href="{{ route('admin.accepted.index', array_filter(['status_filter' => 'ongoing', 'search' => request('search')])) }}"
                   class="filter-pill {{ request('status_filter') === 'ongoing' ? 'active' : 'inactive' }}">
                    Sedang Berjalan
                </a>
                <a href="{{ route('admin.accepted.index', array_filter(['status_filter' => 'cleared', 'search' => request('search')])) }}"
                   class="filter-pill {{ request('status_filter') === 'cleared' ? 'active' : 'inactive' }}">
                    Selesai / Ditutup
                </a>
            </div>
        </div>

        {{-- Daftar Kartu Pesanan Diterima --}}
        <div class="row g-4">
            @forelse ($acceptedBookings as $booking)
                @php
                    $req = $booking->reqBooking;
                    $hargaPaket = (int) ($req->package->price ?? 0);
                    $dpNominal = (int) ($req->dp_nominal ?? 0);
                    $sisaPelunasan = max(0, $hargaPaket - $dpNominal);

                    $waNumber = preg_replace('/[^0-9]/', '', $req->no_telp ?? '');
                    if (str_starts_with($waNumber, '0')) {
                        $waNumber = '62' . substr($waNumber, 1);
                    }
                    $waText = urlencode(
                        "Halo {$req->nama}, pesanan booking 3PIXLAB Anda ({$req->invoice}) untuk paket " .
                        ($req->package->package ?? '-') . " pada tanggal " .
                        ($req ? \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') : '-') .
                        " pukul " . ($req ? \Carbon\Carbon::parse($req->waktu)->format('H:i') : '-') .
                        " WIB telah DITERIMA. Terima kasih!"
                    );
                @endphp

                <div class="col-xl-6 col-12">
                    <div class="accepted-card">
                        {{-- Header Kartu --}}
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $req->nama ?? '-' }}</h5>
                                <small class="text-muted">Invoice: {{ $req->invoice ?? '-' }}</small>
                            </div>
                            @if ($booking->status1 === 'ongoing')
                                <span class="badge-accepted-ongoing">Diterima • Berjalan</span>
                            @else
                                <span class="badge-accepted-cleared">Diterima • Selesai</span>
                            @endif
                        </div>

                        {{-- Informasi Detail --}}
                        <div class="accepted-info">
                            <p><strong>Paket:</strong> {{ $req->package->package ?? '-' }}</p>
                            <p><strong>Email:</strong> {{ $req->email ?? '-' }}</p>
                            <p><strong>No. Telepon:</strong> {{ $req->no_telp ?? '-' }}</p>
                            <p><strong>Lokasi:</strong> {{ $req->alamat ?? '-' }}</p>
                            <p>
                                <strong>Jadwal Sesi:</strong>
                                {{ $req ? \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') : '-' }}
                                ({{ $req ? \Carbon\Carbon::parse($req->waktu)->format('H:i') : '-' }} WIB)
                            </p>
                            <p>
                                <strong>DP Terbayar:</strong>
                                <span class="text-success fw-bold">
                                    Rp{{ number_format($dpNominal, 0, ',', '.') }}
                                </span>
                                @if ($hargaPaket > 0)
                                    <span class="text-muted">
                                        (Sisa Pelunasan: Rp{{ number_format($sisaPelunasan, 0, ',', '.') }})
                                    </span>
                                @endif
                            </p>
                            <p>
                                <strong>Diterima Oleh:</strong>
                                {{ $booking->pengguna->nama ?? $booking->username }}
                            </p>

                            @if (!empty($booking->response))
                                <div class="note-box">
                                    <strong>Catatan Konfirmasi Admin:</strong><br>
                                    {{ $booking->response }}
                                </div>
                            @endif
                        </div>

                        <hr class="mt-auto">

                        {{-- Tombol Aksi --}}
                        <div class="row g-2">
                            <div class="{{ $booking->status1 === 'ongoing' ? 'col-6' : 'col-12' }}">
                                <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-success btn-sm w-100 rounded-pill fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i> Hubungi WA
                                </a>
                            </div>

                            @if ($booking->status1 === 'ongoing')
                                <div class="col-6">
                                    <a href="{{ url('/admin/booking?search=' . ($req->invoice ?? '')) }}"
                                       class="btn btn-sm w-100 rounded-pill fw-semibold text-white"
                                       style="background-color: var(--main-blue);">
                                        <i class="bi bi-arrow-right-circle me-1"></i> Kelola Booking
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="accepted-card text-center py-5">
                        <i class="bi bi-check-circle fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada pesanan yang diterima.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $acceptedBookings->withQueryString()->links() }}
        </div>

    </div>
</div>

@endsection