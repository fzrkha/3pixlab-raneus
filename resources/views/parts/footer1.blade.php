    <style>
        .footer-main {
            position: relative;
            background-color: #FFFFFF;
            color: var(--main-blue);
            padding: 70px 0 0px;
            margin-top: 30px;
        }

        /* Pola awan */
        .footer-main::before {
            content: "";
            position: absolute;
            top: -30px;
            left: 0;
            width: 100%;
            height: 35px;

            background: radial-gradient(
                ellipse 40px 35px at 40px 35px,
                #FFFFFF 98%,
                transparent 100%
            );

            background-size: 80px 35px;
            background-repeat: repeat-x;
        }

        .footer-main .footer-logo {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .footer-main h6 {
            font-weight: 700;
            margin-bottom: 18px;
        }

        .footer-main p {
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 10px;
        }

        .footer-main a {
            text-decoration:none;
            color:var(--main-blue);
        }

        .footer-bottom {
            background-color: var(--main-pink);
            color: #FFFFFF;
            text-align: center;
            padding: 12px 0;
            margin-top: 40px;
        }

        .footer-bottom p {
            font-size: 12px;
            font-weight: 700;
            margin: 0;
        }
    </style>

    <footer class="footer-main mt-5">
        <div class="container-fluid px-4 px-lg-5">
            <div class="row">

                <!-- Identitas Studio -->
                <div class="col-lg-4 mb-4">
                    <h2 class="footer-logo">3PIXLAB</h2>
                    <p>
                        Jasa Foto Potret, Pasangan, Dan Keluarga.
                    </p>
                </div>

                <!-- Kontak -->
                <div class="col-lg-4 mb-4">
                    <h6>Alamat & Kontak</h6>
                    <p>
                        Jl. Jalur Sutera Bar. No. Kav. 21,
                        Panunggangan, Kec. Pinang,
                        Kota Tangerang, Banten 15143
                    </p>

                    <p>
                        09.00 WIB - 16.00 WIB
                    </p>

                    <p>
                        <a href="https://www.instagram.com/3pixlab/"
                                target="_blank">
                            <i class="bi bi-instagram"></i>
                            <span>@3pixlab</span>
                        </a>
                    </p>

                    <p>
                        <a href="https://wa.me/6285249917534"
                                target="_blank">
                            <i class="bi bi-whatsapp"></i>
                            <span>+62 852-4991-7534 (Admin Zauza)</span>
                        </a><br>

                        <a href="https://www.instagram.com/zra_photo_/"
                                target="_blank">
                            <i class="bi bi-instagram"></i>
                            <span>@zra_photo (Admin Zauza)</span>
                        </a>
                    </p>
                </div>

                <!-- Kebijakan Refund -->
                <div class="col-lg-4 mb-4 text-danger">
                    <h6>Kebijakan Pemesanan</h6>
                    <p>Uang Muka / DP (<i>Down Payment</i>): 30% dari harga asli</p>
                    <p><b>Tidak Dapat Melakukan <i>Reschedule</i></b></p>
                    <p>Pembatalan <i>Request Booking</i> oleh Pihak Klien: 100% Pengembalian Dana</p>
                    <p>Pembatalan <i>Request Booking</i> oleh Pihak 3pixlab: 100% Pengembalian Dana</p>
                    <p>Pembatalan <i>Booking</i> oleh Pihak Klien: <b>Tidak Ada Pengembalian Dana</b></p>
                    <p>Pembatalan <i>Booking</i> oleh Pihak 3pixlab: 100% Pengembalian Dana</p>
                </div>

            </div>
        </div>

        <div class="footer-bottom">
            <p class="mb-0">
                @if (date('Y') == 2026)
                    &copy;2026 3pixlab &times; Raneus Team
                @else
                    &copy;2026-{{ date('Y') }} 3pixlab &times; Raneus Team
                @endif
            </p>
        </div>
    </footer>