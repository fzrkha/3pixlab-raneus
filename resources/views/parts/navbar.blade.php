<style>
        .navbar-main {
            background-color: #FFFFFF;
            border-bottom: 5px solid var(--main-blue);
            margin: 15px 0 30px !important;
            position: sticky;
            top: 15px;
            z-index: 1020;
        }

        .navbar-main .navbar-brand {
            color: var(--main-blue);
            font-size: 18px;
            letter-spacing: 1px;
        }

        .navbar-main .nav-link {
            color: var(--main-blue);
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .navbar-main .nav-link:hover,
        .navbar-main .nav-link.active {
            color: var(--main-pink);
        }
    </style>

    <nav class="navbar navbar-expand-lg navbar-main">
        <div class="container-fluid px-4">

            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="/">
                3PIXLAB
            </a>

            <!-- Toggle Mobile -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav mx-auto gap-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('booking*') ? 'active' : '' }}" href="/booking">BOOKING</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('package*') ? 'active' : '' }}" href="/package">PACKAGE</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('check*') ? 'active' : '' }}" href="{{ route('booking.check') }}">CHECK</a>
                    </li>

                    @if (Auth::check() && in_array(Auth::user()->level, ['admin', 'superadmin']))
                        <li class="nav-item">
                            <a href="/admin" class="nav-link active"><b>ADMIN</b></a>
                        </li>
                    @endif
                </ul>
            </div>

        </div>
    </nav>