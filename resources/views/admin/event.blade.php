@extends('layouts.app')
@section('title', 'Kalender & Manajemen Event')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        .event-manage-content {
            min-width: 0;
            margin-left: 230px;
        }
        .admin-cal-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 24px;
            color: var(--main-blue);
        }
        .admin-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            text-align: center;
        }
        .admin-date-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid transparent;
            background: #F8FAFC;
            color: var(--main-blue);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }
        .admin-date-btn.status-penuh {
            background-color: #5B9BD5;
            color: #FFFFFF;
        }
        .admin-date-btn.status-libur {
            background-color: #CBD5E1;
            color: #334155;
        }
        .admin-date-btn.has-pending {
            background-color: var(--main-pink);
            color: #FFFFFF;
        }
        .admin-date-btn.batch-selected {
            border: 3px solid #111827 !important;
            transform: scale(1.08);
        }
        @media (max-width: 991.98px) {
            .event-manage-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }
    </style>

    <div class="event-manage-content flex-grow-1 p-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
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
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h2 class="text-white fw-bold">Manajemen Event & Kalender</h2>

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
            {{-- Kolom Kiri: Kalender Interaktif & Pengaturan Batch (Lapis 2) --}}
            <div class="col-lg-6">
                <div class="admin-cal-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <button type="button" id="admPrevMonth" class="btn btn-sm btn-outline-primary rounded-circle d-none">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span id="admPrevSpacer"></span>
                        <h5 class="fw-bold mb-0" id="admMonthLabel">Kalender</h5>
                        <button type="button" id="admNextMonth" class="btn btn-sm btn-outline-primary rounded-circle">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>

                    <div class="admin-cal-grid mb-2 small fw-bold">
                        <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
                    </div>
                    <div class="admin-cal-grid" id="admCalGrid"></div>

                    {{-- Legenda --}}
                    <div class="d-flex flex-wrap gap-3 mt-3 pt-3 border-top small fw-semibold">
                        <span><i class="bi bi-circle-fill" style="color:#5B9BD5;"></i> Penuh / Event</span>
                        <span><i class="bi bi-circle-fill" style="color:#E63F89;"></i> Request Menunggu</span>
                        <span><i class="bi bi-circle-fill" style="color:#CBD5E1;"></i> Libur</span>
                        <span><i class="bi bi-circle" style="color:#111827;"></i> Dipilih (Batch)</span>
                    </div>
                </div>

                {{-- Lapis 2: Pengaturan Batch Per Hari --}}
                <div class="admin-cal-card">
                    <h5 class="fw-bold mb-2">Atur Tanggal Terpilih</h5>
                    <p class="small text-muted mb-3">Klik satu atau beberapa tanggal di kalender atas untuk mengatur libur atau jam khusus per hari.</p>

                    <form action="{{ route('admin.schedule.daily') }}" method="POST">
                        @csrf
                        <input type="hidden" name="dates" id="batchDatesInput">

                        <div class="mb-2">
                            <span class="badge bg-dark" id="batchCountBadge">0 tanggal dipilih</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tindakan</label>
                            <select name="mode" id="batchMode" class="form-select form-select-sm">
                                <option value="libur">Tandai Sebagai Hari Libur</option>
                                <option value="custom_jam">Atur Jam Ketersediaan Khusus</option>
                                <option value="reset">Reset ke Jam Global Bulan Ini</option>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="batchHoursWrapper">
                            <label class="form-label small fw-bold">Pilih Jam Khusus</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach (['08:00', '10:00', '13:00', '16:00', '19:00'] as $slot)
                                    <label class="btn btn-outline-primary btn-sm">
                                        <input type="checkbox" name="jam_tersedia[]" value="{{ $slot }}"> {{ $slot }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sm text-white w-100" style="background-color: var(--main-blue);">
                            Simpan Pengaturan Batch
                        </button>
                    </form>
                </div>
            </div>

            {{-- Kolom Kanan: Lapis 1 (Global 1 Bulan) & Tambah Event --}}
            <div class="col-lg-6">
                {{-- Lapis 1: Global 1 Bulan Penuh --}}
                <div class="admin-cal-card mb-4">
                    <h5 class="fw-bold mb-2">Jam Ketersediaan Global 1 Bulan</h5>
                    <p class="small text-muted mb-3">Berlaku otomatis untuk seluruh hari pada bulan yang sedang dibuka di kalender.</p>

                    <form action="{{ route('admin.schedule.monthly') }}" method="POST">
                        @csrf
                        <input type="hidden" name="bulan" id="globalMonthInput" value="{{ now()->format('Y-m') }}">

                        <div class="mb-3 d-flex flex-wrap gap-2" id="globalHoursCheckboxes">
                            @foreach (['08:00', '10:00', '13:00', '16:00', '19:00'] as $slot)
                                <label class="btn btn-outline-secondary btn-sm">
                                    <input type="checkbox" name="jam_tersedia[]" value="{{ $slot }}" class="global-hour-cb"> {{ $slot }}
                                </label>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-sm text-white w-100" style="background-color: var(--main-pink);">
                            Simpan Jam Global Bulan Ini
                        </button>
                    </form>
                </div>

                {{-- Tambah Event (Individu / Perusahaan) --}}
                <div class="admin-cal-card mb-4">
                    <h5 class="fw-bold mb-3">Tambah Event Baru</h5>

                    <form action="{{ route('admin.event.store') }}" method="POST">
                        @csrf
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Jenis Event</label>
                                <select name="jenis_event" class="form-select form-select-sm" required>
                                    <option value="perusahaan">Perusahaan (Tampil Info di Klien)</option>
                                    <option value="individu">Individu (Hanya Blokir Kalender)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Event (Opsional)</label>
                                <input type="text" name="nama_event" class="form-control form-control-sm" placeholder="Contoh: Dokumentasi Wisuda Kampus">
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tanggal Mulai</label>
                                <input type="date" name="tanggal" id="eventTanggalMulaiInput" class="form-control form-control-sm" min="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" id="eventTanggalSelesaiInput" class="form-control form-control-sm" min="{{ now()->toDateString() }}" required>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Waktu Mulai</label>
                                <input type="time" name="waktu" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sm btn-dark w-100">Simpan Event</button>
                    </form>
                </div>

                {{-- Daftar Event Aktif --}}
                <div class="admin-cal-card">
                    <h5 class="fw-bold mb-3">Daftar Event Mendatang</h5>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Jenis</th>
                                    <th>Tanggal & Jam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($events as $ev)
                                    @php
                                        $tglMulai = \Carbon\Carbon::parse($ev->tanggal)->format('d/m/Y');
                                        $tglSelesai = $ev->tanggal_selesai ? \Carbon\Carbon::parse($ev->tanggal_selesai)->format('d/m/Y') : $tglMulai;
                                    @endphp
                                    <tr>
                                        <td>{{ $ev->nama_event ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $ev->jenis_event === 'perusahaan' ? 'bg-primary' : 'bg-secondary' }}">
                                                {{ ucfirst($ev->jenis_event) }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $tglMulai === $tglSelesai ? $tglMulai : "{$tglMulai} - {$tglSelesai}" }}<br>
                                            <small>{{ \Carbon\Carbon::parse($ev->waktu)->format('H:i') }} - {{ \Carbon\Carbon::parse($ev->waktu_selesai)->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.event.destroy', $ev->id_event) }}" method="POST" onsubmit="return confirm('Hapus event ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada event terjadwal.</td>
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
    let activeMonth = '{{ now()->format("Y-m") }}';
    let prevMonth = null;
    let nextMonth = null;
    let selectedBatchDates = new Set();

    const grid = document.getElementById('admCalGrid');
    const monthLabel = document.getElementById('admMonthLabel');
    const btnPrev = document.getElementById('admPrevMonth');
    const prevSpacer = document.getElementById('admPrevSpacer');
    const btnNext = document.getElementById('admNextMonth');
    const tglMulaiInput = document.getElementById('eventTanggalMulaiInput');
    const tglSelesaiInput = document.getElementById('eventTanggalSelesaiInput');

    tglMulaiInput.addEventListener('change', function () {
        if (this.value) {
            tglSelesaiInput.min = this.value;
            if (!tglSelesaiInput.value || tglSelesaiInput.value < this.value) {
                tglSelesaiInput.value = this.value;
            }
        }
    });

    document.getElementById('batchMode').addEventListener('change', function () {
        document.getElementById('batchHoursWrapper').classList.toggle('d-none', this.value !== 'custom_jam');
    });

    function syncBatchUI() {
        const arr = Array.from(selectedBatchDates).sort();
        document.getElementById('batchDatesInput').value = JSON.stringify(arr);
        document.getElementById('batchCountBadge').textContent = `${arr.length} tanggal dipilih`;

        if (arr.length === 1) {
            tglMulaiInput.value = arr[0];
            tglSelesaiInput.min = arr[0];
            tglSelesaiInput.value = arr[0];
        } else if (arr.length > 1) {
            tglMulaiInput.value = arr[0];
            tglSelesaiInput.min = arr[0];
            tglSelesaiInput.value = arr[arr.length - 1];
        }
    }

    function loadAdminCalendar(month) {
        fetch(`{{ route('api.calendar') }}?month=${month}`)
            .then(res => res.json())
            .then(data => {
                activeMonth = data.month;
                prevMonth = data.prev_month;
                nextMonth = data.next_month;

                monthLabel.textContent = data.month_label;
                document.getElementById('globalMonthInput').value = data.month;

                document.querySelectorAll('.global-hour-cb').forEach(cb => {
                    cb.checked = data.global_hours.includes(cb.value);
                });

                btnPrev.classList.toggle('d-none', !data.can_prev);
                prevSpacer.classList.toggle('d-none', data.can_prev);
                btnNext.style.visibility = data.can_next ? 'visible' : 'hidden';

                grid.innerHTML = '';
                const [y, m] = data.month.split('-').map(Number);
                let offset = new Date(y, m - 1, 1).getDay() - 1;
                if (offset < 0) offset = 6;

                for (let i = 0; i < offset; i++) {
                    grid.appendChild(document.createElement('div'));
                }

                Object.values(data.days).forEach(d => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'admin-date-btn';
                    btn.textContent = String(d.day).padStart(2, '0');

                    if (d.status === 'libur') btn.classList.add('status-libur');
                    else if (d.status === 'penuh') btn.classList.add('status-penuh');
                    else if (d.has_pending) btn.classList.add('has-pending');

                    if (selectedBatchDates.has(d.date)) {
                        btn.classList.add('batch-selected');
                    }

                    btn.addEventListener('click', () => {
                        if (selectedBatchDates.has(d.date)) {
                            selectedBatchDates.delete(d.date);
                            btn.classList.remove('batch-selected');
                        } else {
                            selectedBatchDates.add(d.date);
                            btn.classList.add('batch-selected');
                        }
                        syncBatchUI();
                    });

                    grid.appendChild(btn);
                });
            });
    }

    btnPrev.addEventListener('click', () => prevMonth && loadAdminCalendar(prevMonth));
    btnNext.addEventListener('click', () => nextMonth && loadAdminCalendar(nextMonth));

    loadAdminCalendar(activeMonth);
});
</script>
@endsection