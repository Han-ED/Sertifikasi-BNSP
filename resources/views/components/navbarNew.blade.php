<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <i class="fas fa-graduation-cap me-2"></i>
            <span class="brand-text">SMK MERDEKA</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active disabled' : '' }}"
                        href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active disabled' : '' }}"
                        href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active disabled' : '' }}"
                        href="{{ route('about') }}">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('aktifitas') ? 'active disabled' : '' }}"
                        href="{{ route('aktifitas') }}">
                        Kegiatan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('news') ? 'active disabled' : '' }}"
                        href="{{ route('berita.get') }}">
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active disabled' : '' }}"
                        href="{{ route('contact') }}">
                        Kontak
                    </a>
                </li>

                <li class="nav-item">
                    @auth
                        <!-- User sudah login → tampilkan Admin -->
                        <a class="nav-link" href="{{ route('adminPage') }}">
                            Admin
                        </a>
                    @endauth
                </li>

                @auth
                    <li class="nav-item">
                        <form action="{{ route('auth.logout') }}" method="GET" class="d-inline">
                            @csrf
                            <button type="submit" class="btn nav-link border-0 bg-transparent text-white">
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
