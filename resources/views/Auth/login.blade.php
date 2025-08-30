@extends('layouts.main')

@section('container')
<section class="login-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="login-card shadow-custom">
                    <div class="login-card-body">

                        <div class="text-center mb-5">
                            <div class="login-icon bg-primary">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <h2 class="fw-bold mt-4">Login Area</h2>
                            <p class="text-muted">Masuk ke akun Anda untuk mengakses dashboard</p>
                        </div>

                        <form action="{{ route('auth.signIn') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                                </div>
                                <div class="invalid-feedback" id="emailError"></div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                                    <button type="button" class="input-group-text toggle-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback" id="passwordError"></div>
                            </div>

                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember">
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                                <a href="#forgotPasswordModal" data-bs-toggle="modal" class="text-decoration-none">Lupa password?</a>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill py-3">
                                    <span class="login-text">Login</span>
                                    <div class="spinner-border spinner-border-sm ms-2 d-none" role="status"></div>
                                </button>
                            </div>
                        </form>

                        <!-- Register Link -->
                        <div class="text-center mt-4">
                            <p class="mb-0">Belum punya akun?
                                <a href="#registerModal" data-bs-toggle="modal" class="fw-semibold">Daftar disini</a>
                            </p>
                        </div>

                        <!-- Divider -->
                        <div class="login-divider my-4">
                            <span>atau login dengan</span>
                        </div>

                        <!-- Social Login -->
                        <div class="d-grid gap-2 social-login">
                            <button type="button" class="btn btn-outline-primary rounded-pill">
                                <i class="fab fa-google me-2"></i> Google
                            </button>
                            <button type="button" class="btn btn-outline-primary rounded-pill">
                                <i class="fab fa-microsoft me-2"></i> Microsoft
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title">Lupa Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Masukkan email Anda untuk mereset password.</p>
                <form id="forgotPasswordForm">
                    <div class="mb-3">
                        <label for="resetEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="resetEmail" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill">Kirim Link Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
