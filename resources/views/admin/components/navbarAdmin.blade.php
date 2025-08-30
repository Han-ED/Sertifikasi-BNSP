<body class="admin-dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="fas fa-graduation-cap me-2"></i>
                <span>SMK MERDEKA</span>
            </div>
            <div class="sidebar-toggler">
                <i class="fas fa-bars"></i>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?name=Admin&background=3F51B5&color=fff" alt="Admin">
            </div>
            <div class="user-info">
                <div class="user-name">Admin User</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item active">
                    <a href="dashboard.html">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage-siswa.html">
                        <i class="fas fa-users"></i>
                        <span>Kelola Siswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#">
                        <i class="fas fa-book"></i>
                        <span>Kelola Mata Pelajaran</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <span>Kembali ke Website</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#">
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <div class="text-end mb-3">
                                    <button class="btn text-red" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                        <a href="{{route('berita.create')}}"> + Tambah Berita</a>
                                    </button>
                                </div>
                            @endif
                        @endauth
                    </a>
                </li <li class="nav-divider">
                </li>
            </ul>
        </nav>
    </div>
