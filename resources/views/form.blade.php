@extends('layouts.app')
@section('title', 'Booking Sesi Foto')
@section('content')

@include('parts.navbar')
@include('parts.wa-contact')

<style>
    body {
        background-color: var(--main-dark, #25336B);
    }

    .booking-banner {
        background-color: var(--main-pink, #E63F89);
        color: #FFFFFF;
        padding: 45px 20px;
        text-align: center;
    }

    .booking-banner h1 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 14px;
        text-transform: lowercase;
    }

    .booking-steps {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 28px;
        font-size: 14px;
    }

    .booking-steps span.active {
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 6px;
    }

    .booking-wrapper {
        padding: 50px 6%;
    }

    .booking-form-box {
        background-color: #1D2856;
        border-radius: 24px;
        padding: 36px;
        color: #FFFFFF;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .booking-form-box label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #FFFFFF;
    }

    .booking-input {
        border-radius: 10px;
        border: none;
        padding: 10px 14px;
        font-size: 14px;
    }

    .booking-input:focus {
        box-shadow: 0 0 0 3px rgba(230, 63, 137, 0.4);
    }

    /* Kartu Kalender */
    .calendar-card {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 24px;
        color: var(--main-blue, #394D96);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .calendar-header h5 {
        font-weight: 700;
        margin: 0;
        color: var(--main-blue, #394D96);
    }

    .cal-nav-btn {
        background-color: #EEF2FF;
        color: var(--main-blue, #394D96);
        border: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        transition: 0.2s;
    }

    .cal-nav-btn:hover {
        background-color: var(--main-pink, #E63F89);
        color: #FFFFFF;
    }

    .cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
        text-align: center;
    }

    .cal-day-name {
        font-size: 12px;
        font-weight: 700;
        color: var(--main-blue, #394D96);
        padding-bottom: 8px;
    }

    .cal-cell {
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cal-date-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: var(--main-blue, #394D96);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .cal-date-btn:hover:not(:disabled) {
        background-color: #FCE4EF;
        color: var(--main-pink, #E63F89);
    }

    .cal-date-btn.status-penuh {
        background-color: #5B9BD5;
        color: #FFFFFF;
        cursor: not-allowed;
    }

    .cal-date-btn.status-libur {
        background-color: #CBD5E1;
        color: #475569;
        cursor: not-allowed;
    }

    .cal-date-btn.status-past {
        color: #CBD5E1;
        cursor: not-allowed;
    }

    .cal-date-btn.selected {
        background-color: var(--main-pink, #E63F89) !important;
        color: #FFFFFF !important;
        box-shadow: 0 3px 10px rgba(230, 63, 137, 0.4);
    }

    /* Legenda Lingkaran */
    .cal-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #E2E8F0;
        font-size: 12px;
        font-weight: 600;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: inline-block;
    }

    /* Box Pemberitahuan Event Perusahaan */
    .company-event-box {
        background-color: #EBF3FA;
        border-radius: 10px;
        padding: 12px 16px;
        margin-top: 16px;
        font-size: 12px;
        color: #1E3A8A;
    }

    /* Box Jam Tersedia */
    .time-slot-card {
        background-color: #FFFFFF;
        border-radius: 14px;
        padding: 16px 20px;
        color: var(--main-dark, #25336B);
    }

    .time-pill {
        background-color: #6B7FD7;
        color: #FFFFFF;
        border: 2px solid transparent;
        border-radius: 8px;
        padding: 6px 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .time-pill:hover {
        background-color: var(--main-blue, #394D96);
    }

    .time-pill.active {
        background-color: var(--main-pink, #E63F89);
        border-color: var(--main-dark, #25336B);
    }

    /* Card Ringkasan Kanan */
    .summary-card {
        background-color: #FFFFFF;
        border-radius: 20px;
        padding: 28px;
        color: var(--main-blue, #394D96);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        position: sticky;
        top: 24px;
    }

    .summary-card h4 {
        text-align: center;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #CBD5E1;
        font-size: 13px;
    }

    .summary-row span:last-child {
        font-weight: 700;
        color: var(--main-dark, #25336B);
        text-align: right;
    }

    .btn-lanjut-dp {
        background-color: transparent;
        border: 2px solid #FFFFFF;
        color: #FFFFFF;
        border-radius: 25px;
        padding: 10px 36px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-lanjut-dp:hover {
        background-color: var(--main-pink, #E63F89);
        border-color: var(--main-pink, #E63F89);
        color: #FFFFFF;
    }
</style>

{{-- Banner --}}
<div class="booking-banner">
    <h1>booking sesi foto</h1>
    <div class="booking-steps">
        <span>1. Paket</span>
        <span class="active">2. Data dan jadwal</span>
        <span>3. Bayar DP</span>
        <span>4. Selesai</span>
    </div>
</div>

<div class="booking-wrapper">
    @if ($errors->any())
        <div class="alert alert-danger rounded-3 mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
        @csrf
        <input type="hidden" name="tanggal" id="inputTanggal" value="{{ old('tanggal') }}">
        <input type="hidden" name="waktu" id="inputWaktu" value="{{ old('waktu') }}">

        <div class="row g-4">
            {{-- Kolom Kiri: Form & Kalender --}}
            <div class="col-lg-8">
                <div class="booking-form-box">

                    {{-- Pilihan Jenis Paket (Reguler / Custom) --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label>Jenis Paket</label>
                            <select name="jenis_paket" id="jenisPaket" class="form-select booking-input">
                                <option value="reguler" {{ old('jenis_paket', $bookingType) === 'reguler' ? 'selected' : '' }}>Reguler</option>
                                <option value="custom" {{ old('jenis_paket', $bookingType) === 'custom' ? 'selected' : '' }}>Custom (Pakai Kode)</option>
                            </select>
                        </div>

                        {{-- Dropdown Paket Reguler --}}
                        <div class="col-md-8" id="regulerPackageWrapper">
                            <label>Pilih Paket Reguler</label>
                            <select name="id_package" id="selectRegulerPackage" class="form-select booking-input">
                                <option value="" data-nama="-" data-dp="0">-- Pilih Paket --</option>
                                @foreach ($regulerPackages as $pkg)
                                    <option value="{{ $pkg->id_package }}"
                                        data-nama="{{ $pkg->package }}"
                                        data-dp="{{ (int) round($pkg->price * 0.5) }}"
                                        {{ (string) old('id_package', $selectedPackageId) === (string) $pkg->id_package ? 'selected' : '' }}>
                                        {{ $pkg->package }} - Rp{{ number_format($pkg->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Input Kode Paket Custom --}}
                        <div class="col-md-8 d-none" id="customPackageWrapper">
                            <label>Kode Paket Custom dari Admin</label>
                            <div class="input-group">
                                <input type="text" id="inputCustomCode" class="form-control booking-input" placeholder="Masukkan kode paket custom...">
                                <button type="button" id="btnCheckCode" class="btn btn-light fw-bold">Cek Kode</button>
                            </div>
                            <small id="customCodeFeedback" class="d-block mt-1"></small>
                        </div>
                    </div>

                    {{-- Data Diri Pelanggan --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control booking-input" value="{{ old('nama') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Alamat Email</label>
                            <input type="email" name="email" class="form-control booking-input" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>No. Telepon (WhatsApp)</label>
                            <input type="text" name="no_telp" class="form-control booking-input" value="{{ old('no_telp') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Tanggal Booking</label>
                            <input type="text" id="displayTanggal" class="form-control booking-input bg-light" placeholder="Klik tanggal di kalender" readonly required>
                        </div>
                    </div>

                    {{-- Kalender Interaktif 1 Tahun --}}
                    <div class="mb-3">
                        <label>Tentukan waktu booking fotomu</label>
                        <div class="calendar-card">
                            <div class="calendar-header">
                                <button type="button" id="btnPrevMonth" class="cal-nav-btn d-none" title="Bulan Sebelumnya">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                                <span id="prevPlaceholder" style="width:34px;"></span>

                                <h5 id="calendarMonthLabel">Memuat Kalender...</h5>

                                <button type="button" id="btnNextMonth" class="cal-nav-btn" title="Bulan Berikutnya">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                            </div>

                            <div class="cal-grid mb-1">
                                <div class="cal-day-name">Senin</div>
                                <div class="cal-day-name">Selasa</div>
                                <div class="cal-day-name">Rabu</div>
                                <div class="cal-day-name">Kamis</div>
                                <div class="cal-day-name">Jum'at</div>
                                <div class="cal-day-name">Sabtu</div>
                                <div class="cal-day-name">Minggu</div>
                            </div>

                            <div class="cal-grid" id="calendarGrid"></div>

                            {{-- Legenda Lingkaran Berwarna --}}
                            <div class="cal-legend">
                                <div class="legend-item">
                                    <span class="legend-dot" style="background-color:#5B9BD5;"></span>
                                    <span>Jadwal Penuh</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot" style="background-color:#E63F89;"></span>
                                    <span>Pilih Booking</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot" style="background-color:#CBD5E1;"></span>
                                    <span>Libur</span>
                                </div>
                            </div>

                            {{-- Pemberitahuan Event Perusahaan (Hanya muncul jika ada event perusahaan pada bulan ini) --}}
                            <div class="company-event-box d-none" id="companyEventNotice">
                                <strong><i class="bi bi-info-circle-fill"></i> Jadwal Event Perusahaan Bulan Ini:</strong>
                                <ul class="mb-0 mt-1 ps-3" id="companyEventList"></ul>
                            </div>
                        </div>
                    </div>

                    {{-- Pilihan Jam Tersedia --}}
                    <div class="time-slot-card mb-3">
                        <div class="fw-bold small mb-2">
                            jam tersedia <span id="selectedDateSlotLabel">• Pilih tanggal terlebih dahulu</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2" id="timeSlotsContainer">
                            <span class="text-muted small">Silakan klik tanggal yang tersedia pada kalender di atas.</span>
                        </div>
                    </div>

                    {{-- Lokasi Booking --}}
                    <div class="mb-4">
                        <label>Lokasi Booking</label>
                        <input type="text" name="alamat" class="form-control booking-input" placeholder="Studio 3PIXLAB atau alamat lokasi outdoor..." value="{{ old('alamat') }}" required>
                    </div>

                    <button type="submit" class="btn-lanjut-dp">Lanjut DP</button>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan --}}
            <div class="col-lg-4">
                <div class="summary-card">
                    <h4>Ringkasan</h4>

                    <div class="summary-row">
                        <span>Paket</span>
                        <span id="summaryPaket">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Tanggal</span>
                        <span id="summaryTanggal">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Jam</span>
                        <span id="summaryJam">-</span>
                    </div>
                    <div class="summary-row mb-3">
                        <span>DP</span>
                        <span id="summaryDp">Rp. 0,-</span>
                    </div>

                    <p class="text-muted mb-0" style="font-size: 11px; line-height: 1.6;">
                        Pembayaran DP lewat QRIS. Permintaan baru diproses setelah admin mengecek dan menerima.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

@include('parts.footer1')

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentMonth = '{{ now()->format("Y-m") }}';
    let prevMonthStr = null;
    let nextMonthStr = null;
    let selectedDate = null;
    let selectedHour = null;
    let currentDaysMap = {};

    const calendarGrid = document.getElementById('calendarGrid');
    const calendarMonthLabel = document.getElementById('calendarMonthLabel');
    const btnPrevMonth = document.getElementById('btnPrevMonth');
    const prevPlaceholder = document.getElementById('prevPlaceholder');
    const btnNextMonth = document.getElementById('btnNextMonth');
    const companyEventNotice = document.getElementById('companyEventNotice');
    const companyEventList = document.getElementById('companyEventList');
    const timeSlotsContainer = document.getElementById('timeSlotsContainer');
    const selectedDateSlotLabel = document.getElementById('selectedDateSlotLabel');

    // Format Rupiah
    function formatRupiah(angka) {
        return 'Rp. ' + Number(angka).toLocaleString('id-ID') + ',-';
    }

    // Format Tanggal Indonesia
    function formatTanggalIndo(dateStr) {
        const bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const [y, m, d] = dateStr.split('-');
        return `${parseInt(d)} ${bulanIndo[parseInt(m) - 1]} ${y}`;
    }

    // Toggle Jenis Paket Reguler vs Custom
    const jenisPaket = document.getElementById('jenisPaket');
    const regulerWrapper = document.getElementById('regulerPackageWrapper');
    const customWrapper = document.getElementById('customPackageWrapper');
    const selectReguler = document.getElementById('selectRegulerPackage');

    function updatePackageSummary(nama, dp) {
        document.getElementById('summaryPaket').textContent = nama || '-';
        document.getElementById('summaryDp').textContent = formatRupiah(dp || 0);
    }

    jenisPaket.addEventListener('change', function () {
        if (this.value === 'custom') {
            regulerWrapper.classList.add('d-none');
            customWrapper.classList.remove('d-none');
            selectReguler.removeAttribute('name');
            updatePackageSummary('-', 0);
        } else {
            customWrapper.classList.add('d-none');
            regulerWrapper.classList.remove('d-none');
            selectReguler.setAttribute('name', 'id_package');
            const opt = selectReguler.options[selectReguler.selectedIndex];
            updatePackageSummary(opt.dataset.nama, opt.dataset.dp);
        }
    });

    selectReguler.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        updatePackageSummary(opt.dataset.nama, opt.dataset.dp);
    });

    // Trigger awal jika package dipilih dari URL
    if (jenisPaket.value === 'custom') {
        jenisPaket.dispatchEvent(new Event('change'));
    } else if (selectReguler.value) {
        selectReguler.dispatchEvent(new Event('change'));
    }

    // Cek Kode Paket Custom via AJAX
    document.getElementById('btnCheckCode').addEventListener('click', function () {
        const code = document.getElementById('inputCustomCode').value.trim();
        const feedback = document.getElementById('customCodeFeedback');
        if (!code) return;

        fetch(`{{ route('api.custom-code') }}?code=${encodeURIComponent(code)}`)
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                // Hapus hidden input lama jika ada
                const oldHidden = document.getElementById('hiddenCustomPackageId');
                if (oldHidden) oldHidden.remove();

                if (!ok || !data.valid) {
                    feedback.className = 'd-block mt-1 text-warning';
                    feedback.textContent = data.message || 'Kode tidak valid.';
                    updatePackageSummary('-', 0);
                    return;
                }

                feedback.className = 'd-block mt-1 text-info';
                feedback.textContent = `Paket ditemukan: ${data.package.nama}`;

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'id_package';
                hidden.id = 'hiddenCustomPackageId';
                hidden.value = data.package.id_package;
                document.getElementById('bookingForm').appendChild(hidden);

                updatePackageSummary(data.package.nama, data.package.dp_nominal);
            });
    });

    // Muat Data Kalender dari Backend
    function loadCalendar(month) {
        fetch(`{{ route('api.calendar') }}?month=${month}`)
            .then(res => res.json())
            .then(data => {
                currentMonth = data.month;
                prevMonthStr = data.prev_month;
                nextMonthStr = data.next_month;
                currentDaysMap = data.days;

                calendarMonthLabel.textContent = data.month_label;

                // Navigasi Kiri (hanya muncul jika > bulan saat ini) & Kanan (maksimal 1 tahun)
                if (data.can_prev) {
                    btnPrevMonth.classList.remove('d-none');
                    prevPlaceholder.classList.add('d-none');
                } else {
                    btnPrevMonth.classList.add('d-none');
                    prevPlaceholder.classList.remove('d-none');
                }

                btnNextMonth.style.visibility = data.can_next ? 'visible' : 'hidden';

                // Render pemberitahuan Event Perusahaan
                if (data.company_events && data.company_events.length > 0) {
                    companyEventNotice.classList.remove('d-none');
                    companyEventList.innerHTML = data.company_events.map(ev =>
                        `<li><strong>${ev.tanggal_formatted}</strong> (${ev.waktu} - ${ev.waktu_selesai} WIB) — ${ev.nama_event}</li>`
                    ).join('');
                } else {
                    companyEventNotice.classList.add('d-none');
                    companyEventList.innerHTML = '';
                }

                renderGrid(data.month, data.days);
            });
    }

    function renderGrid(monthStr, daysObj) {
        calendarGrid.innerHTML = '';
        const [year, month] = monthStr.split('-').map(Number);
        const firstDay = new Date(year, month - 1, 1);

        // Konversi Minggu=0 menjadi Senin=0 ... Minggu=6
        let startOffset = firstDay.getDay() - 1;
        if (startOffset < 0) startOffset = 6;

        for (let i = 0; i < startOffset; i++) {
            const emptyCell = document.createElement('div');
            emptyCell.className = 'cal-cell';
            calendarGrid.appendChild(emptyCell);
        }

        Object.values(daysObj).forEach(dayInfo => {
            const cell = document.createElement('div');
            cell.className = 'cal-cell';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cal-date-btn';
            btn.textContent = String(dayInfo.day).padStart(2, '0');

            if (dayInfo.status !== 'available') {
                btn.disabled = true;
                btn.classList.add(`status-${dayInfo.status}`);
            } else {
                if (selectedDate === dayInfo.date) {
                    btn.classList.add('selected');
                }
                btn.addEventListener('click', () => selectDate(dayInfo.date));
            }

            cell.appendChild(btn);
            calendarGrid.appendChild(cell);
        });
    }

    function selectDate(dateStr) {
        selectedDate = dateStr;
        selectedHour = null;

        const indoLabel = formatTanggalIndo(dateStr);
        document.getElementById('inputTanggal').value = dateStr;
        document.getElementById('displayTanggal').value = indoLabel;
        document.getElementById('summaryTanggal').textContent = indoLabel;
        document.getElementById('inputWaktu').value = '';
        document.getElementById('summaryJam').textContent = '-';
        selectedDateSlotLabel.textContent = `• ${indoLabel}`;

        renderGrid(currentMonth, currentDaysMap);

        // Render tombol jam tersedia
        const hours = currentDaysMap[dateStr]?.available_hours || [];
        timeSlotsContainer.innerHTML = '';

        if (hours.length === 0) {
            timeSlotsContainer.innerHTML = '<span class="text-danger small">Tidak ada slot jam tersedia.</span>';
            return;
        }

        hours.forEach(jam => {
            const pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'time-pill';
            pill.textContent = jam.replace(':', '.');

            pill.addEventListener('click', () => {
                document.querySelectorAll('.time-pill').forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                selectedHour = jam;
                document.getElementById('inputWaktu').value = jam;
                document.getElementById('summaryJam').textContent = `${jam.replace(':', '.')} WIB`;
            });

            timeSlotsContainer.appendChild(pill);
        });
    }

    btnPrevMonth.addEventListener('click', () => {
        if (prevMonthStr) loadCalendar(prevMonthStr);
    });

    btnNextMonth.addEventListener('click', () => {
        if (nextMonthStr) loadCalendar(nextMonthStr);
    });

    loadCalendar(currentMonth);
});
</script>
@endsection