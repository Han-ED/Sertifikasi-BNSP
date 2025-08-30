@include('layouts.main')
@section('container')

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold text-light mb-4">Selamat Datang di</h1>
                    <h1 class="display-4 fw-bold text-light mb-4">SMK MERDEKA</h1>
                    <p class="lead text-light mb-5">Mewujudkan Generasi Cerdas, Berkarakter, dan Berprestasi</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{route('about')}}" class="btn btn-light btn-lg rounded-pill px-4 py-2">Tentang Kami</a>
                        <a href="{{route('contact')}}" class="btn btn-outline-light btn-lg rounded-pill px-4 py-2">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-overlay"></div>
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
