{{-- Login Page --}}
@extends('templates.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="modern-card"
                     style="
                        background: white;
                        border-radius: 20px;
                        padding: 40px;
                        box-shadow: var(--shadow-lg);
                        border-top: 4px solid var(--primary-red);
                        backdrop-filter: blur(10px);
                     ">

                    {{-- Header --}}
                    <div class="text-center mb-5">
                        <div class="mb-4">
                            <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center"
                                 style="
                                    width: 80px;
                                    height: 80px;
                                    background: var(--accent-red-light);
                                    box-shadow: var(--shadow-sm);
                                 ">
                                <i class="fas fa-sign-in-alt fa-2x"
                                   style="
                                        background: var(--gradient-primary);
                                        -webkit-background-clip: text;
                                        background-clip: text;
                                        -webkit-text-fill-color: transparent;
                                   "></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-3 display-5 gradient-text">
                            Login ke Akun Anda
                        </h2>
                        <p class="text-muted">Masuk untuk mengakses platform relawan</p>
                    </div>

                    <form method="POST" action="{{ route('login.auth') }}">
                        @csrf

                        {{-- Alert Messages --}}
                        @if (Session::get('ok'))
                            <div class="alert alert-dismissible fade show mb-4 rounded-custom"
                                 style="
                                    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                                    border-left: 4px solid #28a745;
                                    box-shadow: var(--shadow-sm);
                                    padding: 1rem;
                                 ">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-3" style="font-size: 1.25rem;"></i>
                                    <div class="grow">
                                        <strong class="text-success">{{ Session::get('ok') }}</strong>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        @endif

                        @if (Session::get('error'))
                            <div class="alert alert-dismissible fade show mb-4 rounded-custom"
                                 style="
                                    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                                    border-left: 4px solid var(--primary-red-dark);
                                    box-shadow: var(--shadow-sm);
                                    padding: 1rem;
                                 ">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle text-danger me-3" style="font-size: 1.25rem;"></i>
                                    <div class="grow">
                                        <strong class="text-danger">{{ Session::get('error') }}</strong>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        @endif

                        {{-- Email Input --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-2" for="email">
                                <i class="fas fa-envelope me-2" style="color: var(--primary-red);"></i>Alamat Email
                            </label>
                            @error('email')
                                <small class="text-danger d-block mb-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </small>
                            @enderror
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-end-0"
                                      style="
                                        border: 1px solid var(--accent-pink);
                                        color: var(--primary-red);
                                        padding-left: 1rem;
                                      ">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="email"
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email"
                                       style="
                                        border: 1px solid var(--accent-pink);
                                        border-left: none;
                                        padding: 0.875rem;
                                        color: var(--text-dark);
                                       "
                                       placeholder="Masukkan email Anda"
                                       value="{{ old('email') }}"/>
                            </div>
                        </div>

                        {{-- Password Input --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-2" for="password">
                                <i class="fas fa-lock me-2" style="color: var(--primary-red);"></i>Password
                            </label>
                            @error('password')
                                <small class="text-danger d-block mb-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </small>
                            @enderror
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-end-0"
                                      style="
                                        border: 1px solid var(--accent-pink);
                                        color: var(--primary-red);
                                        padding-left: 1rem;
                                      ">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password"
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       style="
                                        border: 1px solid var(--accent-pink);
                                        border-left: none;
                                        padding: 0.875rem;
                                        color: var(--text-dark);
                                       "
                                       placeholder="Masukkan password Anda"/>
                            </div>
                        </div>

                        {{-- Remember Me & Forgot Password --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                       style="border-color: var(--primary-red); display: none;"
                                       {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" style="display: none" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                            <div>
                                <a href="#!"
                                   class="text-decoration-none fw-semibold"
                                   style="color: var(--primary-red); transition: color 0.3s ease;">
                                    <i class="fas fa-question-circle me-1"></i>Lupa Password?
                                </a>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-grid mb-4">
                            <button type="submit"
                                    class="btn btn-lg fw-bold py-3 shadow-custom"
                                    style="
                                        background: var(--gradient-primary);
                                        color: white;
                                        border: none;
                                        border-radius: 12px;
                                        transition: all 0.3s ease;
                                    ">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk
                            </button>
                        </div>

                        {{-- Register Link --}}
                        <div class="text-center mb-4">
                            <p class="text-muted mb-2">Belum punya akun?</p>
                            <a href="{{ route('signup') }}"
                               class="btn btn-outline-danger px-4 fw-semibold rounded-custom"
                               style="
                                    border: 2px solid var(--primary-red);
                                    color: var(--primary-red);
                                    transition: all 0.3s ease;
                               ">
                                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                            </a>
                        </div>

                        {{-- Divider --}}
                        <div class="position-relative my-4">
                            <hr style="border-color: var(--accent-pink);">
                            <div class="position-absolute top-50 start-50 translate-middle px-3 bg-white">
                                <span class="text-muted small">atau masuk dengan</span>
                            </div>
                        </div>

                        {{-- Social Login --}}
                        <div class="text-center">
                            <div class="d-flex justify-content-center gap-3 mb-3">
                                <button type="button"
                                        class="btn btn-floating btn-lg rounded-circle shadow-sm"
                                        style="
                                            background: #4267B2;
                                            color: white;
                                            border: none;
                                            transition: all 0.3s ease;
                                            width: 50px;
                                            height: 50px;
                                        ">
                                    <i class="fab fa-facebook-f"></i>
                                </button>

                                <button type="button"
                                        class="btn btn-floating btn-lg rounded-circle shadow-sm"
                                        style="
                                            background: #DB4437;
                                            color: white;
                                            border: none;
                                            transition: all 0.3s ease;
                                            width: 50px;
                                            height: 50px;
                                        ">
                                    <i class="fab fa-google"></i>
                                </button>

                                <button type="button"
                                        class="btn btn-floating btn-lg rounded-circle shadow-sm"
                                        style="
                                            background: #1DA1F2;
                                            color: white;
                                            border: none;
                                            transition: all 0.3s ease;
                                            width: 50px;
                                            height: 50px;
                                        ">
                                    <i class="fab fa-twitter"></i>
                                </button>

                                <button type="button"
                                        class="btn btn-floating btn-lg rounded-circle shadow-sm"
                                        style="
                                            background: #333;
                                            color: white;
                                            border: none;
                                            transition: all 0.3s ease;
                                            width: 50px;
                                            height: 50px;
                                        ">
                                    <i class="fab fa-github"></i>
                                </button>
                            </div>
                            <p class="text-muted small">Masuk dengan akun sosial media Anda</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom styles untuk halaman login */
        .modern-card {
            transition: transform 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-5px);
        }

        .icon-wrapper {
            transition: all 0.3s ease;
        }

        .icon-wrapper:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md) !important;
        }

        .form-control:focus {
            border-color: var(--primary-red-light) !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25) !important;
        }

        .btn-outline-danger:hover {
            background: var(--gradient-primary) !important;
            border-color: transparent !important;
            color: white !important;
        }

        .btn-floating:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md) !important;
        }

        /* Custom untuk checkbox */
        .form-check-input:checked {
            background-color: var(--primary-red);
            border-color: var(--primary-red);
        }

        /* Hover effects untuk links */
        a[style*="color: var(--primary-red);"]:hover {
            color: var(--primary-red-dark) !important;
        }
    </style>

    <script>
        // Tambahkan interaksi hover untuk tombol
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol login utama
            const loginBtn = document.querySelector('button[type="submit"]');
            if (loginBtn) {
                loginBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = 'var(--shadow-lg)';
                });
                loginBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });
            }

            // Tombol sosial media
            const socialBtns = document.querySelectorAll('.btn-floating');
            socialBtns.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            });

            // Link forgot password
            const forgotLink = document.querySelector('a[href="#!"]');
            if (forgotLink) {
                forgotLink.addEventListener('mouseenter', function() {
                    this.style.color = 'var(--primary-red-dark)';
                });
                forgotLink.addEventListener('mouseleave', function() {
                    this.style.color = 'var(--primary-red)';
                });
            }
        });
    </script>
@endsection
