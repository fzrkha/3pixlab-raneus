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
            display: flex;
            flex-direction: column;
        }

        .booking-info p {
            font-size: 13px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .booking-info strong {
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
    </style>

    <div class="manage-content flex-grow-1 p-4">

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
                <h2 class="text-white fw-bold mb-1">Manajemen Booking</h2>
                <p class="text-white-50 small mb-0">Daftar pesanan diterima, jadwal sesi aktif, dan riwayat penyelesaian booking.</p>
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

        {{-- Search & Filter Tab Status --}}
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

            <div class="d-flex gap-2">
                <a href="{{ route('admin.booking.index', array_filter(['search' => request('search')])) }}"
                   class="filter-pill {{ !request('status_filter') ? 'active' : 'inactive' }}">
                    Semua
                </a>
                <a href="{{ route('admin.booking.index', array_filter(['status_filter' => 'ongoing', 'search' => request('search')])) }}"
                   class="filter-pill {{ request('status_filter') === 'ongoing' ? 'active' : 'inactive' }}">
                    Sedang Berjalan
                </a>
                <a href="{{ route('admin.booking.index', array_filter(['status_filter' => 'cleared', 'search' => request('search')])) }}"
                   class="filter-pill {{ request('status_filter') === 'cleared' ? 'active' : 'inactive' }}">
                    Selesai / Ditutup
                </a>
            </div>
        </div>

        {{-- Daftar Booking --}}
        <div class="row g-4">
            @forelse ($bookings as $booking)
                @php
                    $req = $booking->reqBooking;
                    $hargaPaket = (int) ($req->package->price ?? 0);
                    $dpNominal = (int) ($req->dp_nominal ?? 0);
                    $sisaPelunasan = max(0, $hargaPaket - $dpNominal);

                    $mapsUrl = ($req && $req->latitude && $req->longitude)
                        ? "https://www.google.com/maps?q={$req->latitude},{$req->longitude}"
                        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($req->alamat ?? '');
                @endphp

                <div class="col-xl-6 col-12">
                    <div class="booking-card">
                        {{-- Nama dan Status --}}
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

                        {{-- Informasi Booking --}}
                        <div class="booking-info">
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

                        @if ($booking->status1 === 'ongoing')
                            <hr class="mt-auto">

                            {{-- Tombol Aksi (Tanpa Tombol Manual WA) --}}
                            <div class="row g-2">
                                <div class="col-6">
                                    <button type="button"
                                        class="btn-cancel py-2"
                                        data-id="{{ $booking->id_booking }}"
                                        data-nama="{{ $req->nama }}"
                                        data-invoice="{{ $req->invoice }}"
                                        data-paket="{{ $req->package->package ?? '-' }}"
                                        data-tanggal="{{ $req ? \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') : '-' }}"
                                        data-waktu="{{ $req ? \Carbon\Carbon::parse($req->waktu)->format('H:i') : '-' }}"
                                        data-telp="{{ $req->no_telp ?? '' }}"
                                        data-dp="{{ $req->dp_nominal }}"
                                        onclick="openCancelBookingModal(this.dataset)">
                                        <i class="bi bi-x-circle"></i> Batalkan
                                    </button>
                                </div>

                                <div class="col-6">
                                    <button type="button"
                                        class="btn-finish py-2"
                                        data-id="{{ $booking->id_booking }}"
                                        data-nama="{{ $req->nama }}"
                                        data-invoice="{{ $req->invoice }}"
                                        onclick="openFinishBookingModal(this.dataset)">
                                        <i class="bi bi-check-circle"></i> Selesaikan
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="booking-card text-center py-5">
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

{{-- Modal Batalkan Booking --}}
<div class="modal fade" id="modalBatalkanBooking" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header text-white rounded-top-4" style="background-color: var(--main-dark);">
                <h5 class="modal-title fw-bold">Batalkan Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="color: var(--main-dark);">
                <p class="small mb-3">
                    Klien: <strong id="cancelKlienNama">-</strong> (<span id="cancelInvoice">-</span>)<br>
                    Total DP Terbayar: <strong id="cancelDpTotal">Rp0</strong>
                </p>

                <form id="formCancelBooking" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pihak yang Membatalkan</label>
                        <select name="pihak_pembatal" id="selectPihakPembatal" class="form-select form-select-sm" required>
                            <option value="klien">Klien Membatalkan (Refund 50% DP)</option>
                            <option value="studio">Studio Membatalkan (Refund 100% DP)</option>
                        </select>
                    </div>

                    <div class="p-3 rounded-3 mb-3 small" style="background-color: #FEF2F2; border-left: 4px solid #DC2626;">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Wajib Refund ke Klien:</span>
                            <strong class="text-danger" id="calcRefundKlien">Rp0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Pemasukan Studio (Laporan Gagal):</span>
                            <strong class="text-success" id="calcPemasukanStudio">Rp0</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alasan Pembatalan</label>
                        <textarea name="notes" id="cancelNotesInput" rows="3" class="form-control form-control-sm"
                            placeholder="Tuliskan alasan pembatalan pesanan..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-semibold">
                        Konfirmasi Pembatalan & Masuk Laporan Gagal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Selesaikan Booking --}}
