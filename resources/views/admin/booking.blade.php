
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

                       <hr>

                        {{-- Tombol Aksi --}}
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button"
                                    class="btn-cancel"
                                    data-id="{{ $booking->id_booking }}"
                                    data-nama="{{ $booking->reqBooking->nama }}"
                                    data-invoice="{{ $booking->reqBooking->invoice }}"
                                    data-dp="{{ $booking->reqBooking->dp_nominal }}"
                                    onclick="openCancelBookingModal(this.dataset)">
                                    <i class="bi bi-x-circle"></i> Batalkan
                                </button>
                            </div>

                            <div class="col-6">
                                <button type="button"
                                    class="btn-finish"
                                    data-id="{{ $booking->id_booking }}"
                                    data-nama="{{ $booking->reqBooking->nama }}"
                                    data-invoice="{{ $booking->reqBooking->invoice }}"
                                    onclick="openFinishBookingModal(this.dataset)">
                                    <i class="bi bi-check-circle"></i> Selesaikan
                                </button>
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

{{-- Modal Batalkan Booking (Hitung Otomatis Refund 50% Klien vs 100% Studio) --}}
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

                    {{-- Ringkasan Perhitungan Refund & Pemasukan Studio --}}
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
let activeCancelDp = 0;

function formatIdr(num) {
    return 'Rp' + Number(num).toLocaleString('id-ID');
}

function recalculateCancelRefund() {
    const pihak = document.getElementById('selectPihakPembatal').value;
    let refund = 0;
    let pemasukan = 0;

    if (pihak === 'klien') {
        refund = Math.round(activeCancelDp * 0.5);
        pemasukan = activeCancelDp - refund;
    } else {
        refund = activeCancelDp;
        pemasukan = 0;
    }

    document.getElementById('calcRefundKlien').textContent = formatIdr(refund);
    document.getElementById('calcPemasukanStudio').textContent = formatIdr(pemasukan);
}

function openCancelBookingModal(data) {
    activeCancelDp = parseInt(data.dp, 10) || 0;
    document.getElementById('cancelKlienNama').textContent = data.nama;
    document.getElementById('cancelInvoice').textContent = data.invoice;
    document.getElementById('cancelDpTotal').textContent = formatIdr(activeCancelDp);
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
</script>
@endsection
