@extends('layouts.app')
@section('title', 'Check Invoice Booking')
@section('content')

@include('parts.navbar')
@include('parts.wa-contact')

<style>
    body {
        background-color: var(--main-blue);
    }

    .check-banner {
        background-color: var(--main-pink, #E63F89);
        color: #FFFFFF;
        padding: 42px 20px;
        text-align: center;
    }

    .check-banner h1 {
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .check-search-card {
        background-color: var(--main-dark, #25336B);
        border-radius: 20px;
        padding: 28px;
        color: #FFFFFF;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18);
    }

    .invoice-detail-card {
        background-color: #FFFFFF;
        border-radius: 22px;
        padding: 32px;
        color: var(--main-dark, #25336B);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 700;
    }

    .status-menunggu {
        background-color: #FEF3C7;
        color: #92400E;
    }

    .status-ditolak {
        background-color: #FEE2E2;
        color: #991B1B;
    }

    .status-berjalan {
        background-color: #DCFCE7;
        color: #166534;
    }

    .status-dibatalkan {
        background-color: #E2E8F0;
        color: #1E293B;
    }

    .status-selesai {
        background-color: #DBEAFE;
        color: #1E40AF;
    }

    .btn-cari-invoice {
        background-color: var(--main-pink, #E63F89);
        color: #FFFFFF;
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-weight: 700;
        transition: 0.2s;
    }

    .btn-cari-invoice:hover {
        background-color: #c52d70;
        color: #FFFFFF;
    }
</style>

<div class="check-banner">
    <h1>CHECK INVOICE</h1>
    <p class="mb-0 small">Masukkan kode invoice pemesanan Anda untuk melihat detail jadwal, status verifikasi, atau mengajukan pembatalan.</p>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            {{-- Form Pencarian Kode Invoice --}}
            <div class="check-search-card mb-4">
                <form action="{{ route('booking.check') }}" method="GET">
                    <label for="inputInvoiceSearch" class="form-label fw-bold small mb-2">
                        Kode Invoice Pemesanan
                    </label>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <input type="text"
                               name="invoice"
                               id="inputInvoiceSearch"
                               class="form-control form-control-lg rounded-3 text-uppercase"
                               placeholder="Contoh: INV-20261220-ABCD"
                               value="{{ $invoiceQuery }}"
                               required>
                        <button type="submit" class="btn-cari-invoice">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- Alert Notifikasi Berhasil Kirim Pembatalan --}}
            @if (session('cancel_submitted'))
                <div class="alert alert-success rounded-4 d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-check-circle-fill fs-4 mt-1"></i>
                    <div>
                        <strong>Permintaan Pembatalan Terkirim!</strong><br>
                        <span class="small">{{ session('cancel_submitted') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Hasil Pencarian Tidak Ditemukan --}}
            @if ($notFound)
                <div class="invoice-detail-card text-center py-5">
                    <i class="bi bi-file-earmark-x fs-1 text-danger"></i>
                    <h5 class="fw-bold mt-3 mb-1">Invoice Tidak Ditemukan</h5>
                    <p class="text-muted small mb-0">
                        Kode invoice <strong>{{ $invoiceQuery }}</strong> tidak terdaftar di sistem kami. Periksa kembali penulisan kode invoice pada email Anda.
                    </p>
                </div>
            @endif

            {{-- Hasil Detail Booking & Status --}}
            @if ($reqBooking)
                @php
                    $hargaPaket = (int) ($reqBooking->package->price ?? 0);
                    $dpNominal = (int) $reqBooking->dp_nominal;
                    $sisaPelunasan = max(0, $hargaPaket - $dpNominal);
                    $booking = $reqBooking->booking;
                    $laporan = $booking?->laporanTransaksi;
                @endphp

                <div class="invoice-detail-card">
                    {{-- Header Invoice & Badge Status --}}
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 border-bottom pb-3 mb-4">
                        <div>
                            <div class="text-muted small">Nomor Invoice</div>
                            <h4 class="fw-bold mb-0" style="color: var(--main-blue);">{{ $reqBooking->invoice }}</h4>
                        </div>

                        <div>
                            @if ($bookingStatusKey === 'menunggu_verifikasi')
                                <span class="status-pill status-menunggu">
                                    <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi Admin
                                </span>
                            @elseif ($bookingStatusKey === 'ditolak')
                                <span class="status-pill status-ditolak">
                                    <i class="bi bi-x-circle-fill"></i> Status Ditolak
                                </span>
                            @elseif ($bookingStatusKey === 'diterima_berjalan')
                                <span class="status-pill status-berjalan">
                                    <i class="bi bi-camera-fill"></i> Status Diterima - Berjalan
                                </span>
                            @elseif ($bookingStatusKey === 'dibatalkan')
                                <span class="status-pill status-dibatalkan">
                                    <i class="bi bi-slash-circle-fill"></i> Status Dibatalkan
                                </span>
                            @elseif ($bookingStatusKey === 'selesai')
                                <span class="status-pill status-selesai">
                                    <i class="bi bi-patch-check-fill"></i> Status Selesai
                                </span>
                            @else
                                <span class="status-pill status-menunggu">
                                    <i class="bi bi-wallet2"></i> Menunggu Pembayaran DP
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Detail Data Pemesan & Jadwal --}}
                    <div class="row g-3 small mb-4">
                        <div class="col-sm-6">
                            <div class="text-muted">Nama Pemesan</div>
                            <div class="fw-bold">{{ $reqBooking->nama }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Email & No. WhatsApp</div>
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

                    {{-- Rincian Pembayaran --}}
                    <div class="bg-light rounded-3 p-3 mb-4 small">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Harga Paket</span>
                            <strong>Rp{{ number_format($hargaPaket, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>DP 30% {{ $reqBooking->paid_at ? '(Terbayar)' : '(Belum Dibayar)' }}</span>
                            <strong class="{{ $reqBooking->paid_at ? 'text-success' : 'text-danger' }}">
                                Rp{{ number_format($dpNominal, 0, ',', '.') }}
                            </strong>
                        </div>
                        <hr class="my-2">
                        @if ($bookingStatusKey === 'selesai')
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Status Pembayaran</span>
                                <span class="badge bg-success rounded-pill px-3 py-1">100% Lunas (Rp{{ number_format($hargaPaket, 0, ',', '.') }})</span>
                            </div>
                        @else
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Sisa Pelunasan</span>
                                <strong style="color: var(--main-blue);">Rp{{ number_format($sisaPelunasan, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                    </div>

                    {{-- Keterangan Khusus Berdasarkan Status --}}
                    @if ($bookingStatusKey === 'menunggu_verifikasi')
                        <div class="alert alert-warning small rounded-3 mb-4">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Bukti transfer DP Anda sedang menunggu verifikasi dari admin studio. Jika Anda ingin membatalkan pengajuan ini, dana DP akan dikembalikan <strong>100%</strong>.
                        </div>
                    @elseif ($bookingStatusKey === 'ditolak')
                        <div class="alert alert-danger small rounded-3 mb-4">
                            <strong>Alasan Penolakan:</strong><br>
                            {{ $booking->response ?? '-' }}<br><br>
                            <span>Anda berhak mendapatkan pengembalian dana (<strong>Refund 100% DP</strong> sebesar <strong>Rp{{ number_format($dpNominal, 0, ',', '.') }}</strong>). Silakan kirimkan nomor rekening, nomor e-wallet, atau QR e-wallet Anda ke WhatsApp admin jika belum mengirimkannya.</span>
                        </div>
                    @elseif ($bookingStatusKey === 'diterima_berjalan')
                        <div class="alert alert-success small rounded-3 mb-4">
                            <strong>Catatan Konfirmasi Admin:</strong><br>
                            {{ $booking->response ?? 'Jadwal sesi foto Anda telah dikonfirmasi.' }}
                        </div>
                    @elseif ($bookingStatusKey === 'dibatalkan')
                        <div class="alert alert-secondary small rounded-3 mb-4">
                            <strong>Keterangan Pembatalan:</strong><br>
                            {{ $laporan->notes ?? 'Pesanan telah dibatalkan.' }}
                        </div>
                    @elseif ($bookingStatusKey === 'selesai')
                        @php
                            $rawNotes = $laporan?->notes ?? '';
                            $adminNoteOnly = $rawNotes;
                            if (str_starts_with($rawNotes, 'Pembayaran 100% Lunas') && str_contains($rawNotes, ' — ')) {
                                $adminNoteOnly = explode(' — ', $rawNotes, 2)[1];
                            }
                        @endphp
                        <div class="alert alert-primary small rounded-3 mb-4">
                            <strong>Sesi Foto Selesai & Pembayaran 100% Lunas.</strong><br>
                            @if (!empty($laporan?->soft_file))
                                <div class="mt-2">
                                    <strong>Tautan / Soft File Hasil Foto:</strong>
                                    @if (filter_var($laporan->soft_file, FILTER_VALIDATE_URL))
                                        <a href="{{ $laporan->soft_file }}" target="_blank" rel="noopener noreferrer" class="fw-bold">
                                            {{ $laporan->soft_file }}
                                        </a>
                                    @else
                                        <span>{{ $laporan->soft_file }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-2">
                                <strong>Catatan Admin:</strong>
                                <span style="white-space: pre-line;">{{ !empty($adminNoteOnly) ? $adminNoteOnly : '-' }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Aksi Sesuai Status --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        @if ($reqBooking->paid_at)
                            <a href="{{ route('booking.invoice', ['invoice' => $reqBooking->invoice]) }}"
                               class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-receipt me-1"></i> Lihat Halaman Invoice
                            </a>
                        @else
                            <a href="{{ route('booking.payment', ['invoice' => $reqBooking->invoice]) }}"
                               class="btn text-white rounded-pill px-4"
                               style="background-color: var(--main-pink);">
                                <i class="bi bi-qr-code me-1"></i> Lanjutkan Pembayaran DP
                            </a>
                        @endif

                        @if ($bookingStatusKey === 'menunggu_verifikasi')
                            <button type="button"
                                    class="btn btn-danger rounded-pill px-4 fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCustomerCancel">
                                <i class="bi bi-x-circle me-1"></i> Batal Request Verifikasi
                            </button>
                        @elseif ($bookingStatusKey === 'diterima_berjalan')
                            <button type="button"
                                    class="btn btn-dark rounded-pill px-4 fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCustomerCancel">
                                <i class="bi bi-x-circle me-1"></i> Batal Booking Berjalan
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Modal Konfirmasi Pembatalan dari Pelanggan --}}
                @if (in_array($bookingStatusKey, ['menunggu_verifikasi', 'diterima_berjalan'], true))
                    @php
                        $isReqCancel = $bookingStatusKey === 'menunggu_verifikasi';
                        $jadwalWa = \Carbon\Carbon::parse($reqBooking->tanggal)->format('d-m-Y') . ' pukul ' . \Carbon\Carbon::parse($reqBooking->waktu)->format('H:i') . ' WIB';
                        $dpWa = 'Rp' . number_format($dpNominal, 0, ',', '.');
                    @endphp
                    <div class="modal fade" id="modalCustomerCancel" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0">
                                <div class="modal-header text-white rounded-top-4" style="background-color: {{ $isReqCancel ? '#DC2626' : '#1E293B' }};">
                                    <h5 class="modal-title fw-bold">
                                        {{ $isReqCancel ? 'Batal Request Verifikasi' : 'Batal Booking yang Sedang Berjalan' }}
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('booking.check.cancel') }}" method="POST" id="formCustomerCancel">
                                    @csrf
                                    <input type="hidden" name="invoice" value="{{ $reqBooking->invoice }}">

                                    <div class="modal-body p-4" style="color: var(--main-dark);">
                                        <p class="small mb-3">
                                            No. Invoice: <strong>{{ $reqBooking->invoice }}</strong><br>
                                            DP Terbayar (30%): <strong>Rp{{ number_format($dpNominal, 0, ',', '.') }}</strong>
                                        </p>

                                        @if ($isReqCancel)
                                            <div class="alert alert-success small rounded-3 mb-3">
                                                <i class="bi bi-shield-check me-1"></i>
                                                <strong>Kebijakan Refund:</strong> Karena pesanan masih dalam tahap menunggu verifikasi admin, dana DP Anda akan dikembalikan <strong>100% (Rp{{ number_format($dpNominal, 0, ',', '.') }})</strong>.
                                            </div>
                                        @else
                                            <div class="alert alert-danger small rounded-3 mb-3">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                <strong>Perhatian Kebijakan Pembatalan:</strong> Pembatalan booking yang sedang berjalan dari pihak pelanggan berarti <strong>dana DP tidak dikembalikan (hangus)</strong>.
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label for="customerCancelReason" class="form-label small fw-bold">
                                                Alasan Pembatalan <span class="text-danger">*</span>
                                            </label>
                                            <textarea name="alasan_pembatalan"
                                                      id="customerCancelReason"
                                                      rows="4"
                                                      class="form-control"
                                                      placeholder="Tuliskan alasan pembatalan pesanan Anda secara jelas..."
                                                      required></textarea>
                                        </div>

                                        <p class="text-muted mb-0" style="font-size: 12px;">
                                            Setelah menekan tombol konfirmasi, sistem akan mengirim notifikasi email otomatis ke admin dan membuka WhatsApp admin untuk konfirmasi pembatalan Anda.
                                        </p>
                                    </div>

                                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                                            Konfirmasi Pembatalan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                        document.getElementById('formCustomerCancel').addEventListener('submit', function (e) {
                            const alasan = document.getElementById('customerCancelReason').value.trim();
                            if (!alasan) {
                                e.preventDefault();
                                return;
                            }

                            const isReqCancel = {{ Js::from($isReqCancel) }};
                            const adminWa = {{ Js::from($adminWaNumber) }};
                            const invoice = {{ Js::from($reqBooking->invoice) }};
                            const nama = {{ Js::from($reqBooking->nama) }};
                            const paket = {{ Js::from($reqBooking->package->package ?? '-') }};
                            const jadwal = {{ Js::from($jadwalWa) }};
                            const dpText = {{ Js::from($dpWa) }};

                            const jenisBatal = isReqCancel
                                ? 'Pembatalan Request Verifikasi'
                                : 'Pembatalan Booking yang Sedang Berjalan';

                            const infoRefund = isReqCancel
                                ? `Refund 100% DP (${dpText}) — Mohon info untuk pengiriman nomor rekening / e-wallet / QR e-wallet refund.`
                                : `Dana DP (${dpText}) tidak dikembalikan sesuai kebijakan pembatalan booking berjalan oleh pelanggan.`;

                            const waText =
                                `Halo Admin *3PIXLAB*, saya ingin mengajukan *${jenisBatal}* untuk pesanan berikut:\n\n` +
                                `*No. Invoice:* ${invoice}\n` +
                                `*Nama Pemesan:* ${nama}\n` +
                                `*Paket:* ${paket}\n` +
                                `*Jadwal Sesi:* ${jadwal}\n` +
                                `*Alasan Pembatalan:* ${alasan}\n` +
                                `*Ketentuan Refund:* ${infoRefund}\n\n` +
                                `Mohon bantuannya untuk memproses pembatalan pada halaman admin. Terima kasih.`;

                            window.open(`https://wa.me/${adminWa}?text=${encodeURIComponent(waText)}`, '_blank', 'noopener,noreferrer');
                        });
                    </script>
                @endif
            @endif

        </div>
    </div>
</div>

@include('parts.footer1')
@endsection