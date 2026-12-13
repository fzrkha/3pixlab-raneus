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
                    <p class="mb-0">
                        Hari ini ada {{ $pendingCount ?? 0 }} request booking yang menunggu
                        respons. Ada {{ $activeBookingCount ?? 0 }} booking aktif yang perlu diselesaikan.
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
                            @forelse ($recentRequests ?? [] as $req)
                                <tr class="text-center">
                                    <td>{{ $req->nama }}</td>
                                    <td>{{ $req->package->package ?? '-' }}</td>
                                    <td>
                                        <span class="badge rounded-pill" style="background-color: var(--main-pink);">
                                            Menunggu
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        Belum ada request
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

                    {{-- Tombol Kelola Kalender (Mengarah ke Menu Event di Sidebar) --}}
                    <a href="{{ route('admin.event.index') }}" class="btn-kelola-kalender">
                        <i class="bi bi-calendar-week me-1"></i> Kelola Kalender
                    </a>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    let dashMonth = '{{ now()->format("Y-m") }}';
    let dashPrev = null;
    let dashNext = null;

    const grid = document.getElementById('dashCalGrid');
    const monthLabel = document.getElementById('dashCalMonthLabel');
    const btnPrev = document.getElementById('dashPrevMonth');
    const prevSpacer = document.getElementById('dashPrevSpacer');
    const btnNext = document.getElementById('dashNextMonth');

    function loadDashboardCalendar(month) {
        fetch(`{{ route('api.calendar') }}?month=${month}`)
            .then(res => res.json())
            .then(data => {
                dashMonth = data.month;
                dashPrev = data.prev_month;
                dashNext = data.next_month;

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

                Object.values(data.days).forEach(d => {
                    const cell = document.createElement('div');
                    cell.className = 'dash-cal-cell';

                    const dot = document.createElement('span');
                    dot.className = 'dash-cal-dot';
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

                    cell.appendChild(dot);
                    grid.appendChild(cell);
                });
            });
    }

    btnPrev.addEventListener('click', () => dashPrev && loadDashboardCalendar(dashPrev));
    btnNext.addEventListener('click', () => dashNext && loadDashboardCalendar(dashNext));

    loadDashboardCalendar(dashMonth);
});
</script>
@endsection