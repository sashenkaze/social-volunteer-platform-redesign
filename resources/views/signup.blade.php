{{-- Register Page --}}
@extends('templates.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="modern-card rounded-custom shadow-custom"
                    style="
                        background: white;
                        padding: 40px;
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
                                <i class="fas fa-user-plus fa-2x gradient-text"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-3 display-5 gradient-text">
                            Buat Akun Baru
                        </h2>
                        <p class="text-muted">Bergabunglah dengan komunitas relawan kami</p>
                    </div>

                    <form method="POST" action="{{ route('signup.store') }}">
                        @csrf

                        {{-- Alert Messages --}}
                        @if (Session::get('failed'))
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
                                        <strong class="text-danger">{{ Session::get('failed') }}</strong>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        @endif

                        {{-- Name Inputs --}}
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-semibold text-dark mb-2" for="first_name">
                                    <i class="fas fa-user me-2" style="color: var(--primary-red);"></i>Nama Depan
                                </label>
                                @error('first_name')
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
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <input type="text" id="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        name="first_name" value="{{ old('first_name') }}"
                                        style="
                                            border: 1px solid var(--accent-pink);
                                            border-left: none;
                                            padding: 0.875rem;
                                            color: var(--text-dark);
                                           "
                                        placeholder="Masukkan nama depan" />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" for="last_name">
                                    <i class="fas fa-user me-2" style="color: var(--primary-red);"></i>Nama Belakang
                                </label>
                                @error('last_name')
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
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <input type="text" id="last_name"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        name="last_name" value="{{ old('last_name') }}"
                                        style="
                                            border: 1px solid var(--accent-pink);
                                            border-left: none;
                                            padding: 0.875rem;
                                            color: var(--text-dark);
                                           "
                                        placeholder="Masukkan nama belakang" />
                                </div>
                            </div>
                        </div>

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
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}"
                                    style="
                                        border: 1px solid var(--accent-pink);
                                        border-left: none;
                                        padding: 0.875rem;
                                        color: var(--text-dark);
                                       "
                                    placeholder="Masukkan email Anda" />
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
                                <input type="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"
                                    style="
                                        border: 1px solid var(--accent-pink);
                                        border-left: none;
                                        padding: 0.875rem;
                                        color: var(--text-dark);
                                        margin-bottom: 10px;
                                       "
                                    placeholder="Buat password yang kuat" />
                            </div>
                            <div class="form-text mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Gunakan minimal 8 karakter dengan kombinasi huruf
                                    dan angka
                                </small>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-lg fw-bold py-3 shadow-custom"
                                style="
                                        background: var(--gradient-primary);
                                        color: white;
                                        border: none;
                                        border-radius: 12px;
                                        transition: all 0.3s ease;
                                    ">
                                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                            </button>
                        </div>

                        {{-- Login Link --}}
                        <div class="text-center mb-4">
                            <p class="text-muted mb-2">Sudah punya akun?</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-danger px-4 fw-semibold rounded-custom"
                                style="
                                    border: 2px solid var(--primary-red);
                                    color: var(--primary-red);
                                    transition: all 0.3s ease;
                               ">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Akun
                            </a>
                        </div>

                        {{-- Divider --}}
                        <div class="position-relative my-4">
                            <hr style="border-color: var(--accent-pink);">
                            <div class="position-absolute top-50 start-50 translate-middle px-3 bg-white">
                                <span class="text-muted small">atau daftar dengan</span>
                            </div>
                        </div>

                        {{-- Social Register --}}
                        <div class="text-center">
                            <div class="d-flex justify-content-center gap-3 mb-3">
                                <button type="button" class="btn btn-floating btn-lg rounded-circle shadow-sm"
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

                                <button type="button" class="btn btn-floating btn-lg rounded-circle shadow-sm"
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

                                <button type="button" class="btn btn-floating btn-lg rounded-circle shadow-sm"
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

                                <button type="button" class="btn btn-floating btn-lg rounded-circle shadow-sm"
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
                            <p class="text-muted small">Daftar dengan akun sosial media Anda</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom styles untuk halaman register */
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

        /* Password strength indicator */
        .password-strength {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            margin-top: 4px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            background: var(--primary-red);
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        .password-strength-text {
            font-size: 0.75rem;
            margin-top: 2px;
        }

        /* Form validation styles */
        .is-invalid {
            border-color: var(--primary-red) !important;
        }

        .is-invalid:focus {
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !important;
        }
    </style>
@endsection
