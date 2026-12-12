@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .dashboard-content {
            min-width: 0;
            margin-left: 230px;
        }

        .welcome-card {
            background-color: var(--main-pink);
            color: #FFFFFF;
            padding: 25px 30px;
            border-radius: 15px;
        }

        .welcome-card p {
            font-size: 14px;
            line-height: 1.6;
        }

        .dashboard-card {
            background-color: #FFFFFF;
            color: var(--main-blue);
            padding: 25px;
            border-radius: 20px;
        }

        .table-dashboard {
            --bs-table-bg: var(--main-dark);
            --bs-table-color: #FFFFFF;
            --bs-table-border-color: rgba(255, 255, 255, 0.2);
            --bs-table-hover-bg: var(--main-blue);
            --bs-table-hover-color: #FFFFFF;
        }

        .dashboard-card .table {
            color: var(--main-blue);
            font-size: 12px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .dashboard-card .table th {
            font-weight: 700;
            white-space: nowrap;
        }

        .dashboard-card .table td {
            white-space: nowrap;
        }

        .btn-detail {
            background-color: var(--main-blue);
            color: #FFFFFF;
            border-radius: 20px;
            font-size: 11px;
            padding: 5px 12px;
            text-decoration: none;
        }

        .btn-detail:hover {
            background-color: var(--main-pink);
            color: #FFFFFF;
        }

        @media (max-width: 991.98px) {
            .dashboard-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }

        @media (max-width: 767.98px) {
            .dashboard-content {
                padding: 20px !important;
            }
        }
    </style>

    <div class="dashboard-content flex-grow-1 p-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h2 class="text-white fw-bold">Dashboard</h2>

            <div class="d-flex align-items-center gap-3">
                <a href="/admin/profil" style="text-decoration:none">
                    <span class="text-white">{{ Auth::user()->nama }}</span>

                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                            width="45" height="45"
                            class="rounded-circle ms-2">
                </a>
            </div>
        </div>

        <div class="row g-4">

            {{-- Kolom Kiri --}}
            <div class="col-lg-7">

                {{-- Kartu Sambutan --}}
                <div class="welcome-card mb-4">
                    <h4>Halo, {{ Auth::user()->nama }}!</h4>
                    <p>
                        Hari ini ada 0 request booking yang menunggu
                        respons. Ada 0 booking aktif yang perlu diselesaikan.
                    </p>
                </div>

                {{-- Request Terbaru --}}
                <h5 class="text-white fw-bold mb-3">
                    Request Terbaru
                </h5>

                <div class="table-responsive">
                    <table class="table table-borderless table-dashboard">
                        <thead>
                            <tr class="text-center">
                                <th>Nama Klien</th>
                                <th>Paket</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="3" class="text-center">
                                    Belum ada request
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            {{-- Kolom Kanan --}}
            <div class="col-lg-5">

                {{-- Kalender --}}
                <div class="dashboard-card mb-4">
                    <h5 class="text-center">Kalender</h5>
                    {{-- Kalender akan dibuat terpisah --}}
                </div>

                {{-- Event Saya --}}
                <div class="dashboard-card mb-4">
                    <h5 class="fw-bold mb-3">Event Saya</h5>

                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Event</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Event Contoh</td>
                                    <td>20/12/2026</td>
                                    <td>10.00</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Event Contoh 2</td>
                                    <td>25/12/2026</td>
                                    <td>13.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Booking --}}
                <div class="dashboard-card">
                    <h5 class="fw-bold mb-3">Booking</h5>

                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Pemesan</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Nama Klien</td>
                                    <td>15/12/2026</td>
                                    <td>
                                        <a href="#" class="btn-detail">Detail</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Nama Klien 2</td>
                                    <td>18/12/2026</td>
                                    <td>
                                        <a href="#" class="btn-detail">Detail</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection