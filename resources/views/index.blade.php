
@extends('layouts.app')
@section('title', 'Home')
@section('content')

<style>
    :root {
        --main-blue: #394D96;
        --main-dark: #25356D;
    }

    /* Banner */
    .hero-section {
        position: relative;
        width: 100%;
        background-color: var(--main-blue);
        margin-bottom: 10px; 
    }

    .hero-image {
        display: block;
        width: 100%;
        height: auto;
        margin-top: -100px;
    }

    .hero-navbar {
        position: sticky;
        top: 0;
        width: 100%;
        z-index: 1020;
        margin-top: -60px;
        padding-top: 15px;
    }

    /* Tentang Kita */
    .about-section {
        background-color: var(--main-dark);
        color: white;
        min-height: 450px;
        padding: 100px;
    }

    .about-title {
        text-align: center;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .about-quote {
        max-width: 520px;
        margin: 0 auto 15px;
        font-family: Georgia, serif;
        font-size: 19px;
        line-height: 1.5;
    }

    .about-description {
        max-width: 210px;
        margin: 0 auto;
        font-size: 12px;
        line-height: 1.5;
    }

    @media (max-width: 575.98px) {
        .hero-section {
            min-height: 320px;
            margin-top: 100px;
        }

        .hero-content {
            min-height: 250px;
        }

        .about-section {
            padding: 55px 20px;
        }

        .about-quote {
            font-size: 16px;
        }
    }


    /* Gallery Section */
    .gallery-section {
        background-color: var(--main-pink, #E63F89);
        padding: 55px 5%;
    }

    .gallery-grid {
        max-width: 1100px;
        margin: auto;
        display: grid;
        grid-template-columns: 1fr 1.2fr 1fr;
        grid-template-rows: 430px 270px;
        gap: 45px;
        align-items: center;
    }

    .gallery-item {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
    }

    /* Ukuran frame foto portrait */
    .gallery-frame {
        position: relative;
        height: 400px;
        aspect-ratio: 3 / 4;
        max-width: 100%;
    }

    /* Foto tengah dibuat sedikit lebih besar */
    .gallery-item:nth-child(2) .gallery-frame {
        height: 430px;
    }

    /* Foto landscape */
    .gallery-item:nth-child(4) .gallery-frame {
        height: 250px;
        aspect-ratio: 5 / 3;
    }

    .gallery-frame img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Dekorasi sudut */
    .gallery-frame::before,
    .gallery-frame::after {
        content: '';
        position: absolute;
        width: 22px;
        height: 22px;
        pointer-events: none;
        z-index: 2;
    }

    .gallery-frame::before {
        top: -8px;
        right: -8px;
        border-top: 2px solid white;
        border-right: 2px solid white;
    }

    .gallery-frame::after {
        bottom: -8px;
        left: -8px;
        border-bottom: 2px solid white;
        border-left: 2px solid white;
    }

    /* Posisi foto */
    .gallery-item:nth-child(1) {
        grid-column: 1;
        grid-row: 1;
    }

    .gallery-item:nth-child(2) {
        grid-column: 2;
        grid-row: 1;
    }

    .gallery-item:nth-child(3) {
        grid-column: 3;
        grid-row: 1;
    }

    .gallery-item:nth-child(4) {
        grid-column: 2;
        grid-row: 2;
    }

    /* Responsive */
    @media (max-width: 575.98px) {
        .gallery-section {
            padding: 35px 15px;
        }

        .gallery-grid {
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 210px 210px;
            gap: 25px 15px;
        }

        .gallery-frame {
            height: 180px;
        }

        .gallery-item:nth-child(2) .gallery-frame {
            height: 200px;
        }

        .gallery-item:nth-child(4) .gallery-frame {
            height: 130px;
        }

        .gallery-item:nth-child(3) {
            grid-column: 1;
            grid-row: 2;
        }

        .gallery-item:nth-child(4) {
            grid-column: 2;
            grid-row: 2;
        }

        .gallery-frame::before,
        .gallery-frame::after {
            width: 16px;
            height: 16px;
        }
    }

    /* Cara Pesan */
    .order-section {
        background-color: var(--main-blue);
        color: white;
        padding: 110px 20px 70px;
        min-height: 370px;
    }

    .order-container {
        max-width: 1000px;
        margin: auto;
    }

    .order-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 50px;
    }

    .order-list li {
        border-bottom: 2px solid rgba(255, 255, 255, 0.8);
        padding: 18px 10px;
        font-size: 17px;
        line-height: 1.6;
    }

    .order-list li:first-child {
        border-top: 2px solid rgba(255, 255, 255, 0.8);
    }

    @media (max-width: 575.98px) {
        .order-section {
            padding: 65px 25px;
        }

        .order-title {
            font-size: 26px;
            margin-bottom: 35px;
        }

        .order-list li {
            font-size: 14px;
            padding: 15px 5px;
        }
    }
</style>

@include('parts.navbar')

<div class="hero-section">
    <img src="{{ asset('img/banner.jpeg') }}"
         class="hero-image"
         alt="3PIXLAB Banner">
</div>

<section class="about-section">
    <div class="container">

        <h2 class="about-title">
            Tentang <span class="fw-normal fst-italic">3pixlab</span>
        </h2>

        <p class="about-quote">
            3pixlab adalah ruang untuk mengabadikan cerita, perasaan,
            dan momen melalui sebuah karya visual.
            Kami percaya bahwa setiap kenangan memiliki
            cerita tersendiri yang layak untuk dikenang
            dan disimpan dengan cara yang istimewa.
        </p>

        <p class="about-description">
            "<i>We do not remember days, we remember moments.</i>"
            — Cesare Pavese
        </p>

    </div>
</section>


{{-- Gallery Section --}}
<section class="gallery-section">
    <div class="gallery-grid">

        <div class="gallery-item">
            <div class="gallery-frame">
                <img src="{{ asset('img/gallery1.jpeg') }}" alt="Gallery 1">
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-frame">
                <img src="{{ asset('img/gallery2.jpeg') }}" alt="Gallery 2">
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-frame">
                <img src="{{ asset('img/gallery3.jpeg') }}" alt="Gallery 3">
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-frame">
                <img src="{{ asset('img/gallery4.jpeg') }}" alt="Gallery 4">
            </div>
        </div>

    </div>
</section>



{{-- Cara Pesan --}}
<section class="order-section">
    <div class="order-container">

        <h2 class="order-title">Kebijakan Pemesanan</h2>

        <ul class="order-list">
            <li>Uang Muka / DP (<i>Down Payment</i>): 30% dari harga asli</li>
            <li><b>Tidak Dapat Melakukan <i>Reschedule</i></b></li>
            <li>Pembatalan <i>Request Booking</i> oleh <u>Pihak Klien</u>: 100% Pengembalian Dana</li>
            <li>Pembatalan <i>Request Booking</i> oleh Pihak 3pixlab: 100% Pengembalian Dana</li>
            <li>Pembatalan <i>Booking</i> oleh <u>Pihak Klien</u>: <b>Tidak Ada Pengembalian Dana</b></li>
            <li>Pembatalan <i>Booking</i> oleh Pihak 3pixlab: 100% Pengembalian Dana</li>
        </ul>

    </div>
</section>

@include('parts.wa-contact')
@include('parts.footer')

@endsection
