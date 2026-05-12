@extends('templates.app')

@section('content')
    @php
        $names = explode(' ', $user->name, 2);
        $first = $names[0] ?? '';
        $last = $names[1] ?? '';
    @endphp

    <div class="container my-5">
        <div class="modern-card border-0 rounded-custom shadow-lg">
            <div class="card-body p-5">
                @if (session('success'))
                    <div class="alert alert-dismissible fade show rounded-custom mb-4"
                        style="
                            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                            border-left: 4px solid #28a745;
                            box-shadow: var(--shadow-sm);
                            padding: 1rem;
                         ">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3" style="font-size: 1.25rem;"></i>
                            <div class="grow">
                                <strong class="text-success">{{ session('success') }}</strong>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-dismissible fade show rounded-custom mb-4"
                        style="
                            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                            border-left: 4px solid var(--primary-red-dark);
                            box-shadow: var(--shadow-sm);
                            padding: 1rem;
                         ">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-circle text-danger me-3" style="font-size: 1.25rem;"></i>
                            <div class="grow">
                                <strong class="text-danger">Terdapat kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Header --}}
                    <div class="text-center mb-5">
                        <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                            style="
                                width: 100px;
                                height: 100px;
                                background: var(--accent-red-light);
                                box-shadow: var(--shadow-sm);
                             ">
                            @if (isset($volunteer->profile_photo) && $volunteer->profile_photo)
                                <img src="{{ asset('storage/' . $volunteer->profile_photo) }}"
                                    class="rounded-circle w-100 h-100 object-fit-cover" alt="Profile Photo">
                            @else
                                <i class="fas fa-user fa-3x gradient-text"></i>
                            @endif
                        </div>
                        <h2 class="fw-bold gradient-text mb-3">Profil Saya</h2>
                        <p class="text-muted">Kelola informasi profil dan data relawan Anda</p>
                    </div>

                    {{-- Informasi Akun --}}
                    <div class="modern-card border-0 mb-5"
                        style="
                            background: var(--secondary-gray);
                            border: 1px solid var(--accent-pink);
                            border-radius: 12px;
                            padding: 1.5rem;
                         ">
                        <h4 class="fw-bold mb-4"
                            style="
                                background: var(--gradient-primary);
                                -webkit-background-clip: text;
                                background-clip: text;
                                -webkit-text-fill-color: transparent;
                            ">
                            <i class="fas fa-user-circle me-2"></i>Informasi Akun
                        </h4>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-user me-2" style="color: var(--primary-red);"></i>Nama Depan
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <input type="text" name="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        value="{{ old('first_name', $first) }}" required
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                                @error('first_name')
                                    <small class="text-danger d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-user me-2" style="color: var(--primary-red);"></i>Nama Belakang
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <input type="text" name="last_name"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        value="{{ old('last_name', $last) }}" required
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                                @error('last_name')
                                    <small class="text-danger d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-envelope me-2" style="color: var(--primary-red);"></i>Email
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-at"></i>
                                    </span>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                                @error('email')
                                    <small class="text-danger d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-lock me-2" style="color: var(--primary-red);"></i>Kata Sandi Baru
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-key"></i>
                                    </span>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Kosongkan jika tidak ingin mengubah"
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                                @error('password')
                                    <small class="text-danger d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>Minimal 8 karakter dengan kombinasi huruf dan
                                    angka
                                </small>
                            </div>
                        </div>
                    </div>

                    {{-- Profil Relawan --}}
                    <div class="modern-card border-0 mb-5"
                        style="
                            background: var(--secondary-gray);
                            border: 1px solid var(--accent-pink);
                            border-radius: 12px;
                            padding: 1.5rem;
                         ">
                        <h4 class="fw-bold mb-4"
                            style="
                                background: var(--gradient-primary);
                                -webkit-background-clip: text;
                                background-clip: text;
                                -webkit-text-fill-color: transparent;
                            ">
                            <i class="fas fa-hands-helping me-2"></i>Profil Relawan
                        </h4>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-map-marker-alt me-2" style="color: var(--primary-red);"></i>Domisili
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-home"></i>
                                    </span>
                                    <input type="text" name="domicile" class="form-control"
                                        value="{{ old('domicile', $volunteer->domicile ?? '') }}" required
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                        placeholder="Kota tempat tinggal">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-briefcase me-2" style="color: var(--primary-red);"></i>Profesi
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-user-tie"></i>
                                    </span>
                                    <input type="text" name="profession" class="form-control"
                                        value="{{ old('profession', $volunteer->profession ?? '') }}" required
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                        placeholder="Pekerjaan utama">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-building me-2" style="color: var(--primary-red);"></i>Institusi /
                                    Organisasi
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-university"></i>
                                    </span>
                                    <input type="text" name="institute" class="form-control"
                                        value="{{ old('institute', $volunteer->institute ?? '') }}"
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                        placeholder="Tempat bekerja/studi">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-heart me-2" style="color: var(--primary-red);"></i>Minat
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-star"></i>
                                    </span>
                                    <input type="text" name="interest" class="form-control"
                                        value="{{ old('interest', $volunteer->interest ?? '') }}"
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                        placeholder="Hobi atau minat khusus">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-birthday-cake me-2" style="color: var(--primary-red);"></i>Tanggal
                                    Lahir
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" name="birth_date" class="form-control"
                                        value="{{ old('birth_date', $volunteer->birth_date ?? '') }}" required
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-venus-mars me-2" style="color: var(--primary-red);"></i>Jenis Kelamin
                                </label>
                                <div class="input-group input-group-lg">
                                    <select name="gender" class="form-select" required
                                        style="border: 1px solid var(--accent-pink); padding: 0.875rem;">
                                        <option value="">-- Pilih --</option>
                                        <option value="male"
                                            {{ old('gender', $volunteer->gender ?? '') == 'male' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="female"
                                            {{ old('gender', $volunteer->gender ?? '') == 'female' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                        <option value="other"
                                            {{ old('gender', $volunteer->gender ?? '') == 'other' ? 'selected' : '' }}>
                                            Lainnya
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-phone me-2" style="color: var(--primary-red);"></i>Nomor Telepon
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                        style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-mobile-alt"></i>
                                    </span>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', $volunteer->phone ?? '') }}"
                                        style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                        placeholder="08xxxxxxxxxx">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-file-alt me-2" style="color: var(--primary-red);"></i>Deskripsi
                                </label>
                                <div class="input-group input-group-lg flex-nowrap">
                                    <textarea name="description" rows="3" class="form-control"
                                        style="border: 1px solid var(--accent-pink); padding: 1rem; min-height: 100px; resize: vertical;"
                                        placeholder="Ceritakan sedikit tentang diri Anda...">{{ old('description', $volunteer->description ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- Foto Profil --}}
                            <div class="col-md-6">
                                <div class="modern-card border-0 p-4"
                                    style="background: var(--accent-red-light); border-radius: 12px;">
                                    <label class="form-label fw-semibold text-dark mb-3">
                                        <i class="fas fa-camera me-2" style="color: var(--primary-red);"></i>Foto Profil
                                    </label>

                                    <div class="text-center mb-4">
                                        <div class="position-relative d-inline-block">
                                            <img id="photo-preview"
                                                src="{{ isset($volunteer->profile_photo) ? asset('storage/' . $volunteer->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=ff5757&color=fff&size=200' }}"
                                                alt="Preview" class="rounded-circle border shadow-sm"
                                                style="width: 150px; height: 150px; object-fit: cover; border: 4px solid white;">
                                            <div class="position-absolute bottom-0 end-0">
                                                <label for="photo" class="btn btn-sm rounded-circle shadow-sm"
                                                    style="background: var(--primary-red); color: white; width: 40px; height: 40px; cursor: pointer; position: relative; margin: auto;">
                                                    <i class="fas fa-camera" style="padding-top: 8px;"></i>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="file" name="photo" id="photo" class="form-control d-none"
                                        accept="image/*">
                                    <small class="text-muted d-block mt-2">
                                        <i class="fas fa-info-circle me-1"></i>Ukuran maksimal 2MB. Format: JPG, PNG, GIF
                                    </small>
                                </div>
                            </div>

                            {{-- CV --}}
                            <div class="col-md-6">
                                <div class="modern-card border-0 p-4"
                                    style="background: var(--accent-red-light); border-radius: 12px;">
                                    <label class="form-label fw-semibold text-dark mb-3">
                                        <i class="fas fa-file-pdf me-2" style="color: var(--primary-red);"></i>CV
                                    </label>

                                    <div class="input-group mb-3">
                                        <span class="input-group-text border-end-0"
                                            style="
                                                background: white;
                                                border: 1px solid var(--accent-pink);
                                                color: var(--primary-red);
                                              ">
                                            <i class="fas fa-file-upload"></i>
                                        </span>
                                        <input type="file" name="cv" class="form-control"
                                            accept=".pdf,.doc,.docx"
                                            style="border: 1px solid var(--accent-pink); border-left: none;">
                                    </div>

                                    @if (!empty($volunteer->cv))
                                        <div class="alert modern-card p-3 mb-0"
                                            style="
                                                background: white;
                                                border: 1px solid var(--accent-pink);
                                                border-radius: 8px;
                                             ">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf text-danger me-3"
                                                    style="font-size: 1.5rem;"></i>
                                                <div>
                                                    <strong class="d-block">CV Terupload</strong>
                                                    <a href="{{ asset('storage/' . $volunteer->cv) }}" target="_blank"
                                                        class="text-decoration-none fw-semibold"
                                                        style="color: var(--primary-red);">
                                                        <i class="fas fa-eye me-1"></i>Lihat CV
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <small class="text-muted d-block mt-3">
                                        <i class="fas fa-info-circle me-1"></i>Upload CV (PDF/DOC/DOCX) maksimal 5MB
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-lg fw-bold px-5 py-3 shadow-custom"
                            style="
                                    background: var(--gradient-primary);
                                    color: white;
                                    border: none;
                                    border-radius: 12px;
                                    transition: all 0.3s ease;
                                ">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Custom styles for profile page */
        .modern-card {
            transition: transform 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-2px);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-red-light) !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25) !important;
        }

        .is-invalid {
            border-color: var(--primary-red) !important;
        }

        .input-group-text {
            transition: all 0.3s ease;
        }

        .input-group:focus-within .input-group-text {
            background-color: var(--accent-red-light);
        }

        /* Photo preview styling */
        #photo-preview {
            transition: all 0.3s ease;
            border: 4px solid white;
            box-shadow: var(--shadow-sm);
        }

        #photo-preview:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        /* File upload label hover */
        label[for="photo"]:hover {
            transform: scale(1.1);
            box-shadow: var(--shadow-md);
        }

        /* Submit button hover effect */
        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg) !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem !important;
            }

            .icon-wrapper {
                width: 80px !important;
                height: 80px !important;
            }

            #photo-preview {
                width: 120px !important;
                height: 120px !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Photo preview
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photo-preview');

            if (photoInput) {
                photoInput.addEventListener('change', function(e) {
                    const [file] = e.target.files;
                    if (file) {
                        if (file.size > 2 * 1024 * 1024) {
                            alert('Ukuran file maksimal 2MB');
                            this.value = '';
                            return;
                        }

                        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                        if (!validTypes.includes(file.type)) {
                            alert('Format file harus JPG, PNG, atau GIF');
                            this.value = '';
                            return;
                        }

                        photoPreview.src = URL.createObjectURL(file);
                    }
                });
            }

            // File size validation for CV
            const cvInput = document.querySelector('input[name="cv"]');
            if (cvInput) {
                cvInput.addEventListener('change', function(e) {
                    const [file] = e.target.files;
                    if (file) {
                        if (file.size > 5 * 1024 * 1024) {
                            alert('Ukuran file CV maksimal 5MB');
                            this.value = '';
                            return;
                        }

                        const validTypes = ['.pdf', '.doc', '.docx'];
                        const fileExtension = '.' + file.name.split('.').pop().toLowerCase();

                        if (!validTypes.includes(fileExtension)) {
                            alert('Format file harus PDF, DOC, atau DOCX');
                            this.value = '';
                            return;
                        }
                    }
                });
            }

            // Auto-resize textarea
            const descriptionTextarea = document.querySelector('textarea[name="description"]');
            if (descriptionTextarea) {
                descriptionTextarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });

                // Trigger initial resize
                descriptionTextarea.dispatchEvent(new Event('input'));
            }

            // Submit button hover effect
            const submitBtn = document.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = 'var(--shadow-lg)';
                });

                submitBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });
            }

            // Add visual feedback for required fields
            const requiredInputs = document.querySelectorAll(
                'input[required], select[required], textarea[required]');
            requiredInputs.forEach(input => {
                const label = input.closest('.col-md-6, .col-12')?.querySelector('.form-label');
                if (label) {
                    const star = document.createElement('span');
                    star.textContent = ' *';
                    star.style.color = 'var(--primary-red)';
                    label.appendChild(star);
                }
            });
        });
    </script>
@endsection
