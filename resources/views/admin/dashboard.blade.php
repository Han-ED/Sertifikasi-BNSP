@include('admin.layouts.mainAdmin')
@section('container')

  <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">Dashboard Admin</h1>
            </div>
            <div class="topbar-right">
                <div class="notifications">
                    <button class="notification-btn">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                </div>
                <div class="user-menu">
                    <button class="user-menu-btn">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=3F51B5&color=fff" alt="Admin">
                        <span>Admin User</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="content">
            <div class="container-fluid">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="ms-auto">
                                        <h2 class="stats-number">1,250</h2>
                                        <p class="stats-label">Total Siswa</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-primary-dark">
                                <a href="manage-siswa.html" class="text-white">
                                    Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <div class="ms-auto">
                                        <h2 class="stats-number">85%</h2>
                                        <p class="stats-label">Kehadiran</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-success-dark">
                                <a href="#" class="text-white">
                                    Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="ms-auto">
                                        <h2 class="stats-number">25</h2>
                                        <p class="stats-label">Mata Pelajaran</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-warning-dark">
                                <a href="#" class="text-white">
                                    Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                    <div class="ms-auto">
                                        <h2 class="stats-number">45</h2>
                                        <p class="stats-label">Guru</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-info-dark">
                                <a href="#" class="text-white">
                                    Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts and Recent Activities -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Statistik Siswa per Kelas</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="studentChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Aktivitas Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <div class="activity-list">
                                    <div class="activity-item">
                                        <div class="activity-icon bg-primary">
                                            <i class="fas fa-user-plus"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h6>Siswa Baru Terdaftar</h6>
                                            <p>Budi Santoso mendaftar di kelas 10 IPA</p>
                                            <span class="activity-time">2 jam yang lalu</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-success">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h6>Pembayaran Diterima</h6>
                                            <p>Pembayaran SPP untuk bulan November</p>
                                            <span class="activity-time">5 jam yang lalu</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-warning">
                                            <i class="fas fa-exclamation-circle"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h6>Izin Tidak Masuk</h6>
                                            <p>Andi Pratama izin tidak masuk hari ini</p>
                                            <span class="activity-time">8 jam yang lalu</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-info">
                                            <i class="fas fa-book"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h6>Nilai Diupdate</h6>
                                            <p>Nilai matematika kelas 12 IPS telah diupdate</p>
                                            <span class="activity-time">1 hari yang lalu</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Students -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title">Siswa Terbaru</h5>
                                <a href="manage-siswa.html" class="btn btn-primary btn-sm">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Kelas</th>
                                                <th>Jurusan</th>
                                                <th>Tanggal Daftar</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=3F51B5&color=fff" alt="Budi Santoso" class="avatar-sm rounded-circle me-2">
                                                        <div>Budi Santoso</div>
                                                    </div>
                                                </td>
                                                <td>10</td>
                                                <td>IPA</td>
                                                <td>15 Nov 2023</td>
                                                <td><span class="badge bg-success">Aktif</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=Siti+Rahayu&background=FF4081&color=fff" alt="Siti Rahayu" class="avatar-sm rounded-circle me-2">
                                                        <div>Siti Rahayu</div>
                                                    </div>
                                                </td>
                                                <td>11</td>
                                                <td>IPS</td>
                                                <td>14 Nov 2023</td>
                                                <td><span class="badge bg-success">Aktif</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=Andi+Pratama&background=4CAF50&color=fff" alt="Andi Pratama" class="avatar-sm rounded-circle me-2">
                                                        <div>Andi Pratama</div>
                                                    </div>
                                                </td>
                                                <td>12</td>
                                                <td>IPA</td>
                                                <td>13 Nov 2023</td>
                                                <td><span class="badge bg-warning">Pending</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=Rina+Wati&background=9C27B0&color=fff" alt="Rina Wati" class="avatar-sm rounded-circle me-2">
                                                        <div>Rina Wati</div>
                                                    </div>
                                                </td>
                                                <td>10</td>
                                                <td>Bahasa</td>
                                                <td>12 Nov 2023</td>
                                                <td><span class="badge bg-success">Aktif</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=Joko+Susilo&background=F44336&color=fff" alt="Joko Susilo" class="avatar-sm rounded-circle me-2">
                                                        <div>Joko Susilo</div>
                                                    </div>
                                                </td>
                                                <td>11</td>
                                                <td>IPA</td>
                                                <td>10 Nov 2023</td>
                                                <td><span class="badge bg-danger">Nonaktif</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; 2023 SMK MERDEKA. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <p class="mb-0">Version 1.0.0</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
