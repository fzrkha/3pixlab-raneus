@extends('layouts.app')
@section('title', 'Invoice Pemesanan - ' . $reqBooking->invoice)
@section('content')

@include('parts.navbar')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="alert alert-success d-flex align-items-center gap-3 rounded-4 mb-4" role="alert">
                <i class="bi bi-envelope-check-fill fs-3"></i>
                <div>
                    <strong>Pembayaran DP Terkirim!</strong><br>
                    <span class="small">
                        Invoice (<strong>{{ $reqBooking->invoice }}</strong>), detail pesanan, dan pemberitahuan status telah dikirim ke email
                        <strong>{{ $reqBooking->email }}</strong>.
                    </span>
                </div>
            </div>

            <div class="card border-0 rounded-4 shadow p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 border-bottom pb-3 mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--main-blue);">INVOICE PEMESANAN</h4>
                        <div class="text-muted small">3PIXLAB STUDIO • {{ $reqBooking->invoice }}</div>
                    </div>

                    @if ($reqBooking->booking && $reqBooking->booking->status === 'accepted')
                        <span class="badge bg-success rounded-pill px-3 py-2">Dikonfirmasi Admin</span>
                    @elseif ($reqBooking->booking && $reqBooking->booking->status === 'declined')
                        <span class="badge bg-danger rounded-pill px-3 py-2">Ditolak Admin</span>
                    @else
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                            <i class="bi bi-hourglass-split me-1"></i> Menunggu Konfirmasi Admin
                        </span>
                    @endif
                </div>

                @php
                    $hargaPaket = (int) ($reqBooking->package->price ?? 0);
                    $dpNominal = (int) $reqBooking->dp_nominal;
                    $sisaPelunasan = max(0, $hargaPaket - $dpNominal);
                @endphp

                <div class="row g-3 small mb-4">
                    <div class="col-sm-6">
                        <div class="text-muted">Nama Pemesan</div>
                        <div class="fw-bold">{{ $reqBooking->nama }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Email & No. Telepon</div>
                        <div class="fw-bold">{{ $reqBooking->email }} • {{ $reqBooking->no_telp }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Paket Dipilih</div>
                        <div class="fw-bold">{{ $reqBooking->package->package ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Jadwal Sesi Foto</div>
                        <div class="fw-bold">
                            {{ \Carbon\Carbon::parse($reqBooking->tanggal)->translatedFormat('d F Y') }}
                            ({{ \Carbon\Carbon::parse($reqBooking->waktu)->format('H:i') }} WIB)
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted">Lokasi Pemotretan</div>
                        <div class="fw-bold">{{ $reqBooking->alamat }}</div>
                    </div>
                </div>

                {{-- Rincian Biaya --}}
                <div class="bg-light rounded-3 p-3 mb-4 small">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Harga Paket</span>
                        <strong>Rp{{ number_format($hargaPaket, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>DP 30% (Bukti Transfer Terunggah)</span>
                        <strong class="text-success">Rp{{ number_format($dpNominal, 0, ',', '.') }}</strong>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Sisa Pelunasan (Saat Sesi)</span>
                        <strong style="color: var(--main-blue);">Rp{{ number_format($sisaPelunasan, 0, ',', '.') }}</strong>
                    </div>
                </div>

                {{-- Preview Bukti Transfer yang Diunggah --}}
                @if ($reqBooking->bukti_transfer)
                    <div class="mb-4 text-center">
                        <div class="small fw-bold text-muted mb-2">Bukti Transfer DP Terlampir</div>
                        <a href="{{ asset('img/' . $reqBooking->bukti_transfer) }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('img/' . $reqBooking->bukti_transfer) }}"
                                 alt="Bukti Transfer {{ $reqBooking->invoice }}"
                                 class="img-thumbnail rounded-3"
                                 style="max-height: 220px;">
                        </a>
                    </div>
                @endif

                <div class="alert alert-info small rounded-3 mb-4">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Tim admin 3PIXLAB akan segera memverifikasi bukti transfer DP Anda dan mengirimkan konfirmasi jadwal ke email dan WhatsApp Anda.
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-printer me-1"></i> Cetak Invoice
                    </button>
                    <a href="{{ route('booking.check', ['invoice' => $reqBooking->invoice]) }}" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-search me-1"></i> Check Status Invoice
                    </a>
                    <a href="{{ url('/') }}" class="btn text-white rounded-pill px-4" style="background-color: var(--main-pink);">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@include('parts.footer1')
@endsection