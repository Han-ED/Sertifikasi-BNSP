@include('layouts.main')
@section('container')
 <!-- About Us Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Tentang Kami</h2>
                    <div class="title-divider mx-auto"></div>
                    <p class="lead">Mengenal lebih dekat visi, misi, dan nilai-nilai kami</p>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="about-image-container position-relative">
                        <img src="https://images.unsplash.com/photo-1588072432836-1007cd5797c1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Sekolah" class="img-fluid rounded shadow about-img-main">
                        <div class="about-img-secondary position-absolute top-0 start-0 rounded shadow"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-4">Visi dan Misi Sekolah</h3>
                    <div class="mb-4">
                        <h5 class="fw-semibold text-primary">Visi</h5>
                        <p>Menjadi lembaga pendidikan unggulan yang mencetak generasi berakhlak mulia, cerdas, kreatif, dan peduli lingkungan.</p>
                    </div>
                    <div>
                        <h5 class="fw-semibold text-primary">Misi</h5>
                        <ul class="list-unstyled">
                            <li class="d-flex mb-2">
                                <span class="me-3 text-success"><i class="fas fa-check-circle"></i></span>
                                <span>Menyelenggarakan pendidikan yang berkualitas dan berkarakter</span>
                            </li>
                            <li class="d-flex mb-2">
                                <span class="me-3 text-success"><i class="fas fa-check-circle"></i></span>
                                <span>Mengembangkan potensi peserta didik secara maksimal</span>
                            </li>
                            <li class="d-flex mb-2">
                                <span class="me-3 text-success"><i class="fas fa-check-circle"></i></span>
                                <span>Menumbuhkan semangat belajar sepanjang hayat</span>
                            </li>
                            <li class="d-flex mb-2">
                                <span class="me-3 text-success"><i class="fas fa-check-circle"></i></span>
                                <span>Membangun kerjasama yang harmonis antara sekolah, orang tua, dan masyarakat</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-danger text-white">
        <div class="container py-4">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="d-flex flex-column align-items-center">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-0" data-counter="1250">0</h3>
                        <p class="mb-0">Siswa</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="d-flex flex-column align-items-center">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-0" data-counter="85">0</h3>
                        <p class="mb-0">Guru</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="d-flex flex-column align-items-center">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-trophy fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-0" data-counter="120">0</h3>
                        <p class="mb-0">Prestasi</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="d-flex flex-column align-items-center">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-0" data-counter="25">0</h3>
                        <p class="mb-0">Kelas</p>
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
