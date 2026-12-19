@extends('layouts.app')
@section('title', 'Home')
@section('content')

@include('parts.navbar')
@include('parts.wa-contact')

<style>
    .package-banner {
        background-color: #E63F89;
        min-height: 300px;
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 40px 20px 75px;
        text-align: center;
    }

    .package-banner h1 {
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .package-banner p {
        font-size: 16px;
        margin-bottom: 0;
    }

    .package-tabs {
        position: absolute;
        bottom: 20px;
        display: flex;
        gap: 35px;
    }

    .package-tabs .nav-link {
        color: white;
        background: transparent;
        border: none;
        border-bottom: 2px solid white;
        border-radius: 0;
        padding: 5px 12px;
        font-weight: 700;
        opacity: 0.65;
    }

    .package-tabs .nav-link.active {
        opacity: 1;
    }

    .package-content {
        padding: 50px 7%;
    }

    .package-card {
        height: 100%;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
    }

    .package-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    .package-card .card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .package-price {
        text-align: center;
        font-weight: 700;
        color: #394D96;
        margin-top: auto;
        margin-bottom: 15px;
    }

    .package-detail {
        background-color: #394D96;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px;
        text-decoration: none;
        text-align: center;
    }

    .package-detail:hover {
        background-color: #25356D;
        color: white;
    }

    /* CUSTOM */
    .custom-content {
        background-color: transparent;
    }

    .custom-step-card {
        background-color: #FFFFFF;
        border-radius: 18px;
        padding: 55px 24px 30px;
        height: 100%;
        position: relative;
        margin-top: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .step-number {
        position: absolute;
        top: -30px;
        left: 24px;
        width: 65px;
        height: 65px;
        background-color: var(--main-pink);
        color: #FFFFFF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
    }

    .custom-step-card h4 {
        color: var(--main-blue);
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .custom-step-card p {
        color: #222222;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .custom-info-card {
        background-color: #FFFFFF;
        border-radius: 18px;
        padding: 40px;
        min-height: 230px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .custom-info-card h2 {
        color: var(--main-blue);
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .contact-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .contact-link {
        color: #222222;
        font-size: 17px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        width: fit-content;
    }

    .contact-link:hover {
        color: var(--main-blue);
    }

    .contact-link i {
        font-size: 24px;
    }

    .custom-order-btn {
        width: fit-content;
        padding: 10px 28px;
        border-radius: 8px;
        font-weight: 600;
    }

    @media (max-width: 575.98px) {
        .package-banner h1 {
            font-size: 25px;
        }

        .package-content {
            padding: 35px 20px;
        }

        .custom-info-card {
            padding: 30px 24px;
        }

        .custom-info-card h2 {
            font-size: 26px;
        }

        .custom-step-card h4 {
            font-size: 20px;
        }
    }
</style>

{{-- BANNER --}}
<div class="package-banner">
    <div>
        <h1>PILIH PAKET YANG ANDA SUKAI</h1>
        <p>pilihan paket yang mungkin anda sukai</p>
    </div>

    <ul class="nav package-tabs">
        <li class="nav-item">
            <button class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#reguler"
                type="button">
                REGULER
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#custom"
                type="button">
                CUSTOM
            </button>
        </li>
    </ul>
</div>

<div class="tab-content package-content">

    {{-- TAB REGULER --}}
    <div class="tab-pane fade show active" id="reguler">
        <div class="row g-4">

            @forelse ($packages as $package)
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <div class="card package-card">

                        <img src="{{ asset('img/' . $package->pict_package) }}"
                            alt="{{ $package->package }}">

                        <div class="card-body">
                            <h5 class="fw-bold text-center">
                                {{ $package->package }}
                            </h5>

                            <p class="text-muted text-center">
                                {{ $package->desc_package }}
                            </p>

                            <div class="package-price">
                                Rp{{ number_format($package->price, 0, ',', '.') }}
                            </div>

                            <a href="#" class="package-detail">
                                Detail
                            </a>

                            <a href="{{ route('booking.form', ['package' => $package->id_package]) }}" class="btn btn-success mt-2">
                                Pesan
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-light">
                        Belum ada paket reguler yang tersedia.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

    {{-- TAB CUSTOM --}}
    <div class="tab-pane fade" id="custom">
        <div class="custom-content">
            <div class="container py-5">

                {{-- BARIS PERTAMA --}}
                <div class="row g-4 mb-5">

                    @php
                        $steps = [
                            [
                                'number' => 1,
                                'title' => 'Hubungi Contact Person',
                                'desc' => 'Ceritakan konsep dan kebutuhanmu.'
                            ],
                            [
                                'number' => 2,
                                'title' => 'Admin Membuat Paketmu',
                                'desc' => 'Admin membuat paket custom berdasarkan permintaanmu.'
                            ],
                            [
                                'number' => 3,
                                'title' => 'Terima Kode Paket Custom',
                                'desc' => 'Admin memberikanmu kode paket custom tersebut.'
                            ],
                            [
                                'number' => 4,
                                'title' => 'Pesan di Form',
                                'desc' => 'Pilih paket custom dan masukkan kodenya pada form pemesanan.'
                            ],
                        ];
                    @endphp

                    @foreach ($steps as $step)
                        <div class="col-xl-3 col-md-6 col-12">
                            <div class="custom-step-card">
                                <div class="step-number">
                                    {{ $step['number'] }}
                                </div>

                                <h4>{{ $step['title'] }}</h4>
                                <p>{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- BARIS KEDUA --}}
                <div class="row g-4">

                    {{-- CONTACT PERSON --}}
                    <div class="col-lg-6 col-12">
                        <div class="custom-info-card">
                            <h2>Contact Person</h2>

                            <div class="contact-list">

                                <a href="https://www.instagram.com/3pixlab/"
                                    target="_blank"
                                    class="contact-link">
                                    <i class="bi bi-instagram"></i>
                                    <span>@3pixlab</span>
                                </a>

                                <hr>

                                <a href="https://wa.me/6285249917534"
                                    target="_blank"
                                    class="contact-link">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>+62 852-4991-7534 (Admin Zauza)</span>
                                </a>

                                <a href="https://www.instagram.com/zra_photo_/"
                                    target="_blank"
                                    class="contact-link">
                                    <i class="bi bi-instagram"></i>
                                    <span>@zra_photo (Admin Zauza)</span>
                                </a>

                            </div>
                        </div>
                    </div>

                    {{-- ORDER BOOKING --}}
                    <div class="col-lg-6 col-12">
                        <div class="custom-info-card">
                            <h2>Punya Kode Custom?</h2>

                            <a href="{{ url('/booking') }}"
                                class="btn btn-outline-dark custom-order-btn">
                                Order Booking
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

</div>

@include('parts.footer1')

@endsection