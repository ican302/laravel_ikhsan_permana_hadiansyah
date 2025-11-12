<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm py-2">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center text-primary" href="{{ route('dashboard') }}">
            <i class="bi bi-hospital-fill fs-4 me-2"></i>
            <span class="d-md-inline">Laravel Test</span>
        </a>

        <button class="btn btn-outline-primary d-md-none" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
            <i class="bi bi-list fs-4"></i>
        </button>

        <ul class="nav justify-content-center flex-grow-1 d-none d-md-flex">
            <li class="nav-item mx-3">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'fw-semibold text-primary border-bottom border-primary' : 'text-secondary' }}"
                    href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                </a>
            </li>
            <li class="nav-item mx-3">
                <a class="nav-link {{ request()->routeIs('rumahsakit.*') ? 'fw-semibold text-primary border-bottom border-primary' : 'text-secondary' }}"
                    href="{{ route('rumahsakit.index') }}">
                    <i class="bi bi-hospital me-1"></i>Rumah Sakit
                </a>
            </li>
            <li class="nav-item mx-3">
                <a class="nav-link {{ request()->routeIs('pasien.*') ? 'fw-semibold text-primary border-bottom border-primary' : 'text-secondary' }}"
                    href="{{ route('pasien.index') }}">
                    <i class="bi bi-people me-1"></i>Pasien
                </a>
            </li>
        </ul>

        <div class="d-flex align-items-center ms-auto d-none d-md-flex">
            <div class="dropdown">
                <a class="btn btn-sm btn-outline-primary d-flex align-items-center" href="#" role="button"
                    id="userDropdownDesktop" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="me-2 small">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=0D6EFD&color=fff"
                            alt="avatar" class="rounded-circle" width="32" height="32">
                    </span>
                    <span class="me-1">{{ Auth::user()->name ?? (Auth::user()->nama ?? 'User') }}</span>
                    <i class="bi bi-chevron-down ms-1"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdownDesktop">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>
                            Profil
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i
                                    class="bi bi-box-arrow-right me-2"></i>
                                Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileMenuLabel">
            <i class="bi bi-hospital-fill me-2 text-primary"></i>Laravel Test
        </h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <hr>
    <div class="offcanvas-body">
        <div class="d-flex align-items-center mb-3">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=0D6EFD&color=fff"
                alt="avatar" class="rounded-circle me-3" width="48" height="48">
            <div>
                <div class="fw-semibold">{{ Auth::user()->nama }}</div>
                <small class="text-muted">{{ Auth::user()->username }}</small>
            </div>
        </div>
        <hr>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-1">
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('rumahsakit.index') }}"
                    class="nav-link {{ request()->routeIs('rumahsakit.*') ? 'active' : '' }}">
                    <i class="bi bi-hospital me-2"></i> Rumah Sakit
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('pasien.index') }}"
                    class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Pasien
                </a>
            </li>
        </ul>

        <div class="mt-4">
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary w-100 mb-2">
                <i class="bi bi-person me-2"></i> Profil Saya
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</div>

<nav class="navbar fixed-bottom bg-white border-top d-md-none">
    <div class="container d-flex justify-content-between py-2">
        <a href="{{ route('dashboard') }}"
            class="text-center text-decoration-none {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-secondary' }}">
            <div><i class="bi bi-speedometer2 fs-5"></i></div>
            <small class="d-block">Dashboard</small>
        </a>

        <a href="{{ route('rumahsakit.index') }}"
            class="text-center text-decoration-none {{ request()->routeIs('rumahsakit.*') ? 'text-primary' : 'text-secondary' }}">
            <div><i class="bi bi-hospital fs-5"></i></div>
            <small class="d-block">RS</small>
        </a>

        <a href="{{ route('pasien.index') }}"
            class="text-center text-decoration-none {{ request()->routeIs('pasien.*') ? 'text-primary' : 'text-secondary' }}">
            <div><i class="bi bi-people fs-5"></i></div>
            <small class="d-block">Pasien</small>
        </a>

        <a href="#" class="text-center text-decoration-none" data-bs-toggle="offcanvas"
            data-bs-target="#mobileMenu">
            <div><i class="bi bi-list fs-5"></i></div>
            <small class="d-block">Menu</small>
        </a>
    </div>
</nav>
