@extends('layouts.main')
@section('container')
    <!-- News Section -->
    <section id="news" class="py-5 bg-light">
        <div class="container">
            <h3 class="text-center fw-bold mb-4">Berita Terkini</h3>

            <div class="row">
                @foreach ($berita as $news)
                    <div class="col-md-4 mb-3">
                        <div class="card shadow h-100">
                            <img src="{{ asset('storage/' . $news->foto) }}" class="card-img-top" alt="{{ $news->judul }}">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $news->judul }}</h5>
                                <p class="card-text">{{ Str::limit($news->deskripsi, 100) }}</p>

                                <!-- Tombol di satu baris -->
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary btn-sm flex-fill" data-bs-toggle="modal"
                                        data-bs-target="#modalBerita{{ $news->id }}">
                                        Baca Selengkapnya
                                    </a>

                                    @auth
                                        @if (auth()->user()->role === 'admin')
                                            <button class="btn btn-warning btn-sm flex-fill" data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $news->id }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('berita.delete', $news->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Modal detail berita --}}
                    <div class="modal fade" id="modalBerita{{ $news->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">{{ $news->judul }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="{{ asset('storage/' . $news->foto) }}" class="img-fluid mb-3 rounded shadow"
                                        alt="{{ $news->judul }}">
                                    <p>{{ $news->deskripsi }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal edit berita (admin) --}}
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <div class="modal fade" id="modalEdit{{ $news->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('berita.update', $news->id) }}" method="POST"
                                        enctype="multipart/form-data" class="modal-content">
                                        @csrf
                                        {{-- hapus @method('PUT') karena route pakai POST --}}
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Berita</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Judul</label>
                                                <input type="text" name="judul" value="{{ $news->judul }}"
                                                    class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Foto</label>
                                                <input type="file" name="foto" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control">{{ $news->deskripsi }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endauth
                @endforeach
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-5">
        <div class="container">
            <h3 class="text-center fw-bold mb-4">Galeri Kegiatan</h3>

            <div class="row g-3">
                @foreach ($berita as $news)
                    <div class="col-md-4">
                        <div class="card shadow h-100">
                            <img src="{{ asset('storage/' . $news->foto) }}" class="card-img-top"
                                alt="{{ $news->judul }}">
                            <div class="card-body">
                                <h6 class="card-title text-truncate">{{ $news->judul }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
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


    {{-- Modal tambah berita (admin) --}}
    @auth
        @if (auth()->user()->role === 'admin')
            <div class="modal fade" id="modalTambah" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data"
                        class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Berita</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Judul</label>
                                <input type="text" name="judul" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Foto</label>
                                <input type="file" name="foto" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endauth
@endsection
