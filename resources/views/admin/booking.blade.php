
@extends('layouts.app')
@section('title', 'Manajemen Booking')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .manage-content {
            min-width: 0;
            margin-left: 230px;
        }

        .booking-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            border-radius: 18px;
            padding: 22px;
            height: 100%;
        }

        .booking-info p {
            font-size: 13px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .booking-info strong {
            color: var(--main-dark);
        }

        .booking-status {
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

        .btn-detail {
            display: block;
            width: 100%;
            background-color: var(--main-blue);
            color: #FFFFFF;
            border-radius: 10px;
            padding: 9px 16px;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .btn-detail:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        .btn-cancel {
            background-color: #000000;
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 7px 16px;
            width: 100%;
        }

        .btn-cancel:hover {
            background-color: #333333;
            color: #FFFFFF;
        }

        .btn-finish {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            padding: 7px 16px;
            width: 100%;
        }

        .btn-finish:hover {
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

            .search-form .btn-search {
                width: 100%;
                text-align: center;
            }

            .booking-card {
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
            <h2 class="text-white fw-bold">Manajemen Booking</h2>

            <div class="d-flex align-items-center gap-3">
                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>

                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                        width="45" height="45"
                        class="rounded-circle ms-2">
                </a>
            </div>
        </div>

        {{-- Search Booking --}}
        <div class="d-flex align-items-center gap-3 mb-4 search-add-wrapper">
            <form action="{{ url()->current() }}" method="GET"
                class="d-flex gap-2 flex-grow-1 search-form">

                <input type="text"
                    name="search"
                    class="form-control search-admin"
                    placeholder="Cari nama, invoice, atau nomor telepon..."
                    value="{{ request('search') }}">

                <button type="submit" class="btn btn-search">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>
        </div>

        {{-- Daftar Booking --}}
        <div class="row g-4">

            @forelse ($bookings as $booking)

                <div class="col-xl-6 col-12">
                    <div class="booking-card">

                        {{-- Nama dan Status --}}
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    {{ $booking->reqBooking->nama }}
                                </h5>

                                <small>
                                    Invoice: {{ $booking->reqBooking->invoice }}
                                </small>
                            </div>

                            <span class="booking-status">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        {{-- Informasi Booking --}}
                        <div class="booking-info">
                            <p>
                                <strong>Email:</strong>
                                {{ $booking->reqBooking->email }}
                            </p>

                            <p>
                                <strong>No. Telepon:</strong>
                                {{ $booking->reqBooking->no_telp }}
                            </p>

                            <p>
                                <strong>Alamat:</strong>
                                {{ $booking->reqBooking->alamat ?? '-' }}
                            </p>

                            <p>
                                <strong>Tanggal:</strong>
                                {{ \Carbon\Carbon::parse($booking->reqBooking->tanggal)->format('d-m-Y') }}
                            </p>

                            <p>
                                <strong>Waktu:</strong>
                                {{ $booking->reqBooking->waktu }}
                            </p>

                            <p>
                                <strong>DP:</strong>
                                Rp{{ number_format($booking->reqBooking->dp_nominal, 0, ',', '.') }}
                            </p>
                        </div>

                        <hr>

                        {{-- Tombol Aksi --}}
                        <a href="#" class="btn-detail">
                            <i class="bi bi-eye"></i> Tampilkan Data
                        </a>

                        {{-- Siapkan URL Template Google Calendar (Tanpa Login API) --}}
                        @php
                            $tglEvent = \Carbon\Carbon::parse($booking->reqBooking->tanggal)->format('Ymd');
                            $jamMulai = \Carbon\Carbon::parse($booking->reqBooking->waktu);
                            $jamSelesai = $jamMulai->copy()->addHours(2); // Estimasi durasi sesi 2 jam
                            $gcalDates = $tglEvent . 'T' . $jamMulai->format('His') . '/' . $tglEvent . 'T' . $jamSelesai->format('His');

                            $gcalUrl = 'https://calendar.google.com/calendar/render?' . http_build_query([
                                'action' => 'TEMPLATE',
                                'text' => 'Sesi Foto 3PIXLAB - ' . $booking->reqBooking->nama,
                                'dates' => $gcalDates,
                                'details' => "Invoice: {$booking->reqBooking->invoice}\nNo. Telp: {$booking->reqBooking->no_telp}\nDP: Rp" . number_format($booking->reqBooking->dp_nominal, 0, ',', '.'),
                                'location' => $booking->reqBooking->alamat ?? 'Studio 3PIXLAB',
                            ]);
                        @endphp

                        <a href="{{ $gcalUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary w-100 rounded-3 mb-2" style="font-size: 13px;">
                            <i class="bi bi-calendar-plus"></i> Ekspor ke Google Calendar
                        </a>

                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" class="btn-cancel">
                                    <i class="bi bi-x-circle"></i> Batalkan
                                </button>
                            </div>

                            <div class="col-6">
                                <button type="button" class="btn-finish">
                                    <i class="bi bi-check-circle"></i> Selesaikan
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="booking-card text-center">
                        <i class="bi bi-calendar-x fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada data booking.</p>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $bookings->withQueryString()->links() }}
        </div>

    </div>
</div>

@endsection
