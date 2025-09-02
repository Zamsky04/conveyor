<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/dashboard" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/logo/Aero.png') }}" width="40">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">{{ Auth::user()->role }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ \Route::is('dashboard.dashboard') ? 'active' : '' }}">
            <a class="menu-link" href="/dashboard">
                <i class="menu-icon tf-icons bx bxs-dashboard"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <!-- Conveyor -->
        <li class="menu-item {{ \Route::is('dashboard.conveyor.index') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('conveyors.index') }}">
                <i class="menu-icon tf-icons bx bxs-dashboard"></i>
                <div data-i18n="Analytics">Conveyor</div>
            </a>
        </li>

        <!-- Portofolio -->
        <li class="menu-item {{ \Route::is('dashboard.portofolio.index') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('portofolios.index') }}">
                <i class="menu-icon tf-icons bx bxs-dashboard"></i>
                <div data-i18n="Analytics">Portofolio</div>
            </a>
        </li>

        <!-- Divider -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Website</span>
        </li>

        <!-- Lihat Website -->
        {{-- <li class="menu-item">
            <a href="{{ route('welcome') }}" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-globe"></i>
                <div data-i18n="Website">Lihat Website</div>
            </a>
        </li> --}}
    </ul>
</aside>
