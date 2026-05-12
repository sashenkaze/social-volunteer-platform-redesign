@extends('templates.app')

@section('content')
    <div class="container py-5">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <a href="{{ route('admin.users.index') }}"
                       class="btn shadow-custom rounded-custom"
                       style="
                            border: 2px solid var(--primary-red);
                            color: var(--primary-red);
                            background: transparent;
                            transition: all 0.3s ease;
                            padding: 0.5rem 1.5rem;
                       ">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <span class="badge rounded-pill px-3 py-2 shadow-sm"
                          style="background: var(--gradient-primary); color: white; font-weight: 600;">
                        <i class="fas fa-id-card me-1"></i>ID: {{ $user->id }}
                    </span>
                </div>
                <h2 class="fw-bold gradient-text mb-2">
                    <i class="fas fa-user-circle me-2"></i>Detail User
                </h2>
                <p class="text-muted">Informasi lengkap dan riwayat kegiatan user</p>
            </div>
        </div>

        @php
            $names = explode(' ', $user->name, 2);
            $first = $names[0] ?? '';
            $last = $names[1] ?? '';
            $vol = $user->volunteer ?? null;
        @endphp

        <div class="row">

            {{-- User Information Card --}}
            <div class="col-lg-4 mb-4">
                <div class="modern-card border-0 rounded-custom shadow-lg h-100">
                    <div class="card-header border-0 p-4"
                         style="background: var(--gradient-primary); border-top-left-radius: 10px; border-top-right-radius: 10px;">
                        <h5 class="mb-0 text-white fw-bold">
                            <i class="fas fa-user me-2"></i>Informasi User
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        {{-- Profile Header --}}
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block mb-3">
                                <img src="{{ $vol && $vol->profile_photo ? asset('storage/' . $vol->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=ff5757&color=fff&size=200' }}"
                                    class="rounded-circle border shadow-sm"
                                    style="width: 100px; height: 100px; object-fit: cover; border: 4px solid white;">

                                <div class="position-absolute bottom-0 end-0">
                                    <div class="badge rounded-pill px-3 py-2 shadow-sm"
                                         style="background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                                        <i class="fas fa-user-check me-1"></i>
                                        {{ ucfirst($user->role) }}
                                    </div>
                                </div>
                            </div>

                            <h4 class="fw-bold mb-1" style="color: var(--text-dark);">{{ $user->name }}</h4>
                            <p class="text-muted mb-3">
                                <i class="fas fa-envelope me-1"></i>{{ $user->email }}
                            </p>
                        </div>

                        <div class="text-center mb-4">
                            <div class="badge rounded-pill px-3 py-2"
                                 style="background: var(--accent-red-light); color: var(--primary-red);">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Bergabung: {{ $user->created_at->format('d M Y') }}
                            </div>
                        </div>

                        {{-- Account Information --}}
                        <div class="modern-card border-0 mb-4 p-3"
                             style="background: var(--secondary-gray); border-radius: 10px;">
                            <h6 class="fw-semibold mb-3 gradient-text">
                                <i class="fas fa-id-card me-2"></i>Informasi Akun
                            </h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block mb-1">Nama Depan</small>
                                    <strong>{{ $first }}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block mb-1">Nama Belakang</small>
                                    <strong>{{ $last }}</strong>
                                </div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block mb-1">Email</small>
                                    <strong>{{ $user->email }}</strong>
                                </div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block mb-1">Bergabung</small>
                                    <strong>{{ $user->created_at->format('d M Y H:i') }}</strong>
                                </div>
                            </div>
                        </div>

                        {{-- Volunteer Profile --}}
                        <div class="modern-card border-0 p-3"
                             style="background: var(--secondary-gray); border-radius: 10px;">
                            <h6 class="fw-semibold mb-3 gradient-text">
                                <i class="fas fa-hands-helping me-2"></i>Profil Relawan
                            </h6>

                            @if ($vol)
                                <div class="row g-2">
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Domisili</small>
                                        <strong>{{ $vol->domicile ?? '—' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Profesi</small>
                                        <strong>{{ $vol->profession ?? '—' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Institusi</small>
                                        <strong>{{ $vol->institute ?? '—' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Minat</small>
                                        <strong>{{ $vol->interest ?? '—' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Tanggal Lahir</small>
                                        <strong>{{ $vol->birth_date ? \Carbon\Carbon::parse($vol->birth_date)->format('d M Y') : '—' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Gender</small>
                                        <strong class="text-capitalize">{{ $vol->gender ?? '—' }}</strong>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <small class="text-muted d-block mb-1">Telepon</small>
                                        <strong>{{ $vol->phone ?? '—' }}</strong>
                                    </div>

                                    @if ($vol->description)
                                        <div class="col-12 mt-2">
                                            <small class="text-muted d-block mb-1">Deskripsi</small>
                                            <div class="bg-white p-2 rounded" style="border: 1px solid var(--accent-pink);">
                                                <small>{{ $vol->description }}</small>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if ($vol->cv)
                                    <div class="mt-3 text-center">
                                        <a href="{{ asset('storage/' . $vol->cv) }}" target="_blank"
                                            class="btn shadow-custom rounded-custom"
                                            style="
                                                background: var(--gradient-primary);
                                                color: white;
                                                padding: 0.5rem 1.5rem;
                                                transition: all 0.3s ease;
                                            ">
                                            <i class="fas fa-file-pdf me-2"></i>Lihat CV
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-3">
                                    <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                         style="width: 60px; height: 60px; background: var(--accent-red-light);">
                                        <i class="fas fa-user-plus gradient-text"></i>
                                    </div>
                                    <p class="text-muted mb-0">
                                        <i>Belum mengisi profil relawan</i>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity History Card --}}
            <div class="col-lg-8 mb-4">
                <div class="modern-card border-0 rounded-custom shadow-lg h-100">
                    <div class="card-header border-0 p-4 d-flex justify-content-between align-items-center"
                         style="background: linear-gradient(135deg, #17a2b8, #20c997); border-top-left-radius: 10px; border-top-right-radius: 10px;">
                        <h5 class="mb-0 text-white fw-bold">
                            <i class="fas fa-history me-2"></i>Riwayat Kegiatan
                        </h5>
                        <span class="badge rounded-pill px-3 py-2 shadow-sm"
                              style="background: white; color: #17a2b8; font-weight: 600;">
                            {{ $user->registrations->where('status', 'approved')->count() }} kegiatan
                        </span>
                    </div>

                    <div class="card-body p-4">
                        @php
                            $approvedRegistrations = $user->registrations->where('status', 'approved')->sortByDesc('created_at');
                        @endphp

                        @forelse($approvedRegistrations as $r)
                            <div class="modern-card border-0 mb-3"
                                 style="
                                    background: var(--secondary-gray);
                                    border: 1px solid var(--accent-pink);
                                    border-radius: 10px;
                                    transition: all 0.3s ease;
                                 ">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="fw-bold mb-1" style="color: var(--text-dark);">
                                                <a href="{{ route('admin.activities.show', $r->activity_id) }}"
                                                   class="text-decoration-none"
                                                   style="color: var(--primary-red);">
                                                    <i class="fas fa-calendar-alt me-2"></i>
                                                    {{ $r->activity->title }}
                                                </a>
                                            </h6>
                                            <div class="d-flex align-items-center gap-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ \Carbon\Carbon::parse($r->activity->date_start ?? $r->activity->date)->format('d M Y') }}
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    {{ $r->activity->location }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="badge rounded-pill px-3 py-2"
                                             style="background: var(--accent-red-light); color: var(--primary-red);">
                                            {{ $r->created_at->format('d M Y') }}
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-3">
                                        {{-- Attendance --}}
                                        @if ($r->attendance)
                                            <div class="col-md-6">
                                                <div class="modern-card border-0 p-3"
                                                     style="background: white; border-radius: 8px;">
                                                    <small class="text-muted d-block mb-2">
                                                        <i class="fas fa-clipboard-check me-1"></i>Absensi
                                                    </small>
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div>
                                                            <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                                                  style="
                                                                    background: {{ $r->attendance->status === 'hadir' ? 'linear-gradient(135deg, #28a745, #20c997)' :
                                                                                 ($r->attendance->status === 'terlambat' ? 'linear-gradient(135deg, #ffc107, #fd7e14)' :
                                                                                  'linear-gradient(135deg, #dc3545, #e83e8c)') }};
                                                                    color: {{ $r->attendance->status === 'terlambat' ? '#212529' : 'white' }};
                                                                    font-weight: 600;
                                                                  ">
                                                                <i class="fas fa-{{ $r->attendance->status === 'hadir' ? 'check' :
                                                                                    ($r->attendance->status === 'terlambat' ? 'clock' : 'times') }} me-1"></i>
                                                                {{ ucfirst($r->attendance->status) }}
                                                            </span>
                                                        </div>
                                                        <small class="text-muted">
                                                            {{ $r->attendance->created_at->format('H:i') }}
                                                        </small>
                                                    </div>
                                                    @if ($r->attendance->notes)
                                                        <small class="text-muted d-block mt-2">
                                                            <i class="fas fa-sticky-note me-1"></i>
                                                            {{ Str::limit($r->attendance->notes, 40) }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Feedback --}}
                                        @if ($r->feedback)
                                            <div class="col-md-6">
                                                <div class="modern-card border-0 p-3"
                                                     style="background: white; border-radius: 8px;">
                                                    <small class="text-muted d-block mb-2">
                                                        <i class="fas fa-comment-dots me-1"></i>Feedback
                                                    </small>
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <div class="star-rating">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i class="fas fa-star{{ $i <= $r->feedback->rating ? '' : '-o' }}"
                                                                   style="color: {{ $i <= $r->feedback->rating ? '#ffc107' : '#dee2e6' }};"></i>
                                                            @endfor
                                                            <span class="ms-2 fw-semibold">({{ $r->feedback->rating }}/5)</span>
                                                        </div>
                                                    </div>
                                                    @if ($r->feedback->comment)
                                                        <div class="feedback-popover"
                                                             data-bs-toggle="popover"
                                                             data-bs-placement="top"
                                                             data-bs-content="{{ $r->feedback->comment }}"
                                                             data-bs-trigger="hover">
                                                            <small class="text-muted d-block" style="cursor: pointer;">
                                                                <i class="fas fa-quote-left me-1"></i>
                                                                {{ Str::limit($r->feedback->comment, 60) }}
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Registration Info --}}
                                    <div class="mt-3 pt-3 border-top" style="border-color: var(--accent-pink);">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            Daftar: {{ $r->created_at->format('d M Y H:i') }}
                                        </small>

                                        @if ($r->attendance && in_array($r->attendance->status, ['hadir', 'terlambat']))
                                            <a href="{{ route('certificate.generate', $r->activity_id) }}"
                                               target="_blank"
                                               class="btn btn-sm ms-3 rounded-custom shadow-sm"
                                               style="
                                                    background: var(--gradient-primary);
                                                    color: white;
                                                    padding: 0.25rem 0.75rem;
                                                    font-size: 0.75rem;
                                               ">
                                                <i class="fas fa-certificate me-1"></i>Sertifikat
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                                     style="width: 80px; height: 80px; background: var(--accent-red-light);">
                                    <i class="fas fa-calendar-times fa-2x gradient-text"></i>
                                </div>
                                <h4 class="text-muted mb-3">Belum Ada Riwayat Kegiatan</h4>
                                <p class="text-muted mb-0">User belum mengikuti kegiatan yang disetujui</p>
                            </div>
                        @endforelse

                        {{-- Pending Registrations --}}
                        @php
                            $pendingRegistrations = $user->registrations->where('status', 'pending');
                        @endphp
                        @if($pendingRegistrations->count() > 0)
                            <div class="modern-card border-0 mt-4 p-3"
                                 style="
                                    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
                                    border-left: 4px solid #ffc107;
                                    border-radius: 10px;
                                 ">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-clock text-warning me-3" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <strong class="text-warning d-block mb-1">Pendaftaran Menunggu Persetujuan</strong>
                                        <p class="mb-0 text-dark">
                                            Ada {{ $pendingRegistrations->count() }} pendaftaran yang masih menunggu persetujuan
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* Card hover effects */
        .modern-card {
            transition: transform 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-3px);
        }

        /* Link hover effects */
        a.text-decoration-none:hover {
            text-decoration: underline !important;
        }

        /* Button hover effects */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md) !important;
        }

        .btn[style*="border: 2px solid var(--primary-red)"]:hover {
            background: var(--gradient-primary) !important;
            color: white !important;
            border-color: transparent !important;
        }

        /* Popover styling */
        .popover {
            border: 1px solid var(--accent-pink);
            border-radius: 10px;
            box-shadow: var(--shadow-md);
        }

        .popover-header {
            background: var(--gradient-primary);
            color: white;
            border-top-left-radius: 9px;
            border-top-right-radius: 9px;
            font-weight: 600;
        }

        .popover-body {
            background: white;
            color: var(--text-dark);
            line-height: 1.5;
            white-space: pre-line;
            max-height: 200px;
            overflow-y: auto;
        }

        /* Star rating */
        .star-rating {
            display: flex;
            gap: 2px;
        }

        /* Profile image */
        .rounded-circle.border.shadow-sm {
            transition: all 0.3s ease;
        }

        .rounded-circle.border.shadow-sm:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .d-flex.align-items-center.gap-3 {
                flex-direction: column;
                gap: 1rem !important;
            }

            .row.g-2 .col-6 {
                width: 100% !important;
                margin-bottom: 0.5rem;
            }

            .d-flex.justify-content-between.align-items-start {
                flex-direction: column;
                gap: 1rem;
            }

            .row.g-3 {
                flex-direction: column;
                gap: 1rem !important;
            }

            .modern-card.border-0.mb-3 {
                padding: 1rem !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap popovers
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl, {
                    trigger: 'hover',
                    html: true,
                    customClass: 'feedback-popover'
                });
            });

            // Back button hover effect
            const backBtn = document.querySelector('a[href*="users.index"]');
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

            // CV button hover effect
            const cvBtn = document.querySelector('a[href*="storage"]');
            if (cvBtn) {
                cvBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                cvBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            }

            // Certificate button hover effects
            const certButtons = document.querySelectorAll('a[href*="certificate.generate"]');
            certButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            });

            // Activity cards hover effects
            const activityCards = document.querySelectorAll('.modern-card.border-0.mb-3');
            activityCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });

            // Profile image hover effect
            const profileImg = document.querySelector('.rounded-circle.border.shadow-sm');
            if (profileImg) {
                profileImg.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                profileImg.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            }

            // Main cards hover effects
            const mainCards = document.querySelectorAll('.modern-card.border-0.rounded-custom.shadow-lg');
            mainCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@endsection
