@extends('templates.app')

@section('content')
    <div class="container py-5">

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
                    <i class="fas fa-edit fa-2x gradient-text"></i>
                </div>
            </div>
            <h2 class="fw-bold gradient-text mb-3">Edit Kegiatan</h2>
            <p class="text-muted">Perbarui informasi kegiatan "{{ $activity->title }}"</p>
        </div>

        {{-- Form Container --}}
        <div class="modern-card border-0 rounded-custom shadow-lg" style="max-width: 800px; margin: 0 auto;">
            <div class="card-body p-5">

                {{-- Alert Messages --}}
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

                @if (session('error'))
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
                                <strong class="text-danger">{{ session('error') }}</strong>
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
                            <i class="fas fa-exclamation-triangle text-danger me-3" style="font-size: 1.25rem;"></i>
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

                <form action="{{ route('admin.activities.update', $activity->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Title & Location --}}
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fas fa-heading me-2" style="color: var(--primary-red);"></i>Judul Kegiatan
                            </label>
                            @error('title')
                                <small class="text-danger d-block mb-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </small>
                            @enderror
                            <div class="input-group input-group-lg">
                                <span class="input-group-text border-end-0"
                                      style="
                                        background: white;
                                        border: 1px solid var(--accent-pink);
                                        color: var(--primary-red);
                                        padding-left: 1rem;
                                      ">
                                    <i class="fas fa-pen"></i>
                                </span>
                                <input type="text" name="title" id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $activity->title) }}"
                                       style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                       placeholder="Masukkan judul kegiatan">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fas fa-map-marker-alt me-2" style="color: var(--primary-red);"></i>Lokasi
                            </label>
                            @error('location')
                                <small class="text-danger d-block mb-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </small>
                            @enderror
                            <div class="input-group input-group-lg">
                                <span class="input-group-text border-end-0"
                                      style="
                                        background: white;
                                        border: 1px solid var(--accent-pink);
                                        color: var(--primary-red);
                                        padding-left: 1rem;
                                      ">
                                    <i class="fas fa-location-dot"></i>
                                </span>
                                <input type="text" name="location" id="location"
                                       class="form-control @error('location') is-invalid @enderror"
                                       value="{{ old('location', $activity->location) }}"
                                       style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;"
                                       placeholder="Masukkan lokasi kegiatan">
                            </div>
                        </div>
                    </div>

                    {{-- Date Range --}}
                    <div class="modern-card border-0 mb-4 p-4"
                         style="background: var(--accent-red-light); border-radius: 12px;">
                        <h6 class="fw-semibold mb-3 gradient-text">
                            <i class="fas fa-calendar-range me-2"></i>Tanggal Kegiatan
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-calendar-plus me-2" style="color: var(--primary-red);"></i>Tanggal Mulai
                                </label>
                                @error('date_start')
                                    <small class="text-danger d-block mb-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                          style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-calendar-day"></i>
                                    </span>
                                    <input type="date" name="date_start" id="date_start"
                                           class="form-control @error('date_start') is-invalid @enderror"
                                           value="{{ old('date_start', $activity->date_start->format('Y-m-d')) }}"
                                           style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-calendar-check me-2" style="color: var(--primary-red);"></i>Tanggal Selesai
                                </label>
                                @error('date_end')
                                    <small class="text-danger d-block mb-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                          style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-calendar-check"></i>
                                    </span>
                                    <input type="date" name="date_end" id="date_end"
                                           class="form-control @error('date_end') is-invalid @enderror"
                                           value="{{ old('date_end', $activity->date_end->format('Y-m-d')) }}"
                                           style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Time Range --}}
                    <div class="modern-card border-0 mb-4 p-4"
                         style="background: var(--accent-red-light); border-radius: 12px;">
                        <h6 class="fw-semibold mb-3 gradient-text">
                            <i class="fas fa-clock me-2"></i>Waktu Kegiatan
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-hourglass-start me-2" style="color: var(--primary-red);"></i>Jam Mulai
                                </label>
                                @error('time_start')
                                    <small class="text-danger d-block mb-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                          style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <input type="time" name="time_start" id="time_start"
                                           class="form-control @error('time_start') is-invalid @enderror"
                                           value="{{ old('time_start', $activity->time_start->format('H:i')) }}"
                                           style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="fas fa-hourglass-end me-2" style="color: var(--primary-red);"></i>Jam Selesai
                                </label>
                                @error('time_end')
                                    <small class="text-danger d-block mb-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </small>
                                @enderror
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                          style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <input type="time" name="time_end" id="time_end"
                                           class="form-control @error('time_end') is-invalid @enderror"
                                           value="{{ old('time_end', $activity->time_end->format('H:i')) }}"
                                           style="border: 1px solid var(--accent-pink); border-left: none; padding: 0.875rem;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Thumbnail Upload --}}
                    <div class="modern-card border-0 mb-4 p-4"
                         style="background: var(--accent-red-light); border-radius: 12px;">
                        <h6 class="fw-semibold mb-3 gradient-text">
                            <i class="fas fa-image me-2"></i>Thumbnail Kegiatan
                        </h6>

                        @error('thumbnail')
                            <small class="text-danger d-block mb-3">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </small>
                        @enderror

                        <div class="row g-4 align-items-center">
                            <div class="col-md-6">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0"
                                          style="
                                            background: white;
                                            border: 1px solid var(--accent-pink);
                                            color: var(--primary-red);
                                            padding-left: 1rem;
                                          ">
                                        <i class="fas fa-upload"></i>
                                    </span>
                                    <input type="file" name="thumbnail" id="thumbnail"
                                           class="form-control @error('thumbnail') is-invalid @enderror"
                                           accept="image/*"
                                           style="border: 1px solid var(--accent-pink); border-left: none; padding-top: 8px;">
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i>Kosongkan jika tidak ingin mengganti thumbnail
                                </small>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-info-circle me-1"></i>Format: JPG, PNG, GIF. Maksimal 2MB.
                                </small>
                            </div>

                            <div class="col-md-6 text-center">
                                <div class="position-relative d-inline-block">
                                    <img id="thumbnail-preview"
                                         src="{{ $activity->thumbnail ? asset('storage/' . $activity->thumbnail) : 'https://via.placeholder.com/300x200/f8f9fa/6c757d?text=No+Image' }}"
                                         alt="Thumbnail saat ini"
                                         class="rounded-custom border shadow-sm"
                                         style="width: 200px; height: 150px; object-fit: cover;">

                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge rounded-pill px-3 py-2"
                                              style="background: var(--gradient-primary); color: white; font-size: 0.75rem;">
                                            <i class="fas fa-image me-1"></i>Current
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="modern-card border-0 mb-4 p-4"
                         style="background: var(--accent-red-light); border-radius: 12px;">
                        <h6 class="fw-semibold mb-3 gradient-text">
                            <i class="fas fa-align-left me-2"></i>Deskripsi Kegiatan
                        </h6>

                        @error('description')
                            <small class="text-danger d-block mb-3">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </small>
                        @enderror

                        <div class="input-group input-group-lg flex-nowrap">
                            <textarea name="description" id="description" rows="5"
                                      class="form-control @error('description') is-invalid @enderror"
                                      style="border: 1px solid var(--accent-pink); padding: 1rem; min-height: 150px; resize: vertical;"
                                      placeholder="Deskripsikan kegiatan secara detail...">{{ old('description', $activity->description) }}</textarea>
                        </div>
                        <div class="mt-2 d-flex justify-content-between">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>Jelaskan tujuan, manfaat, dan detail kegiatan
                            </small>
                            <small class="text-muted">
                                <i class="fas fa-keyboard me-1"></i><span id="charCount">{{ strlen($activity->description) }}</span>/5000 karakter
                            </small>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top"
                         style="border-color: var(--accent-pink);">
                        <a href="{{ route('admin.activities.index') }}"
                           class="btn rounded-custom shadow-sm"
                           style="
                                border: 2px solid var(--primary-red);
                                color: var(--primary-red);
                                background: transparent;
                                padding: 0.75rem 1.5rem;
                                transition: all 0.3s ease;
                           ">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>

                        <div class="d-flex gap-3">
                            <a href="{{ route('admin.activities.show', $activity->id) }}"
                               class="btn rounded-custom shadow-sm"
                               style="
                                    background: var(--accent-red-light);
                                    color: var(--primary-red);
                                    border: 1px solid var(--primary-red);
                                    padding: 0.75rem 1.5rem;
                               ">
                                <i class="fas fa-eye me-2"></i>Lihat Detail
                            </a>

                            <button type="submit" class="btn btn-lg fw-bold px-5 py-3 shadow-custom"
                                    style="
                                        background: var(--gradient-primary);
                                        color: white;
                                        border: none;
                                        border-radius: 12px;
                                        transition: all 0.3s ease;
                                        min-width: 180px;
                                    ">
                                <i class="fas fa-save me-2"></i>Perbarui
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Form specific styling */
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

        /* Thumbnail preview styling */
        #thumbnail-preview {
            transition: all 0.3s ease;
            border: 3px solid white;
        }

        #thumbnail-preview:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        /* Button hover effects */
        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg) !important;
        }

        .btn[style*="border: 2px solid var(--primary-red)"]:hover {
            background: var(--gradient-primary) !important;
            color: white !important;
            border-color: transparent !important;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn[style*="border: 1px solid var(--primary-red)"]:hover {
            background: var(--primary-red) !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Date and time inputs styling */
        input[type="date"]::-webkit-calendar-picker-indicator,
        input[type="time"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(38%) sepia(93%) saturate(747%) hue-rotate(316deg) brightness(101%) contrast(101%);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem !important;
            }

            .modern-card {
                padding: 1rem !important;
            }

            #thumbnail-preview {
                width: 150px !important;
                height: 112px !important;
                margin-top: 1rem;
            }

            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 1rem;
            }

            .d-flex.justify-content-between.align-items-center .d-flex {
                width: 100%;
                justify-content: center;
                gap: 0.5rem;
            }

            button[type="submit"] {
                width: 100% !important;
                min-width: auto !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Thumbnail preview
            const thumbnailInput = document.getElementById('thumbnail');
            const thumbnailPreview = document.getElementById('thumbnail-preview');

            if (thumbnailInput) {
                thumbnailInput.addEventListener('change', function(e) {
                    const [file] = e.target.files;
                    if (file) {
                        // Validate file size
                        if (file.size > 2 * 1024 * 1024) {
                            alert('Ukuran file maksimal 2MB');
                            this.value = '';
                            return;
                        }

                        // Validate file type
                        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                        if (!validTypes.includes(file.type)) {
                            alert('Format file harus JPG, PNG, atau GIF');
                            this.value = '';
                            return;
                        }

                        thumbnailPreview.src = URL.createObjectURL(file);
                    }
                });
            }

            // Auto-resize textarea
            const descriptionTextarea = document.getElementById('description');
            if (descriptionTextarea) {
                descriptionTextarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';

                    // Update character count
                    document.getElementById('charCount').textContent = this.value.length;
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

            // Back button hover effect
            const backBtn = document.querySelector('a[href*="activities.index"]');
            if (backBtn) {
                backBtn.addEventListener('mouseenter', function() {
                    this.style.background = 'var(--gradient-primary)';
                    this.style.color = 'white';
                    this.style.borderColor = 'transparent';
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                backBtn.addEventListener('mouseleave', function() {
                    this.style.background = 'transparent';
                    this.style.color = 'var(--primary-red)';
                    this.style.borderColor = 'var(--primary-red)';
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            }

            // View detail button hover effect
            const viewDetailBtn = document.querySelector('a[href*="activities.show"]');
            if (viewDetailBtn) {
                viewDetailBtn.addEventListener('mouseenter', function() {
                    this.style.background = 'var(--primary-red)';
                    this.style.color = 'white';
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                viewDetailBtn.addEventListener('mouseleave', function() {
                    this.style.background = 'var(--accent-red-light)';
                    this.style.color = 'var(--primary-red)';
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            }

            // Date validation - end date should not be before start date
            const dateStart = document.getElementById('date_start');
            const dateEnd = document.getElementById('date_end');

            if (dateStart && dateEnd) {
                dateStart.addEventListener('change', function() {
                    dateEnd.min = this.value;
                    if (dateEnd.value && dateEnd.value < this.value) {
                        dateEnd.value = this.value;
                    }
                });

                dateEnd.addEventListener('change', function() {
                    if (dateStart.value && this.value < dateStart.value) {
                        alert('Tanggal selesai tidak boleh sebelum tanggal mulai');
                        this.value = dateStart.value;
                    }
                });
            }

            // Time validation - end time should not be before start time
            const timeStart = document.getElementById('time_start');
            const timeEnd = document.getElementById('time_end');

            if (timeStart && timeEnd) {
                timeStart.addEventListener('change', function() {
                    if (dateStart.value === dateEnd.value && timeEnd.value && timeEnd.value < this.value) {
                        alert('Jam selesai tidak boleh sebelum jam mulai untuk hari yang sama');
                        timeEnd.value = this.value;
                    }
                });

                timeEnd.addEventListener('change', function() {
                    if (dateStart.value === dateEnd.value && timeStart.value && this.value < timeStart.value) {
                        alert('Jam selesai tidak boleh sebelum jam mulai untuk hari yang sama');
                        this.value = timeStart.value;
                    }
                });
            }

            // Show current values in tooltips
            const currentDateStart = "{{ $activity->date_start->format('d M Y') }}";
            const currentDateEnd = "{{ $activity->date_end->format('d M Y') }}";
            const currentTimeStart = "{{ $activity->time_start->format('H:i') }}";
            const currentTimeEnd = "{{ $activity->time_end->format('H:i') }}";

            // Add tooltips to show current values
            dateStart.title = `Current: ${currentDateStart}`;
            dateEnd.title = `Current: ${currentDateEnd}`;
            timeStart.title = `Current: ${currentTimeStart}`;
            timeEnd.title = `Current: ${currentTimeEnd}`;

            // Initialize Bootstrap tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection
