@extends('layouts.app')
@section('title', 'Pesanan Ditolak')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .denied-content {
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

        .denied-status {
            display: inline-block;
            background-color: #DC2626;
            color: #FFFFFF;
            border-radius: 20px;
            padding: 5px 12px;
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
            .denied-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }
    </style>

    <div class="denied-content flex-grow-1 p-4">

        {{-- Alert Status AJAX (WA & Email Refund) --}}
        <div id="refundAjaxAlert" class="alert d-none rounded-3" role="alert"></div>

        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div>
                <h2 class="text-white fw-bold mb-1">Pesanan Ditolak</h2>
                <p class="text-white-50 small mb-0">Daftar request yang ditolak — wajib pengembalian 100% uang DP kepada klien.</p>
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
        <div class="d-flex align-items-center gap-3 mb-4">
            <form action="{{ url()->current() }}" method="GET" class="d-flex gap-2 flex-grow-1" style="max-width: 520px;">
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

        {{-- Daftar Kartu Pesanan Ditolak --}}
        <div class="row g-4">
            @forelse ($declinedBookings as $booking)
                @php
                    $req = $booking->reqBooking;
                    $alreadyNotified = str_contains((string) $booking->response, '[Notifikasi Refund WA & Email dikirim');
                    $alasanBersih = preg_replace('/\s*\[Notifikasi Refund.*?\]$/', '', $booking->response ?? '');

                    // Format nomor telepon ke format internasional WhatsApp (62...)
                    $waNumber = preg_replace('/[^0-9]/', '', $req->no_telp ?? '');
                    if (str_starts_with($waNumber, '0')) {
                        $waNumber = '62' . substr($waNumber, 1);
                    }
                    $waText = urlencode(
                        "Halo {$req->nama}, mohon maaf permintaan booking 3PIXLAB ({$req->invoice}) pada tanggal " .
                        \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') .
                        " tidak dapat kami terima dengan alasan: \"{$alasanBersih}\". " .
                        "Kami akan segera memproses pengembalian (refund) 100% DP sebesar Rp" .
                        number_format($req->dp_nominal, 0, ',', '.') . ". Mohon kirimkan nomor rekening/e-wallet tujuan refund."
                    );
                    $waUrl = "https://wa.me/{$waNumber}?text={$waText}";
                @endphp

                <div class="col-xl-6 col-12">
                    <div class="denied-card">
                        {{-- Header Kartu --}}
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $req->nama ?? '-' }}</h5>
                                <small class="text-muted">Invoice: {{ $req->invoice ?? '-' }}</small>
                            </div>
                            <div class="d-flex flex-column align-items-end gap-1">
                                <span class="denied-status">Ditolak</span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill {{ $alreadyNotified ? '' : 'd-none' }}"
                                      id="notifiedBadge-{{ $booking->id_booking }}"
                                      style="font-size: 10px;">
                                    <i class="bi bi-check2-all"></i> WA & Email Terkirim
                                </span>
                            </div>
                        </div>

                        {{-- Informasi Detail --}}
                        <div class="denied-info">
                            <p><strong>Paket:</strong> {{ $req->package->package ?? '-' }}</p>
                            <p><strong>Email:</strong> {{ $req->email ?? '-' }}</p>
                            <p><strong>No. Telepon:</strong> {{ $req->no_telp ?? '-' }}</p>
                            <p><strong>Lokasi:</strong> {{ $req->alamat ?? '-' }}</p>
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
                                {!! nl2br(e($booking->response)) !!}
                            </div>
                        </div>

                        <hr class="mt-auto">

                        {{-- Tombol Aksi (1 Klik Kirim WA & Email) --}}
                        <div class="row g-2">
                            <div class="col-8">
                                <button type="button"
                                    class="btn btn-success btn-sm w-100 rounded-pill fw-semibold"
                                    data-booking-id="{{ $booking->id_booking }}"
                                    data-wa-url="{{ $waUrl }}"
                                    data-email-endpoint="{{ route('admin.declined.send-refund', $booking->id_booking) }}"
                                    onclick="sendRefundWaAndEmail(this)">
                                    <i class="bi bi-whatsapp me-1"></i>
                                    <i class="bi bi-envelope-fill me-1"></i>
                                    <span>{{ $alreadyNotified ? 'Kirim Ulang (WA & Email)' : 'Kirim Refund (WA & Email)' }}</span>
                                </button>
                            </div>
                            <div class="col-4">
                                <form action="{{ route('admin.declined.destroy', $booking->id_booking) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus permanen riwayat pesanan ditolak dari {{ $req->nama ?? 'klien' }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill fw-semibold">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="denied-card text-center py-5">
                        <i class="bi bi-slash-circle fs-1"></i>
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

<script>
const refundCsrfToken = '{{ csrf_token() }}';

function showRefundAlert(type, text) {
    const alertBox = document.getElementById('refundAjaxAlert');
    alertBox.className = `alert alert-${type} rounded-3`;
    alertBox.textContent = text;
    alertBox.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function sendRefundWaAndEmail(btn) {
    const bookingId = btn.dataset.bookingId;
    const waUrl = btn.dataset.waUrl;
    const emailEndpoint = btn.dataset.emailEndpoint;
    const labelSpan = btn.querySelector('span');
    const originalText = labelSpan.textContent;

    // 1. Buka WhatsApp langsung pada event klik agar tidak diblokir pop-up blocker
    window.open(waUrl, '_blank', 'noopener,noreferrer');

    // 2. Kirim Email otomatis di latar belakang melalui Laravel Mail
    btn.disabled = true;
    labelSpan.textContent = 'Mengirim Email...';

    fetch(emailEndpoint, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': refundCsrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json().then(data => ({ ok: res.ok, data })))
    .then(({ ok, data }) => {
        btn.disabled = false;

        if (ok && data.success) {
            showRefundAlert('success', data.message);
            labelSpan.textContent = 'Kirim Ulang (WA & Email)';
            const badge = document.getElementById(`notifiedBadge-${bookingId}`);
            if (badge) badge.classList.remove('d-none');
        } else {
            showRefundAlert('warning', data.message || 'Gagal mengirim email refund.');
            labelSpan.textContent = originalText;
        }
    })
    .catch(() => {
        btn.disabled = false;
        labelSpan.textContent = originalText;
        showRefundAlert('danger', 'Terjadi kesalahan jaringan saat mengirim email refund.');
    });
}
</script>

@endsection