@include('layouts.main')
@section('container')

    <body>
        <div class="header">
            <div class="background">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>

            <div class="headerHomeMenu">
                <div class="textWelcome">
                    <div class="headerSection d-flex justify-content-center pt-5">
                        <h1 class="title">
                            Welcome to SMK MERDEKA - Your Gateway to School Information!
                        </h1>
                    </div>
                    <div class="animationText d-flex justify-content-center">
                        <h2 id="animatedText" class="animatedText">SMK PUSAT KEUNGGULAN</h2>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Sambutan Kepala Sekolah -->
                <div class="container my-5">
                    <div class="row align-items-center">

                        <!-- Teks Sambutan -->
                        <div class="col-md-8">
                            <h3 class="kepsek-heading">| Sambutan Kepala Sekolah</h3>
                            <div class="kepsek-text mt-3">
                                <p>
                                    Assalamu’alaikum warahmatullahi wabarakatuh,
                                    Puji syukur kita panjatkan ke hadirat Allah SWT atas segala rahmat dan karunia-Nya.
                                    Website ini hadir sebagai sarana informasi dan komunikasi sekolah dengan peserta didik,
                                    orang tua, guru, dan masyarakat luas.
                                </p>
                                <p>
                                    Kami berkomitmen menjadikan SMK MERDEKA sebagai sekolah yang unggul dalam
                                    prestasi akademik maupun non-akademik, berkarakter, dan mampu bersaing di era global.
                                </p>
                                <p class="fw-semibold">Wassalamu’alaikum warahmatullahi wabarakatuh.</p>
                                <p class="mt-4 fw-semibold">Drs. Budi Santoso, M.Pd<br><small>Kepala Sekolah</small></p>
                            </div>
                        </div>

                        <!-- Foto Kepala Sekolah -->
                        <div class="col-md-4">
                            <div class="kepsek-photo-box">
                                <img src="https://via.placeholder.com/400x500" alt="Foto Kepala Sekolah"
                                    class="kepsek-photo">
                            </div>
                        </div>

                    </div>
                </div>

                <hr class="my-4">

                <div class="container-fluid my-5 px-0">
                    <div class="row justify-content-center">
                        <!-- Teks Sambutan -->
                        <div class="col-md-8 px-4">
                            <h3 class="kepsek-heading">| SMK MERDEKA PUSAT KEUNGGULAN</h3>
                            <div class="kepsek-text mt-3 text-justify">
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam quae modi blanditiis
                                    voluptatibus autem tenetur, omnis quasi illum deserunt recusandae quo obcaecati ullam
                                    distinctio suscipit accusamus nobis et ipsum dolor!
                                </p>
                                <p>
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi quidem aperiam autem
                                    consectetur nulla, veniam voluptatem, vero facere, nostrum eaque quibusdam quis a sunt
                                    sapiente. Nulla deserunt officia rerum dolores.
                                </p>
                                <p class="fw-semibold">Wassalamu’alaikum warahmatullahi wabarakatuh.</p>
                                <p class="mt-4 fw-semibold">
                                    Drs. Budi Santoso, M.Pd <br />
                                    <small>Kepala Sekolah</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container my-4 pt-2">
                    <div class="row g-4">
                        <!-- Card 1 -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card">
                                <div class="card__shine"></div>
                                <div class="card__glow"></div>
                                <div class="card__content">
                                    <div class="card__image"
                                        style="background-image: url('https://via.placeholder.com/400x250');">
                                    </div>
                                    <div class="card__text">
                                        <p class="card__title">Judul Kegiatan 1</p>
                                        <p class="card__description">Deskripsi singkat tentang kegiatan ini.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card">
                                <div class="card__shine"></div>
                                <div class="card__glow"></div>
                                <div class="card__content">
                                    <div class="card__image"></div> <!-- contoh tanpa gambar -->
                                    <div class="card__text">
                                        <p class="card__title">Judul Kegiatan 2</p>
                                        <p class="card__description">Kegiatan kedua dengan detail singkat.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card">
                                <div class="card__shine"></div>
                                <div class="card__glow"></div>
                                <div class="card__content">
                                    <div class="card__image"></div> <!-- contoh tanpa gambar -->
                                    <div class="card__text">
                                        <p class="card__title">Judul Kegiatan 2</p>
                                        <p class="card__description">Kegiatan kedua dengan detail singkat.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card">
                                <div class="card__shine"></div>
                                <div class="card__glow"></div>
                                <div class="card__content">
                                    <div class="card__image"></div> <!-- contoh tanpa gambar -->
                                    <div class="card__text">
                                        <p class="card__title">Judul Kegiatan 2</p>
                                        <p class="card__description">Kegiatan kedua dengan detail singkat.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </body>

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
