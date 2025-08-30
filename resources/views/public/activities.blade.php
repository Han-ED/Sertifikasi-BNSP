@include('layouts.main')
@section('container')

 <!-- Activities Section -->
    <section id="activities" class="py-5">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Kegiatan Sekolah</h2>
                    <div class="title-divider mx-auto"></div>
                    <p class="lead">Berbagai kegiatan untuk mengembangkan potensi siswa</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card activity-card h-100 border-0 shadow-hover">
                        <div class="card-body text-center p-4">
                            <div class="activity-icon mb-4">
                                <i class="fas fa-book-reader fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 fw-bold mb-3">Kegiatan Akademik</h3>
                            <p class="text-muted">Program pembelajaran yang dirancang untuk mengembangkan kemampuan intelektual siswa melalui metode pembelajaran yang inovatif.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card activity-card h-100 border-0 shadow-hover">
                        <div class="card-body text-center p-4">
                            <div class="activity-icon mb-4">
                                <i class="fas fa-paint-brush fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 fw-bold mb-3">Ekstrakurikuler</h3>
                            <p class="text-muted">Beragam kegiatan ekstrakurikuler untuk mengembangkan bakat dan minat siswa di bidang seni, olahraga, sains, dan teknologi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card activity-card h-100 border-0 shadow-hover">
                        <div class="card-body text-center p-4">
                            <div class="activity-icon mb-4">
                                <i class="fas fa-hands-helping fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 fw-bold mb-3">Program Sosial</h3>
                            <p class="text-muted">Kegiatan sosial untuk menumbuhkan kepedulian siswa terhadap lingkungan sekitar dan masyarakat yang membutuhkan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Footer -->
<footer class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="text-dark mb-4">Tentang SMK MERDEKA</h5>
                <p class="text-secondary">SMK unggulan yang berkomitmen untuk memberikan pendidikan terbaik dan mencetak generasi penerus bangsa yang berkarakter dan berprestasi.</p>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                <h5 class="text-dark mb-4">Tautan Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#home" class="text-secondary text-decoration-none">Beranda</a></li>
                    <li class="mb-2"><a href="#about" class="text-secondary text-decoration-none">Tentang Kami</a></li>
                    <li class="mb-2"><a href="#activities" class="text-secondary text-decoration-none">Kegiatan</a></li>
                    <li class="mb-2"><a href="#news" class="text-secondary text-decoration-none">Berita</a></li>
                    <li class="mb-2"><a href="#contact" class="text-secondary text-decoration-none">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                <h5 class="text-dark mb-4">Jam Operasional</h5>
                <ul class="list-unstyled text-secondary">
                    <li class="mb-2">Senin - Jumat: 07:00 - 16:00</li>
                    <li class="mb-2">Sabtu: 08:00 - 12:00</li>
                    <li>Minggu: Tutup</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5 class="text-dark mb-4">Newsletter</h5>
                <p class="text-secondary">Berlangganan newsletter untuk mendapatkan informasi terbaru</p>
                <form>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Email Anda">
                        <button class="btn btn-primary" type="button">Berlangganan</button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="my-5 border-secondary">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-secondary mb-0">&copy; 2023 SMK MERDEKA. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="text-secondary">
                    <a href="#" class="text-secondary text-decoration-none me-3">Kebijakan Privasi</a>
                    <a href="#" class="text-secondary text-decoration-none">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>
