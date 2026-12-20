@extends('layouts.app')
@section('title', 'Pembayaran DP QRIS')
@section('content')

@include('parts.navbar')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 rounded-4 shadow p-4">

                <div class="text-center mb-3">
                    <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: var(--main-pink);">
                        Pembayaran DP 50% via QRIS Dinamis
                    </span>
                    <h4 class="fw-bold mb-1" style="color: var(--main-blue);">Selesaikan Pembayaran DP</h4>
                    <p class="text-muted small mb-0">
                        Scan kode QRIS di bawah ini menggunakan e-wallet atau mobile banking Anda. Nominal DP sudah otomatis terisi.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Ringkasan Tagihan --}}
                <div class="bg-light rounded-3 p-3 mb-4 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">No. Invoice:</span>
                        <strong>{{ $reqBooking->invoice }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Pemesan:</span>
                        <strong>{{ $reqBooking->nama }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Paket & Jadwal:</span>
                        <strong>{{ $reqBooking->package->package ?? '-' }} ({{ \Carbon\Carbon::parse($reqBooking->tanggal)->format('d/m/Y') }}, {{ \Carbon\Carbon::parse($reqBooking->waktu)->format('H:i') }} WIB)</strong>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total DP Harus Dibayar:</span>
                        <span class="fs-5 fw-bold text-danger">Rp{{ number_format($reqBooking->dp_nominal, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- QRIS Dinamis Box --}}
                <div class="text-center border rounded-4 p-4 mb-4" style="background-color: #F8FAFC;">
                    @if ($dynamicQris)
                        <div class="fw-bold small mb-1" style="color: var(--main-blue);">
                            {{ $paymentSetting->merchant_name ?? '3PIXLAB STUDIO' }}
                        </div>
                        <div class="text-muted mb-3" style="font-size: 11px;">
                            {{ $paymentSetting->merchant_city ?? 'INDONESIA' }} • QRIS DINAMIS
                        </div>

                        <div class="d-inline-block bg-white p-3 rounded-3 shadow-sm mb-3">
                            <canvas id="dynamicQrisCanvas"></canvas>
                        </div>

                        <div>
                            <button type="button" id="btnDownloadQris" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-download me-1"></i> Unduh Gambar QRIS
                            </button>
                        </div>
                    @else
                        <div class="alert alert-warning small mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            {{ $qrisError ?? 'Kode QRIS belum tersedia. Hubungi admin studio.' }}
                        </div>
                    @endif
                </div>

                {{-- Form Unggah Bukti Transfer --}}
                <form action="{{ route('booking.payment.confirm', ['invoice' => $reqBooking->invoice]) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      id="formPaymentConfirm">
                    @csrf

                    <div class="mb-3">
                        <label for="buktiTransferInput" class="form-label fw-bold small" style="color: var(--main-blue);">
                            Unggah Tangkapan Layar Bukti Transfer <span class="text-danger">*</span>
                        </label>
                        <input type="file"
                               name="bukti_transfer"
                               id="buktiTransferInput"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp"
                               required>
                        <div class="form-text small">
                            Format: JPG, PNG, atau WEBP (Maks. 5 MB). Tombol <strong>Sudah Bayar</strong> aktif setelah bukti diunggah.
                        </div>
                    </div>

                    {{-- Preview Bukti Transfer --}}
                    <div id="proofPreviewWrapper" class="text-center mb-3 d-none">
                        <div class="border rounded-3 p-2 bg-light">
                            <img id="proofPreviewImg" src="" alt="Preview Bukti Transfer" class="img-fluid rounded-2" style="max-height: 220px;">
                            <div class="small text-success fw-semibold mt-1">
                                <i class="bi bi-check-circle-fill"></i> Bukti transfer siap dikirim
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            id="btnSudahBayar"
                            class="btn text-white w-100 rounded-pill py-2 fw-bold"
                            style="background-color: var(--main-pink);"
                            disabled>
                        <i class="bi bi-check2-circle me-1"></i> Sudah Bayar
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

@if ($dynamicQris)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('dynamicQrisCanvas');
            const qr = new QRious({
                element: canvas,
                value: @json($dynamicQris),
                size: 240,
                level: 'M'
            });

            document.getElementById('btnDownloadQris').addEventListener('click', function () {
                const link = document.createElement('a');
                link.download = 'QRIS-DP-{{ $reqBooking->invoice }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        });
    </script>
@endif

<script>
    const buktiInput = document.getElementById('buktiTransferInput');
    const btnSudahBayar = document.getElementById('btnSudahBayar');
    const previewWrapper = document.getElementById('proofPreviewWrapper');
    const previewImg = document.getElementById('proofPreviewImg');

    buktiInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            btnSudahBayar.disabled = true;
            previewWrapper.classList.add('d-none');
            previewImg.src = '';
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file harus JPG, PNG, atau WEBP.');
            this.value = '';
            btnSudahBayar.disabled = true;
            previewWrapper.classList.add('d-none');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 5 MB.');
            this.value = '';
            btnSudahBayar.disabled = true;
            previewWrapper.classList.add('d-none');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewWrapper.classList.remove('d-none');
            btnSudahBayar.disabled = false;
        };
        reader.readAsDataURL(file);
    });
</script>

@include('parts.footer1')
@endsection