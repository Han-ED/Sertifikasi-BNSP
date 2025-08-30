@include('layouts.main')
@section('container')

 <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light text-white">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Hubungi Kami</h2>
                    <div class="title-divider bg-white mx-auto"></div>
                    <p class="lead">Kami siap menjawab semua pertanyaan Anda</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <form id="contactForm" class="contact-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control form-control-lg" id="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <input type="text" class="form-control form-control-lg" id="subject" required>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control form-control-lg" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 py-2">Kirim Pesan</button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <div class="ps-lg-5">
                        <h3 class="h4 fw-bold mb-4">Informasi Kontak</h3>

                        <div class="d-flex align-items-start mb-4">
                            <div class="me-4 mt-2">
                                <i class="fas fa-map-marker-alt fa-lg text-primary"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold">Alamat</h5>
                                <p class="mb-0">Jl. Pendidikan No. 123, Jakarta Selatan</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="me-4 mt-2">
                                <i class="fas fa-phone fa-lg text-primary"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold">Telepon</h5>
                                <p class="mb-0">(021) 1234-5678</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="me-4 mt-2">
                                <i class="fas fa-envelope fa-lg text-primary"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold">Email</h5>
                                <p class="mb-0">info@smkmerdeka.sch.id</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <h5 class="fw-semibold mb-3">Ikuti Kami</h5>
                            <div class="d-flex gap-3">
                                <a href="#" class="social-icon"><i class="fab fa-facebook-f fa-lg"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-twitter fa-lg"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-instagram fa-lg"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-youtube fa-lg"></i></a>
                            </div>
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
