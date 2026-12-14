<style>
    .sidebar-admin {
        width: 230px;
        min-height: 100vh;
        background-color: #E63F89;
        color: #FFFFFF;
        border-radius: 0 80px 80px 0;
        padding: 35px 20px;
    }

    .sidebar-admin .offcanvas-body {
        padding: 0;
    }

    .sidebar-logo {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 25px;
        padding-left: 15px;
        color: #FFFFFF;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        color: #FFFFFF;
        text-decoration: none;
        font-size: 13px;
        border-radius: 10px;
        transition: 0.2s;
    }

    .sidebar-link i {
        font-size: 16px;
    }

    .sidebar-link:hover,
    .sidebar-link.active {
        background-color: #FFFFFF;
        color: var(--main-pink);
    }

    .sidebar-divider {
        border: 0;
        border-top: 3px solid rgb(255, 255, 255);
        margin: 10px 0;
    }

    /* Tampilan Desktop */
    @media (min-width: 992px) {
        .sidebar-admin {
            position: fixed;
            top: 0;
            left: 0;
            width: 230px;
            height: 100vh;
            min-height: 100vh;
            overflow-y: auto;
            z-index: 1030;

            background-color: #E63F89 !important;
        }
    }

    /* Tampilan Mobile */
    @media (max-width: 991.98px) {
        .sidebar-admin {
            width: 260px;
            min-height: 100vh;
            border-radius: 0 30px 30px 0;
            padding: 25px 20px;
        }

        .sidebar-admin .offcanvas-header {
            padding: 0 0 20px;
            color: #FFFFFF;
        }

        .sidebar-admin .btn-close {
            filter: brightness(0) invert(1);
        }
    }
</style>

<div class="offcanvas-lg offcanvas-start sidebar-admin"
     tabindex="-1"
     id="adminSidebar"
     aria-labelledby="adminSidebarLabel">

    {{-- Header Mobile --}}
    <div class="offcanvas-header d-lg-none">

        <button type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                data-bs-target="#adminSidebar"
                aria-label="Close">
        </button>
    </div>

    <div class="offcanvas-body d-flex flex-column">

        {{-- Logo --}}
        <h3 class="sidebar-logo">3PIXLAB</h3>

        {{-- Menu --}}
        <nav class="sidebar-menu">

            <a href="/admin" class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>

            <a href="/admin/request" class="sidebar-link {{ request()->is('admin/request*') ? 'active' : '' }}">
                <i class="bi bi-envelope-paper"></i>
                <span>Request Booking</span>
            </a>

            <a href="/admin/booking" class="sidebar-link {{ request()->is('admin/booking*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i>
                <span>Booking</span>
            </a>

            <a href="/admin/pesanan-diterima" class="sidebar-link {{ request()->is('admin/pesanan-diterima*') ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i>
                <span>Pesanan Diterima</span>
            </a>

            <a href="/admin/pesanan-ditolak" class="sidebar-link {{ request()->is('admin/pesanan-ditolak*') ? 'active' : '' }}">
                <i class="bi bi-dash-circle"></i>
                <span>Pesanan Ditolak</span>
            </a>

            <a href="/admin/event" class="sidebar-link {{ request()->is('admin/event*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i>
                <span>Event</span>
            </a>

            <a href="/admin/package" class="sidebar-link {{ request()->is('admin/package*') ? 'active' : '' }}">
                <i class="bi bi-box"></i>
                <span>Paket</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="bi bi-journal-text"></i>
                <span>Laporan</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="bi bi-person"></i>
                <span>Profil Saya</span>
            </a>

            <hr class="sidebar-divider">

            <a href="/admin/admins" class="sidebar-link {{ request()->is('admin/admins') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Manajemen Admin</span>
            </a>

            <a href="/logout" class="sidebar-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>
</div>

<button class="btn btn-light d-lg-none mb-3"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#adminSidebar"
        style="color:#ffffff;background-color:var(--main-pink)">
    <i class="bi bi-list fs-4"></i>
</button>