<div class="modal fade" id="modalSelesaikanBooking" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header text-white rounded-top-4" style="background-color: var(--main-pink);">
                <h5 class="modal-title fw-bold">Selesaikan Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="color: var(--main-dark);">
                <p class="small mb-3">
                    Klien: <strong id="finishKlienNama">-</strong> (<span id="finishInvoice">-</span>)
                </p>

                <form id="formFinishBooking" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tautan / Nama Soft File Hasil Foto</label>
                        <input type="text" name="soft_file" class="form-control form-control-sm"
                            placeholder="Contoh: https://drive.google.com/...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan Transaksi (Opsional)</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm"
                            placeholder="Contoh: Pelunasan lunas via transfer/tunai..."></textarea>
                    </div>

                    <button type="submit" class="btn text-white w-100 rounded-pill fw-semibold" style="background-color: var(--main-pink);">
                        Selesaikan & Masuk Laporan Berhasil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let activeCancelItem = null;

function formatIdr(num) {
    return 'Rp' + Number(num).toLocaleString('id-ID');
}

function formatWaPhone(rawPhone) {
    let clean = String(rawPhone || '').replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) {
        clean = '62' + clean.substring(1);
    }
    return clean;
}

function getCalculatedRefund() {
    const dp = activeCancelItem ? (parseInt(activeCancelItem.dp, 10) || 0) : 0;
    const pihak = document.getElementById('selectPihakPembatal').value;

    if (pihak === 'klien') {
        const refund = Math.round(dp * 0.5);
        return { pihak, refund, pemasukan: dp - refund };
    }
    return { pihak, refund: dp, pemasukan: 0 };
}

function recalculateCancelRefund() {
    const calc = getCalculatedRefund();
    document.getElementById('calcRefundKlien').textContent = formatIdr(calc.refund);
    document.getElementById('calcPemasukanStudio').textContent = formatIdr(calc.pemasukan);
}

function openCancelBookingModal(data) {
    activeCancelItem = data;
    document.getElementById('cancelKlienNama').textContent = data.nama;
    document.getElementById('cancelInvoice').textContent = data.invoice;
    document.getElementById('cancelDpTotal').textContent = formatIdr(data.dp);
    document.getElementById('cancelNotesInput').value = '';
    document.getElementById('selectPihakPembatal').value = 'klien';
    document.getElementById('formCancelBooking').action = `/admin/booking/${data.id}/cancel`;

    recalculateCancelRefund();
    new bootstrap.Modal(document.getElementById('modalBatalkanBooking')).show();
}

function openFinishBookingModal(data) {
    document.getElementById('finishKlienNama').textContent = data.nama;
    document.getElementById('finishInvoice').textContent = data.invoice;
    document.getElementById('formFinishBooking').action = `/admin/booking/${data.id}/finish`;

    new bootstrap.Modal(document.getElementById('modalSelesaikanBooking')).show();
}

document.getElementById('selectPihakPembatal').addEventListener('change', recalculateCancelRefund);

// Saat klik Konfirmasi Pembatalan -> langsung buka wa.me & submit form (kirim email otomatis)
document.getElementById('formCancelBooking').addEventListener('submit', function (e) {
    const alasan = document.getElementById('cancelNotesInput').value.trim();
    if (!alasan) {
        e.preventDefault();
        return;
    }

    if (activeCancelItem) {
        const waPhone = formatWaPhone(activeCancelItem.telp);
        if (waPhone) {
            const calc = getCalculatedRefund();
            const ketRefund = calc.pihak === 'klien'
                ? `Pembatalan atas permintaan klien — *Refund 50% DP* sebesar *${formatIdr(calc.refund)}*`
                : `Pembatalan dari pihak studio — *Refund 100% DP* sebesar *${formatIdr(calc.refund)}*`;

            const waText =
                `Halo *${activeCancelItem.nama}*, kami informasikan bahwa jadwal booking sesi foto Anda di *3PIXLAB* telah *DIBATALKAN*.\n\n` +
                `*No. Invoice:* ${activeCancelItem.invoice}\n` +
                `*Paket:* ${activeCancelItem.paket}\n` +
                `*Jadwal Semula:* ${activeCancelItem.tanggal} pukul ${activeCancelItem.waktu} WIB\n` +
                `*Alasan Pembatalan:* ${alasan}\n` +
                `*Ketentuan Refund:* ${ketRefund}\n\n` +
                `Tim admin kami akan segera memproses pengembalian dana Anda. Terima kasih.`;

            window.open(`https://wa.me/${waPhone}?text=${encodeURIComponent(waText)}`, '_blank', 'noopener,noreferrer');
        }
    }
});
</script>
@endsection