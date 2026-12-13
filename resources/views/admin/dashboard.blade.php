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

        .btn-lihat-request {
            background-color: #FFFFFF;
            color: var(--main-pink);
            border-radius: 10px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-lihat-request:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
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

        /* Kalender Summary di Dashboard */
        .dash-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
        }

        .dash-cal-day-name {
            font-size: 11px;
            font-weight: 700;
            color: var(--main-blue);
            padding-bottom: 4px;
        }

        .dash-cal-cell {
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dash-cal-dot {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: var(--main-blue);
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.15s;
        }

        .dash-cal-dot.status-penuh {
            background-color: #5B9BD5;
            color: #FFFFFF;
        }

        .dash-cal-dot.has-pending {
            background-color: var(--main-pink);
            color: #FFFFFF;
        }

        .dash-cal-dot.status-libur {
            background-color: #CBD5E1;
            color: #334155;
        }

        .dash-cal-dot.status-past {
            color: #CBD5E1;
        }

        .dash-cal-dot.selected-export {
            border-color: var(--main-dark);
            transform: scale(1.1);
        }

        .dash-cal-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #E2E8F0;
        }

        .btn-kelola-kalender {
            display: block;
            width: 100%;
            background-color: var(--main-blue);
            color: #FFFFFF;
            border-radius: 12px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            margin-top: 16px;
            transition: 0.2s;
        }

        .btn-kelola-kalender:hover {
            background-color: var(--main-pink);
            color: #FFFFFF;
        }

        .btn-export-gcal {
            display: block;
            width: 100%;
            background-color: #FFFFFF;
            color: var(--main-blue);
            border: 2px solid var(--main-blue);
            border-radius: 12px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
            transition: 0.2s;
        }

        .btn-export-gcal:hover {
            background-color: var(--main-blue);
            color: #FFFFFF;
        }

        /* Kartu Aksi Request per Tanggal (Sesuai Figma) */
        .req-action-btn {
            background-color: var(--main-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            padding: 6px 12px;
            transition: 0.2s;
        }

        .req-action-btn:hover {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        .req-action-btn.btn-decline:hover {
            background-color: #DC2626;
        }

        @media (max-width: 991.98px) {
            .dashboard-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }
    </style>

    <div class="dashboard-content flex-grow-1 p-4">

        @if (session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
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
                    <p class="mb-3">
                        Hari ini ada {{ $pendingCount ?? 0 }} request booking yang menunggu
                        respons. Ada {{ $activeBookingCount ?? 0 }} booking aktif yang perlu diselesaikan.
                    </p>
                    <a href="{{ route('admin.request.index') }}" class="btn-lihat-request">
                        Lihat Request
                    </a>
                </div>

                {{-- Request Terbaru --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="text-white fw-bold mb-0">Request Terbaru</h5>
                    <a href="{{ route('admin.request.index') }}" class="text-white small text-decoration-underline">
                        Kelola Semua Request
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-dashboard align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>Nama Klien</th>
                                <th>Paket</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentRequests ?? [] as $req)
                                <tr class="text-center">
                                    <td class="fw-semibold">{{ $req->nama }}</td>
                                    <td>
                                        <span class="badge rounded-pill px-3" style="background-color: var(--main-pink);">
                                            {{ $req->package->package ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($req->tanggal)->format('d/m/Y') }}
                                        ({{ \Carbon\Carbon::parse($req->waktu)->format('H:i') }})
                                    </td>
                                    <td>
                                        <span class="small">• Menunggu</span>
                                    </td>
                                    <td>
                                        @php
                                            $reqPayload = [
                                                'id_reqbook' => $req->id_reqbook,
                                                'invoice' => $req->invoice,
                                                'nama' => $req->nama,
                                                'email' => $req->email,
                                                'no_telp' => $req->no_telp,
                                                'alamat' => $req->alamat ?? '-',
                                                'tanggal_formatted' => \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y'),
                                                'waktu' => \Carbon\Carbon::parse($req->waktu)->format('H:i'),
                                                'dp_nominal' => number_format($req->dp_nominal, 0, ',', '.'),
                                                'package_name' => $req->package->package ?? '-',
                                            ];
                                        @endphp
                                        <button type="button"
                                            class="btn btn-sm btn-light rounded-pill px-3 fw-semibold"
                                            style="font-size: 11px; color: var(--main-blue);"
                                            data-req="{{ json_encode($reqPayload) }}"
                                            onclick="openRequestModal(JSON.parse(this.dataset.req))">
                                            Tampilkan Data
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3">
                                        Belum ada request menunggu
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            {{-- Kolom Kanan --}}
            <div class="col-lg-5">

                {{-- Kalender Summary --}}
                <div class="dashboard-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <button type="button" id="dashPrevMonth" class="btn btn-sm btn-light rounded-circle d-none">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span id="dashPrevSpacer" style="width: 30px;"></span>

                        <h5 class="fw-bold mb-0" id="dashCalMonthLabel">Memuat...</h5>

                        <button type="button" id="dashNextMonth" class="btn btn-sm btn-light rounded-circle">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>

                    <div class="dash-cal-grid mb-1">
                        <div class="dash-cal-day-name">Senin</div>
                        <div class="dash-cal-day-name">Selasa</div>
                        <div class="dash-cal-day-name">Rabu</div>
                        <div class="dash-cal-day-name">Kamis</div>
                        <div class="dash-cal-day-name">Jum'at</div>
                        <div class="dash-cal-day-name">Sabtu</div>
                        <div class="dash-cal-day-name">Minggu</div>
                    </div>

                    <div class="dash-cal-grid" id="dashCalGrid"></div>

                    {{-- Legenda Warna --}}
                    <div class="dash-cal-legend">
                        <div class="d-flex align-items-center gap-2">
                            <span style="width:12px;height:12px;border-radius:50%;background:#5B9BD5;display:inline-block;"></span>
                            <span>Booking diterima / Penuh</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span style="width:12px;height:12px;border-radius:50%;background:#E63F89;display:inline-block;"></span>
                            <span>Request menunggu</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span style="width:12px;height:12px;border-radius:50%;background:#CBD5E1;display:inline-block;"></span>
                            <span>Libur</span>
                        </div>
                    </div>

                    {{-- Tombol Kelola Kalender --}}
                    <a href="{{ route('admin.event.index') }}" class="btn-kelola-kalender">
                        <i class="bi bi-calendar-week me-1"></i> Kelola Kalender
                    </a>

                    {{-- Dropdown jika dalam 1 tanggal terdapat lebih dari 1 jadwal --}}
                    <select id="dashGcalSelect" class="form-select form-select-sm mt-2 d-none"></select>

                    {{-- Tombol Ekspor ke Google Calendar --}}
                    <a href="#" id="btnExportGcal" target="_blank" rel="noopener noreferrer" class="btn-export-gcal">
                        <i class="bi bi-calendar-plus me-1"></i> Ekspor ke Google Calendar
                    </a>

                    <div id="dashGcalInfo" class="text-center text-muted mt-2" style="font-size: 11px;">
                        Klik tanggal pada kalender untuk melihat request atau ekspor jadwal.
                    </div>
                </div>

                {{-- Kartu Request Klien pada Tanggal Terpilih (Sesuai Desain Figma) --}}
                <div class="dashboard-card mb-4" id="dashDateRequestsCard">
                    <h5 class="fw-bold mb-3" style="color: var(--main-pink);" id="dashReqCardHeader">
                        Pilih tanggal pada kalender
                    </h5>
                    <div id="dashReqCardBody">
                        <p class="small text-muted mb-0">Klik tanggal berwarna pink pada kalender untuk merespons request booking.</p>
                    </div>
                </div>

                {{-- Event Saya --}}
                <div class="dashboard-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Event Saya</h5>
                        <a href="{{ route('admin.event.index') }}" class="small text-decoration-none" style="color: var(--main-pink);">
                            Lihat Semua
                        </a>
                    </div>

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
                                @forelse ($upcomingEvents ?? [] as $index => $ev)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $ev->nama_event ?? ucfirst($ev->jenis_event) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($ev->tanggal)->format('d/m/Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($ev->waktu)->format('H.i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada event mendatang</td>
                                    </tr>
                                @endforelse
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
                                @forelse ($activeBookings ?? [] as $index => $bk)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $bk->reqBooking->nama ?? '-' }}</td>
                                        <td>{{ $bk->reqBooking ? \Carbon\Carbon::parse($bk->reqBooking->tanggal)->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            <a href="{{ url('/admin/booking') }}" class="btn-detail">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada booking aktif</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

{{-- Modal Tampilkan Data Request Booking --}}
<div class="modal fade" id="modalDetailRequest" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header text-white rounded-top-4" style="background-color: var(--main-blue);">
                <h5 class="modal-title fw-bold">Detail Request Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="color: var(--main-dark);">
                <table class="table table-sm table-borderless small mb-3">
                    <tr><td class="fw-bold" width="35%">No. Invoice</td><td id="mdlInvoice">-</td></tr>
                    <tr><td class="fw-bold">Nama Klien</td><td id="mdlNama">-</td></tr>
                    <tr><td class="fw-bold">Email</td><td id="mdlEmail">-</td></tr>
                    <tr><td class="fw-bold">No. Telepon</td><td id="mdlTelp">-</td></tr>
                    <tr><td class="fw-bold">Paket</td><td id="mdlPaket">-</td></tr>
                    <tr><td class="fw-bold">Jadwal Sesi</td><td id="mdlJadwal">-</td></tr>
                    <tr><td class="fw-bold">Lokasi Booking</td><td id="mdlAlamat">-</td></tr>
                    <tr><td class="fw-bold">Nominal DP</td><td class="fw-bold text-danger" id="mdlDp">-</td></tr>
                </table>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Catatan Respons Admin (Opsional untuk Accept)</label>
                    <textarea id="mdlResponseNote" class="form-control form-control-sm" rows="2" placeholder="Contoh: Jadwal dikonfirmasi..."></textarea>
                </div>

                <div class="d-flex gap-2">
                    <form id="mdlAcceptForm" method="POST" class="flex-fill">
                        @csrf
                        <input type="hidden" name="response" id="mdlAcceptNoteInput">
                        <button type="submit" class="btn btn-success w-100 rounded-3 fw-semibold" onclick="document.getElementById('mdlAcceptNoteInput').value = document.getElementById('mdlResponseNote').value;">
                            <i class="bi bi-check-circle me-1"></i> Accept Pesanan
                        </button>
                    </form>

                    <button type="button" id="mdlBtnOpenDecline" class="btn btn-danger flex-fill rounded-3 fw-semibold">
                        <i class="bi bi-x-circle me-1"></i> Decline
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tolak Request dari Dashboard --}}
<div class="modal fade" id="modalTolakDashboard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content rounded-4 border-0 p-4">
            <div class="d-flex justify-content-between align-items-start">
                <h4 class="fw-bold mb-1" style="color: var(--main-blue);">Tolak Request</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <p class="small text-muted mb-3" id="dashTolakSubtitle">Klien: -</p>

            <form id="dashFormTolak" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold" style="color: var(--main-blue);">Alasan Penolakan</label>
                    <textarea name="response" id="dashAlasanTolak" rows="4"
                        class="form-control border-0 rounded-3"
                        style="background-color: #E5E7EB;"
                        placeholder="Tuliskan alasan penolakan..." required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn rounded-pill px-5 fw-semibold"
                        style="border: 1.5px solid var(--main-blue); color: var(--main-blue);">
                        Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const csrfToken = '{{ csrf_token() }}';

function openDashTolakModal(idReqbook, nama, prefillReason = '') {
    document.getElementById('dashTolakSubtitle').textContent = `Klien: ${nama} (Wajib refund 100% DP)`;
    document.getElementById('dashAlasanTolak').value = prefillReason;
    document.getElementById('dashFormTolak').action = `/admin/request/${idReqbook}/decline`;

    const detailModalEl = document.getElementById('modalDetailRequest');
    const detailInstance = bootstrap.Modal.getInstance(detailModalEl);
    if (detailInstance) {
        detailInstance.hide();
    }

    const tolakModal = new bootstrap.Modal(document.getElementById('modalTolakDashboard'));
    tolakModal.show();
}

function openRequestModal(req) {
    document.getElementById('mdlInvoice').textContent = req.invoice;
    document.getElementById('mdlNama').textContent = req.nama;
    document.getElementById('mdlEmail').textContent = req.email;
    document.getElementById('mdlTelp').textContent = req.no_telp;
    document.getElementById('mdlPaket').textContent = req.package_name;
    document.getElementById('mdlJadwal').textContent = `${req.tanggal_formatted} pukul ${req.waktu} WIB`;
    document.getElementById('mdlAlamat').textContent = req.alamat;
    document.getElementById('mdlDp').textContent = `Rp${req.dp_nominal}`;
    document.getElementById('mdlResponseNote').value = '';

    document.getElementById('mdlAcceptForm').action = `/admin/request/${req.id_reqbook}/accept`;
    document.getElementById('mdlBtnOpenDecline').onclick = function () {
        const prefill = document.getElementById('mdlResponseNote').value;
        openDashTolakModal(req.id_reqbook, req.nama, prefill);
    };

    const modal = new bootstrap.Modal(document.getElementById('modalDetailRequest'));
    modal.show();
}

document.addEventListener('DOMContentLoaded', function () {
    let dashMonth = '{{ now()->format("Y-m") }}';
    let dashPrev = null;
    let dashNext = null;
    let dashDaysMap = {};
    let selectedDate = null;

    const grid = document.getElementById('dashCalGrid');
    const monthLabel = document.getElementById('dashCalMonthLabel');
    const btnPrev = document.getElementById('dashPrevMonth');
    const prevSpacer = document.getElementById('dashPrevSpacer');
    const btnNext = document.getElementById('dashNextMonth');
    const btnExportGcal = document.getElementById('btnExportGcal');
    const dashGcalSelect = document.getElementById('dashGcalSelect');
    const dashGcalInfo = document.getElementById('dashGcalInfo');
    const dashReqCardHeader = document.getElementById('dashReqCardHeader');
    const dashReqCardBody = document.getElementById('dashReqCardBody');

    function buildGcalUrl(item) {
        const params = new URLSearchParams({
            action: 'TEMPLATE',
            text: item.title,
            dates: item.dates,
            details: item.details,
            location: item.location
        });
        return `https://calendar.google.com/calendar/render?${params.toString()}`;
    }

    function renderDateRequestsCard(dateStr, pendingList) {
        if (!pendingList || pendingList.length === 0) {
            dashReqCardHeader.textContent = `${dateStr} • 0 klien`;
            dashReqCardBody.innerHTML = `<p class="small text-muted mb-0">Tidak ada request booking menunggu pada tanggal ini.</p>`;
            return;
        }

        dashReqCardHeader.textContent = `${dateStr} • ${pendingList.length} klien`;
        dashReqCardBody.innerHTML = pendingList.map((req, idx) => {
            const reqJson = JSON.stringify(req).replace(/'/g, "&#39;");
            const safeNama = String(req.nama).replace(/"/g, '&quot;');
            return `
                <div class="${idx > 0 ? 'pt-3 mt-3 border-top' : ''}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-bold" style="color: var(--main-dark);">${req.nama}</div>
                            <div class="small text-decoration-underline" style="color: var(--main-pink);">
                                ${req.package_name} • ${req.invoice} (${req.waktu} WIB)
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-2" style="background-color: var(--main-pink);">
                            Menunggu
                        </span>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button type="button" class="req-action-btn" onclick='openRequestModal(${reqJson})'>
                            Tampilkan Data
                        </button>

                        <form action="/admin/request/${req.id_reqbook}/accept" method="POST" class="d-inline">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="req-action-btn">Accept</button>
                        </form>

                        <button type="button"
                            class="req-action-btn btn-decline"
                            data-id="${req.id_reqbook}"
                            data-nama="${safeNama}"
                            onclick="openDashTolakModal(this.dataset.id, this.dataset.nama)">
                            Decline
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    function handleDateClick(dateStr) {
        selectedDate = dateStr;

        document.querySelectorAll('.dash-cal-dot').forEach(el => {
            el.classList.toggle('selected-export', el.dataset.date === dateStr);
        });

        const dayData = dashDaysMap[dateStr];

        // 1. Perbarui Kartu Request Booking per Tanggal
        renderDateRequestsCard(dateStr, dayData ? dayData.pending_requests : []);

        // 2. Perbarui Tombol Ekspor Google Calendar
        const schedules = dayData ? dayData.schedules : [];
        dashGcalSelect.innerHTML = '';

        if (schedules.length > 0) {
            if (schedules.length > 1) {
                dashGcalSelect.classList.remove('d-none');
                schedules.forEach((item, idx) => {
                    const opt = document.createElement('option');
                    opt.value = idx;
                    opt.textContent = `${item.time_label} — ${item.title}`;
                    dashGcalSelect.appendChild(opt);
                });
            } else {
                dashGcalSelect.classList.add('d-none');
            }

            btnExportGcal.href = buildGcalUrl(schedules[0]);
            dashGcalInfo.textContent = `Siap ekspor (${dateStr}): ${schedules[0].title} (${schedules[0].time_label})`;
        } else {
            dashGcalSelect.classList.add('d-none');
            const compactDate = dateStr.replace(/-/g, '');
            btnExportGcal.href = buildGcalUrl({
                title: 'Jadwal Studio 3PIXLAB',
                dates: `${compactDate}T100000/${compactDate}T120000`,
                details: 'Catatan jadwal studio 3PIXLAB',
                location: 'Studio 3PIXLAB'
            });
            dashGcalInfo.textContent = `Tidak ada jadwal diterima pada ${dateStr}.`;
        }
    }

    dashGcalSelect.addEventListener('change', function () {
        const dayData = dashDaysMap[selectedDate];
        const item = dayData?.schedules?.[this.value];
        if (item) {
            btnExportGcal.href = buildGcalUrl(item);
            dashGcalInfo.textContent = `Siap ekspor (${selectedDate}): ${item.title} (${item.time_label})`;
        }
    });

    function loadDashboardCalendar(month) {
        fetch(`{{ route('api.calendar') }}?month=${month}`)
            .then(res => res.json())
            .then(data => {
                dashMonth = data.month;
                dashPrev = data.prev_month;
                dashNext = data.next_month;
                dashDaysMap = data.days;

                monthLabel.textContent = data.month_label;

                btnPrev.classList.toggle('d-none', !data.can_prev);
                prevSpacer.classList.toggle('d-none', data.can_prev);
                btnNext.style.visibility = data.can_next ? 'visible' : 'hidden';

                grid.innerHTML = '';
                const [y, m] = data.month.split('-').map(Number);
                let offset = new Date(y, m - 1, 1).getDay() - 1;
                if (offset < 0) offset = 6;

                for (let i = 0; i < offset; i++) {
                    const emptyCell = document.createElement('div');
                    emptyCell.className = 'dash-cal-cell';
                    grid.appendChild(emptyCell);
                }

                let firstPendingDate = null;
                let firstScheduledDate = null;

                Object.values(data.days).forEach(d => {
                    const cell = document.createElement('div');
                    cell.className = 'dash-cal-cell';

                    const dot = document.createElement('span');
                    dot.className = 'dash-cal-dot';
                    dot.dataset.date = d.date;
                    dot.textContent = String(d.day).padStart(2, '0');

                    if (d.status === 'libur') {
                        dot.classList.add('status-libur');
                    } else if (d.status === 'penuh') {
                        dot.classList.add('status-penuh');
                    } else if (d.has_pending) {
                        dot.classList.add('has-pending');
                    } else if (d.status === 'past') {
                        dot.classList.add('status-past');
                    }

                    if (!firstPendingDate && d.has_pending) {
                        firstPendingDate = d.date;
                    }
                    if (!firstScheduledDate && d.schedules && d.schedules.length > 0) {
                        firstScheduledDate = d.date;
                    }

                    dot.addEventListener('click', () => handleDateClick(d.date));

                    cell.appendChild(dot);
                    grid.appendChild(cell);
                });

                const defaultDate = firstPendingDate || firstScheduledDate || Object.keys(data.days)[0];
                if (defaultDate) {
                    handleDateClick(defaultDate);
                }
            });
    }

    btnPrev.addEventListener('click', () => dashPrev && loadDashboardCalendar(dashPrev));
    btnNext.addEventListener('click', () => dashNext && loadDashboardCalendar(dashNext));

    loadDashboardCalendar(dashMonth);
});
</script>
@endsection