@extends('layouts.app')
@section('title', 'Booking Sesi Foto')
@section('content')

@include('parts.navbar')
@include('parts.wa-contact')

{{-- Leaflet CSS (Gratis tanpa API Key) --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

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

    /* Location Picker Leaflet */
    .map-picker-wrapper {
        background-color: #FFFFFF;
        border-radius: 14px;
        padding: 14px;
        color: var(--main-dark, #25336B);
    }

    #bookingLocationMap {
        height: 260px;
        width: 100%;
        border-radius: 10px;
        z-index: 1;
    }

    .map-search-results {
        max-height: 170px;
        overflow-y: auto;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        background: #FFFFFF;
    }

    .map-search-item {
        padding: 8px 12px;
        font-size: 12px;
        cursor: pointer;
        border-bottom: 1px solid #F1F5F9;
        color: var(--main-dark, #25336B);
    }

    .map-search-item:hover {
        background-color: #FCE4EF;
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

    /* Tampilan Card Ringkasan Terpisah */
    .summary-card {
        background-color: #FFFFFF;
        border-radius: 24px;
        padding: 36px;
        color: var(--main-blue, #394D96);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .summary-card h4 {
        text-align: center;
        font-weight: 800;
        margin-bottom: 6px;
        color: var(--main-dark, #25336B);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid #E2E8F0;
        font-size: 14px;
    }

    .summary-row span:first-child {
        color: #64748B;
        white-space: nowrap;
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

    .btn-back-form {
        background-color: #F1F5F9;
        color: var(--main-dark, #25336B);
        border: none;
        border-radius: 25px;
        padding: 11px 24px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-back-form:hover {
        background-color: #E2E8F0;
    }

    .btn-confirm-dp {
        background-color: var(--main-pink, #E63F89);
        color: #FFFFFF;
        border: none;
        border-radius: 25px;
        padding: 11px 28px;
        font-weight: 700;
        transition: 0.2s;
    }

    .btn-confirm-dp:hover {
        background-color: #c52d70;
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

<div class="booking-wrapper" id="bookingWrapper">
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
        <input type="hidden" name="latitude" id="inputLatitude" value="{{ old('latitude', '-6.223346') }}">
        <input type="hidden" name="longitude" id="inputLongitude" value="{{ old('longitude', '106.649123') }}">

        {{-- TAMPILAN 1: FORM BOOKING --}}
        <div class="row justify-content-center" id="formView">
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
                            <select name="id_package" id="selectRegulerPackage" class="form-select booking-input" required>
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
                            <input type="text" name="nama" id="inputNama" class="form-control booking-input" value="{{ old('nama') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Alamat Email</label>
                            <input type="email" name="email" id="inputEmail" class="form-control booking-input" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>No. Telepon (WhatsApp)</label>
                            <input type="text" name="no_telp" id="inputNoTelp" class="form-control booking-input" value="{{ old('no_telp') }}" required>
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

                            {{-- Pemberitahuan Event Perusahaan --}}
                            <div class="company-event-box d-none" id="companyEventNotice">
                                <strong><i class="bi bi-info-circle-fill"></i> Jadwal Event Perusahaan Bulan Ini:</strong>
                                <ul class="mb-0 mt-1 ps-3" id="companyEventList"></ul>
                            </div>
                        </div>
                    </div>

                    {{-- Pilihan Jam Tersedia --}}
                    <div class="time-slot-card mb-4">
                        <div class="fw-bold small mb-2">
                            jam tersedia <span id="selectedDateSlotLabel">• Pilih tanggal terlebih dahulu</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2" id="timeSlotsContainer">
                            <span class="text-muted small">Silakan klik tanggal yang tersedia pada kalender di atas.</span>
                        </div>
                    </div>

                    {{-- Lokasi Booking (Leaflet + OpenStreetMap Location Picker & Search) --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="mb-0">Lokasi Booking</label>
                            <button type="button" id="btnResetDefaultLocation" class="btn btn-sm btn-outline-light rounded-pill py-0 px-2" style="font-size: 11px;">
                                <i class="bi bi-geo-alt-fill"></i> Pakai Lokasi Studio (Default)
                            </button>
                        </div>

                        <div class="map-picker-wrapper">
                            {{-- Kolom Pencarian Peta --}}
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" id="mapSearchInput" class="form-control" placeholder="Cari nama tempat, jalan, atau gedung di peta...">
                                <button type="button" id="btnSearchMap" class="btn text-white fw-semibold" style="background-color: var(--main-blue, #394D96);">
                                    <i class="bi bi-search"></i> Cari Peta
                                </button>
                            </div>

                            <div id="mapSearchResults" class="map-search-results d-none mb-2"></div>

                            {{-- Kanvas Peta OpenStreetMap --}}
                            <div id="bookingLocationMap" class="mb-2"></div>
                            <small class="text-muted d-block mb-2" style="font-size: 11px;">
                                <i class="bi bi-cursor-fill"></i> Klik pada peta atau geser pin biru untuk menentukan titik lokasi sesi foto.
                            </small>

                            {{-- Input Alamat Lengkap --}}
                            <textarea name="alamat" id="inputAlamat" rows="2" class="form-control form-control-sm" required>{{ old('alamat', 'Jl. Jalur Sutera Bar. No. Kav. 21, Panunggangan, Kec. Pinang, Kota Tangerang, Banten 15143') }}</textarea>
                        </div>
                    </div>

                    <div id="formValidationAlert" class="alert alert-warning py-2 small d-none"></div>

                    <div>
                        <button type="button" id="btnLanjutDp" class="btn-lanjut-dp">Lanjut DP</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAMPILAN 2: RINGKASAN TERPISAH (Muncul Menggantikan Form Setelah Klik "Lanjut DP") --}}
        <div class="row justify-content-center d-none" id="summaryView">
            <div class="col-lg-6 col-md-8">
                <div class="summary-card">
                    <h4>Ringkasan Booking</h4>
                    <p class="text-center text-muted small mb-4">
                        Pastikan seluruh data pesanan di bawah ini sudah sesuai sebelum melanjutkan ke pembayaran DP.
                    </p>

                    <div class="summary-row">
                        <span>Paket</span>
                        <span id="summaryPaket">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Nama Lengkap</span>
                        <span id="summaryNama">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Email</span>
                        <span id="summaryEmail">-</span>
                    </div>
                    <div class="summary-row">
                        <span>No. WhatsApp</span>
                        <span id="summaryTelp">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Tanggal</span>
                        <span id="summaryTanggal">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Jam</span>
                        <span id="summaryJam">-</span>
                    </div>
                    <div class="summary-row">
                        <span>Lokasi Booking</span>
                        <span id="summaryAlamat">-</span>
                    </div>
                    <div class="summary-row mb-3">
                        <span>Nominal DP (50%)</span>
                        <span id="summaryDp" style="color: var(--main-pink, #E63F89); font-size: 16px;">Rp. 0,-</span>
                    </div>

                    <p class="text-muted mb-4" style="font-size: 12px; line-height: 1.6;">
                        Pembayaran DP lewat QRIS. Permintaan baru diproses setelah admin mengecek dan menerima.
                    </p>

                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <button type="button" id="btnBackToForm" class="btn-back-form flex-fill">
                            <i class="bi bi-arrow-left me-1"></i> Ubah Data
                        </button>
                        <button type="button" id="btnConfirmSubmit" class="btn-confirm-dp flex-fill">
                            Konfirmasi & Bayar DP <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@include('parts.footer1')

{{-- Leaflet JS --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentMonth = '{{ now()->format("Y-m") }}';
    let prevMonthStr = null;
    let nextMonthStr = null;
    let selectedDate = null;
    let selectedHour = null;
    let currentDaysMap = {};
    let selectedPackageName = '-';
    let selectedPackageDp = 0;

    const calendarGrid = document.getElementById('calendarGrid');
    const calendarMonthLabel = document.getElementById('calendarMonthLabel');
    const btnPrevMonth = document.getElementById('btnPrevMonth');
    const prevPlaceholder = document.getElementById('prevPlaceholder');
    const btnNextMonth = document.getElementById('btnNextMonth');
    const companyEventNotice = document.getElementById('companyEventNotice');
    const companyEventList = document.getElementById('companyEventList');
    const timeSlotsContainer = document.getElementById('timeSlotsContainer');
    const selectedDateSlotLabel = document.getElementById('selectedDateSlotLabel');

    // === LEAFLET OPENSTREETMAP LOCATION PICKER ===
    const DEFAULT_LAT = -6.223346;
    const DEFAULT_LNG = 106.649123;
    const DEFAULT_ADDRESS = 'Jl. Jalur Sutera Bar. No. Kav. 21, Panunggangan, Kec. Pinang, Kota Tangerang, Banten 15143';

    const inputLat = document.getElementById('inputLatitude');
    const inputLng = document.getElementById('inputLongitude');
    const inputAlamat = document.getElementById('inputAlamat');
    const mapSearchInput = document.getElementById('mapSearchInput');
    const mapSearchResults = document.getElementById('mapSearchResults');

    const initLat = parseFloat(inputLat.value) || DEFAULT_LAT;
    const initLng = parseFloat(inputLng.value) || DEFAULT_LNG;

    const map = L.map('bookingLocationMap').setView([initLat, initLng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

    function updateCoordinates(lat, lng, shouldReverseGeocode = true) {
        inputLat.value = Number(lat).toFixed(7);
        inputLng.value = Number(lng).toFixed(7);

        if (shouldReverseGeocode) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.display_name) {
                        inputAlamat.value = data.display_name;
                    }
                })
                .catch(() => {});
        }
    }

    marker.on('dragend', function () {
        const pos = marker.getLatLng();
        updateCoordinates(pos.lat, pos.lng, true);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateCoordinates(e.latlng.lat, e.latlng.lng, true);
    });

    document.getElementById('btnResetDefaultLocation').addEventListener('click', function () {
        marker.setLatLng([DEFAULT_LAT, DEFAULT_LNG]);
        map.setView([DEFAULT_LAT, DEFAULT_LNG], 16);
        inputLat.value = DEFAULT_LAT.toFixed(7);
        inputLng.value = DEFAULT_LNG.toFixed(7);
        inputAlamat.value = DEFAULT_ADDRESS;
        mapSearchResults.classList.add('d-none');
    });

    function performMapSearch() {
        const query = mapSearchInput.value.trim();
        if (!query) return;

        mapSearchResults.innerHTML = '<div class="map-search-item text-muted">Mencari lokasi...</div>';
        mapSearchResults.classList.remove('d-none');

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&limit=5`)
            .then(res => res.json())
            .then(results => {
                if (!results || results.length === 0) {
                    mapSearchResults.innerHTML = '<div class="map-search-item text-muted">Lokasi tidak ditemukan. Coba kata kunci lain.</div>';
                    return;
                }

                mapSearchResults.innerHTML = results.map(item => `
                    <div class="map-search-item" data-lat="${item.lat}" data-lon="${item.lon}" data-name="${item.display_name.replace(/"/g, '&quot;')}">
                        <i class="bi bi-geo-alt text-danger me-1"></i> ${item.display_name}
                    </div>
                `).join('');

                mapSearchResults.querySelectorAll('.map-search-item').forEach(el => {
                    el.addEventListener('click', function () {
                        const lat = parseFloat(this.dataset.lat);
                        const lon = parseFloat(this.dataset.lon);
                        marker.setLatLng([lat, lon]);
                        map.setView([lat, lon], 17);
                        inputLat.value = lat.toFixed(7);
                        inputLng.value = lon.toFixed(7);
                        inputAlamat.value = this.dataset.name;
                        mapSearchResults.classList.add('d-none');
                    });
                });
            })
            .catch(() => {
                mapSearchResults.innerHTML = '<div class="map-search-item text-danger">Gagal memuat pencarian peta.</div>';
            });
    }

    document.getElementById('btnSearchMap').addEventListener('click', performMapSearch);
    mapSearchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performMapSearch();
        }
    });

    // === FORMATTER & PAKET ===
    function formatRupiah(angka) {
        return 'Rp. ' + Number(angka).toLocaleString('id-ID') + ',-';
    }

    function formatTanggalIndo(dateStr) {
        const bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const [y, m, d] = dateStr.split('-');
        return `${parseInt(d)} ${bulanIndo[parseInt(m) - 1]} ${y}`;
    }

    const jenisPaket = document.getElementById('jenisPaket');
    const regulerWrapper = document.getElementById('regulerPackageWrapper');
    const customWrapper = document.getElementById('customPackageWrapper');
    const selectReguler = document.getElementById('selectRegulerPackage');

    function setSelectedPackage(nama, dp) {
        selectedPackageName = nama || '-';
        selectedPackageDp = dp || 0;
    }

    jenisPaket.addEventListener('change', function () {
        if (this.value === 'custom') {
            regulerWrapper.classList.add('d-none');
            customWrapper.classList.remove('d-none');
            selectReguler.removeAttribute('name');
            selectReguler.removeAttribute('required');
            setSelectedPackage('-', 0);
        } else {
            customWrapper.classList.add('d-none');
            regulerWrapper.classList.remove('d-none');
            selectReguler.setAttribute('name', 'id_package');
            selectReguler.setAttribute('required', 'required');
            const opt = selectReguler.options[selectReguler.selectedIndex];
            setSelectedPackage(opt.dataset.nama, opt.dataset.dp);
        }
    });

    selectReguler.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        setSelectedPackage(opt.dataset.nama, opt.dataset.dp);
    });

    if (jenisPaket.value === 'custom') {
        jenisPaket.dispatchEvent(new Event('change'));
    } else if (selectReguler.value) {
        selectReguler.dispatchEvent(new Event('change'));
    }

    document.getElementById('btnCheckCode').addEventListener('click', function () {
        const code = document.getElementById('inputCustomCode').value.trim();
        const feedback = document.getElementById('customCodeFeedback');
        if (!code) return;

        fetch(`{{ route('api.custom-code') }}?code=${encodeURIComponent(code)}`)
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                const oldHidden = document.getElementById('hiddenCustomPackageId');
                if (oldHidden) oldHidden.remove();

                if (!ok || !data.valid) {
                    feedback.className = 'd-block mt-1 text-warning';
                    feedback.textContent = data.message || 'Kode tidak valid.';
                    setSelectedPackage('-', 0);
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

                setSelectedPackage(data.package.nama, data.package.dp_nominal);
            });
    });

    // === PERPINDAHAN TAMPILAN FORM <-> RINGKASAN ===
    const bookingForm = document.getElementById('bookingForm');
    const bookingWrapper = document.getElementById('bookingWrapper');
    const formView = document.getElementById('formView');
    const summaryView = document.getElementById('summaryView');
    const formValidationAlert = document.getElementById('formValidationAlert');

    document.getElementById('btnLanjutDp').addEventListener('click', function () {
        formValidationAlert.classList.add('d-none');

        if (!bookingForm.reportValidity()) {
            return;
        }

        if (!document.querySelector('[name="id_package"]')?.value) {
            formValidationAlert.textContent = 'Silakan pilih paket atau cek kode paket custom terlebih dahulu.';
            formValidationAlert.classList.remove('d-none');
            return;
        }

        if (!document.getElementById('inputTanggal').value || !document.getElementById('inputWaktu').value) {
            formValidationAlert.textContent = 'Silakan pilih tanggal dan jam sesi foto pada kalender terlebih dahulu.';
            formValidationAlert.classList.remove('d-none');
            return;
        }

        // Isi data ke halaman Ringkasan
        document.getElementById('summaryPaket').textContent = selectedPackageName;
        document.getElementById('summaryNama').textContent = document.getElementById('inputNama').value;
        document.getElementById('summaryEmail').textContent = document.getElementById('inputEmail').value;
        document.getElementById('summaryTelp').textContent = document.getElementById('inputNoTelp').value;
        document.getElementById('summaryTanggal').textContent = formatTanggalIndo(selectedDate);
        document.getElementById('summaryJam').textContent = `${selectedHour.replace(':', '.')} WIB`;
        document.getElementById('summaryAlamat').textContent = document.getElementById('inputAlamat').value;
        document.getElementById('summaryDp').textContent = formatRupiah(selectedPackageDp);

        // Sembunyikan Form, Tampilkan Ringkasan
        formView.classList.add('d-none');
        summaryView.classList.remove('d-none');
        bookingWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    document.getElementById('btnBackToForm').addEventListener('click', function () {
        summaryView.classList.add('d-none');
        formView.classList.remove('d-none');
        setTimeout(() => map.invalidateSize(), 150);
        bookingWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    document.getElementById('btnConfirmSubmit').addEventListener('click', function () {
        bookingForm.submit();
    });

    // === KALENDER INTERAKTIF ===
    function loadCalendar(month) {
        fetch(`{{ route('api.calendar') }}?month=${month}`)
            .then(res => res.json())
            .then(data => {
                currentMonth = data.month;
                prevMonthStr = data.prev_month;
                nextMonthStr = data.next_month;
                currentDaysMap = data.days;

                calendarMonthLabel.textContent = data.month_label;

                if (data.can_prev) {
                    btnPrevMonth.classList.remove('d-none');
                    prevPlaceholder.classList.add('d-none');
                } else {
                    btnPrevMonth.classList.add('d-none');
                    prevPlaceholder.classList.remove('d-none');
                }

                btnNextMonth.style.visibility = data.can_next ? 'visible' : 'hidden';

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
        document.getElementById('inputWaktu').value = '';
        selectedDateSlotLabel.textContent = `• ${indoLabel}`;

        renderGrid(currentMonth, currentDaysMap);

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