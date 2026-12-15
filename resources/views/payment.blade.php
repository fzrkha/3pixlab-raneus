@extends('layouts.app')
@section('title', 'Pembayaran DP QRIS')
@section('content')

@include('parts.navbar')

<div class="alert alert-success d-flex align-items-center gap-3 rounded-4 mb-4" role="alert">
    <i class="bi bi-envelope-check-fill fs-4"></i>
    <div>
        <strong>Booking Berhasil!</strong>
        Invoice (<strong>{{ $reqBooking->invoice }}</strong>) dan detail jadwal sesi foto Anda juga telah dikirim ke email
        <strong>{{ $reqBooking->email }}</strong>.
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 rounded-4 shadow p-4 text-center">
                <span class="badge bg-warning text-dark mx-auto mb-2 px-3 py-2">Menunggu Konfirmasi Admin</span>
                <h4 class="fw-bold" style="color: var(--main-blue);">Pesanan Berhasil Dibuat</h4>
                <p class="text-muted small">Simpan nomor invoice Anda untuk mengecek status pemesanan pada menu <strong>CHECK</strong>.</p>

                <div class="bg-light rounded-3 p-3 my-3 text-start small">
                    <div class="d-flex justify-content-between mb-2">
                        <span>No. Invoice:</span>
                        <strong>{{ $reqBooking->invoice }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Nama Pemesan:</span>
                        <strong>{{ $reqBooking->nama }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Paket:</span>
                        <strong>{{ $reqBooking->package->package }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Jadwal Sesi:</span>
                        <strong>{{ \Carbon\Carbon::parse($reqBooking->tanggal)->format('d-m-Y') }} ({{ \Carbon\Carbon::parse($reqBooking->waktu)->format('H:i') }} WIB)</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Nominal DP (QRIS):</span>
                        <strong class="text-danger">Rp{{ number_format($reqBooking->dp_nominal, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <a href="{{ url('/') }}" class="btn text-white rounded-pill px-4 mt-2" style="background-color: var(--main-pink);">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

@include('parts.footer1')
@endsection