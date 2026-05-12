@extends('templates.app')

@section('content')
    <div class="container py-5">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold gradient-text mb-2">
                    <i class="fas fa-users me-2"></i>Manajemen User
                </h2>
                <p class="text-muted">Kelola semua pengguna platform relawan</p>
            </div>
            <div>
                <a href="{{ route('admin.users.trashed') }}" class="btn shadow-custom rounded-custom"
                    style="
                        border: 2px solid var(--primary-red);
                        color: var(--primary-red);
                        background: transparent;
                        transition: all 0.3s ease;
                   ">
                    <i class="fas fa-trash-restore me-2"></i> User Terhapus
                </a>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="row mb-5 justify-content-center">
            <div class="col-md-3 mb-4">
                <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                    style="border-left: 4px solid var(--primary-red);">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Users</h6>
                                <h3 class="fw-bold mb-0">{{ $users->total() }}</h3>
                            </div>
                            <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px; background: var(--accent-red-light);">
                                <i class="fas fa-users gradient-text"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-success">
                                <i class="fas fa-chart-line me-1"></i>
                                {{ $users->perPage() }} per halaman
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="modern-card border-0 rounded-custom shadow-sm h-100" style="border-left: 4px solid #17a2b8;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Rata-rata Kegiatan</h6>
                                @php
                                    $totalRegistrations = $users->sum(function ($user) {
                                        return $user->registrations->count();
                                    });
                                    $avgRegistrations =
                                        $users->count() > 0 ? round($totalRegistrations / $users->count(), 1) : 0;
                                @endphp
                                <h3 class="fw-bold mb-0">{{ $avgRegistrations }}</h3>
                            </div>
                            <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px; background: #d1ecf1;">
                                <i class="fas fa-calendar-check" style="color: #17a2b8;"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-primary">
                                <i class="fas fa-chart-bar me-1"></i>
                                Kegiatan per user
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Container --}}
        <div class="modern-card border-0 rounded-custom shadow-lg">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr style="background: var(--gradient-primary);">
                            <th class="text-white fw-semibold py-3" style="border-top-left-radius: 10px; width: 50px;">
                                #
                            </th>
                            <th class="text-white fw-semibold py-3">
                                User
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Email
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 120px;">
                                Bergabung
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 120px;">
                                Kegiatan
                            </th>
                            <th class="text-white fw-semibold py-3 text-center"
                                style="border-top-right-radius: 10px; width: 150px;">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="modern-card border-0"
                                style="border-bottom: 1px solid var(--accent-pink); transition: all 0.3s ease;">
                                <td class="fw-bold text-center" style="color: var(--primary-red);">
                                    {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width: 40px; height: 40px; background: var(--accent-red-light);">
                                            <span class="fw-bold gradient-text" style="font-size: 1.1rem;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="color: var(--text-dark);">
                                                {{ $user->name }}
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-user-tag me-1"></i>
                                                {{ ucfirst($user->role) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px; color: var(--text-dark);">
                                        <i class="fas fa-envelope me-2" style="color: var(--primary-red);"></i>
                                        {{ $user->email }}
                                    </div>
                                </td>
                                <td>
                                    <div class="badge rounded-pill px-3 py-2"
                                        style="background: var(--accent-red-light); color: var(--primary-red); font-size: 0.8rem;">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $user->created_at->format('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                            style="background: linear-gradient(135deg, #17a2b8, #20c997); color: white; font-weight: 600;">
                                            <i class="fas fa-calendar-check me-1"></i>
                                            {{ $user->registrations->count() }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                            class="btn btn-sm rounded-custom shadow-sm"
                                            style="
                                                background: var(--accent-red-light);
                                                color: var(--primary-red);
                                                border: 1px solid var(--primary-red);
                                                padding: 0.5rem 1rem;
                                                transition: all 0.3s ease;
                                           ">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>

                                        <button type="button" class="btn btn-sm rounded-custom shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}"
                                            style="
                                                    background: var(--gradient-primary);
                                                    color: white;
                                                    border: none;
                                                    padding: 0.5rem 1rem;
                                                    transition: all 0.3s ease;
                                                ">
                                            <i class="fas fa-trash me-1"></i>Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-custom border-0 shadow-lg">
                                        <div class="modal-header border-0 p-4"
                                            style="background: var(--gradient-primary); border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                            <h5 class="modal-title text-white fw-bold">
                                                <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus User
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="text-center mb-4">
                                                <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                                    style="
                                                        width: 60px;
                                                        height: 60px;
                                                        background: var(--accent-red-light);
                                                     ">
                                                    <span class="fw-bold gradient-text" style="font-size: 1.5rem;">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </span>
                                                </div>
                                                <h6 class="fw-bold text-danger mb-2">Hapus User "{{ $user->name }}"?
                                                </h6>
                                                <p class="text-muted mb-0">Tindakan ini akan memindahkan user ke tempat
                                                    sampah</p>
                                            </div>

                                            <div class="modern-card border-0 p-3 mb-3"
                                                style="background: var(--accent-red-light); border-radius: 10px;">
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <small class="text-muted d-block mb-1">Email</small>
                                                        <strong>{{ $user->email }}</strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block mb-1">Bergabung</small>
                                                        <strong>{{ $user->created_at->format('d M Y') }}</strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block mb-1">Role</small>
                                                        <span class="badge rounded-pill px-3 py-1"
                                                            style="background: var(--primary-red); color: white;">
                                                            {{ ucfirst($user->role) }}
                                                        </span>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block mb-1">Total Kegiatan</small>
                                                        <strong>{{ $user->registrations->count() }}</strong>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="alert modern-card p-3"
                                                style="
                                                    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
                                                    border-left: 4px solid #ffc107;
                                                    border-radius: 8px;
                                                 ">
                                                <div class="d-flex align-items-start">
                                                    <i class="fas fa-info-circle text-warning me-3 mt-1"></i>
                                                    <div>
                                                        <strong class="text-warning d-block mb-1">Perhatian!</strong>
                                                        <small class="text-dark">
                                                            User akan dipindahkan ke tempat sampah dan bisa dikembalikan
                                                            nanti.
                                                            Data pendaftaran dan riwayat tetap tersimpan.
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 p-4"
                                            style="background: var(--secondary-gray); border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
                                            <button type="button" class="btn rounded-custom shadow-sm"
                                                style="
                                                        border: 2px solid var(--primary-red);
                                                        color: var(--primary-red);
                                                        background: transparent;
                                                        padding: 0.5rem 1.5rem;
                                                        transition: all 0.3s ease;
                                                    "
                                                data-bs-dismiss="modal">
                                                <i class="fas fa-times me-2"></i>Batal
                                            </button>
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn rounded-custom shadow-sm"
                                                    style="
                                                            background: var(--gradient-primary);
                                                            color: white;
                                                            border: none;
                                                            padding: 0.5rem 1.5rem;
                                                            transition: all 0.3s ease;
                                                        ">
                                                    <i class="fas fa-trash me-2"></i>Hapus User
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="modern-card border-0 d-inline-block text-center p-5"
                                        style="max-width: 500px; background: var(--secondary-gray);">
                                        <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                                            style="width: 80px; height: 80px; background: var(--accent-red-light);">
                                            <i class="fas fa-users-slash fa-2x gradient-text"></i>
                                        </div>
                                        <h4 class="text-muted mb-3">Belum Ada User</h4>
                                        <p class="text-muted mb-0">Tidak ada user terdaftar di platform</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($users->hasPages())
                <div class="card-footer border-0 bg-white py-3">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center mb-0">
                            {{-- Previous Page Link --}}
                            @if ($users->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link rounded-custom"
                                        style="
                                            border: 1px solid var(--accent-pink);
                                            color: var(--text-light);
                                            padding: 0.5rem 0.75rem;
                                          ">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link rounded-custom" href="{{ $users->previousPageUrl() }}"
                                        style="
                                        border: 1px solid var(--accent-pink);
                                        color: var(--text-dark);
                                        padding: 0.5rem 0.75rem;
                                        transition: all 0.3s ease;
                                       ">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                @if ($page == $users->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link rounded-custom"
                                            style="
                                                background: var(--gradient-primary);
                                                border-color: var(--primary-red);
                                                color: white;
                                                padding: 0.5rem 0.75rem;
                                              ">
                                            {{ $page }}
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link rounded-custom" href="{{ $url }}"
                                            style="
                                            border: 1px solid var(--accent-pink);
                                            color: var(--text-dark);
                                            padding: 0.5rem 0.75rem;
                                            transition: all 0.3s ease;
                                           ">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach

                            {{-- Next Page Link --}}
                            @if ($users->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link rounded-custom" href="{{ $users->nextPageUrl() }}"
                                        style="
                                        border: 1px solid var(--accent-pink);
                                        color: var(--text-dark);
                                        padding: 0.5rem 0.75rem;
                                        transition: all 0.3s ease;
                                       ">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link rounded-custom"
                                        style="
                                            border: 1px solid var(--accent-pink);
                                            color: var(--text-light);
                                            padding: 0.5rem 0.75rem;
                                          ">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            @endif
        </div>
    </div>

    <style>
        /* Table row hover effect */
        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: var(--accent-red-light) !important;
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        /* Button hover effects */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md) !important;
        }

        .btn[style*="background: var(--accent-red-light)"]:hover {
            background: var(--primary-red) !important;
            color: white !important;
        }

        .btn[style*="background: var(--gradient-primary)"]:hover {
            background: linear-gradient(135deg, var(--primary-red-dark), var(--primary-red)) !important;
        }

        /* Back button hover effect */
        .btn[style*="border: 2px solid var(--primary-red)"]:hover {
            background: var(--gradient-primary) !important;
            color: white !important;
            border-color: transparent !important;
        }

        /* Modal styling */
        .modal-content {
            border: none !important;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        /* Pagination styling */
        .page-link {
            margin: 0 2px;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: var(--accent-red-light) !important;
            color: var(--primary-red) !important;
            border-color: var(--primary-red) !important;
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm) !important;
        }

        .page-item.active .page-link {
            box-shadow: var(--shadow-sm);
        }

        /* Stats card styling */
        .modern-card {
            transition: transform 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-5px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .table-responsive {
                border-radius: 10px;
                overflow: hidden;
            }

            .d-flex.justify-content-center.gap-2 {
                flex-direction: column;
                gap: 0.5rem !important;
            }

            .btn {
                width: 100% !important;
                text-align: center;
            }

            .row.mb-5 {
                margin-bottom: 1rem !important;
            }

            .modal-dialog {
                margin: 0.5rem;
            }

            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });

            // Trash button hover effect
            const trashBtn = document.querySelector('a[href*="users.trashed"]');
            if (trashBtn) {
                trashBtn.addEventListener('mouseenter', function() {
                    this.style.background = 'var(--gradient-primary)';
                    this.style.color = 'white';
                    this.style.borderColor = 'transparent';
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                trashBtn.addEventListener('mouseleave', function() {
                    this.style.background = 'transparent';
                    this.style.color = 'var(--primary-red)';
                    this.style.borderColor = 'var(--primary-red)';
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            }

            // Detail button hover effects
            const detailButtons = document.querySelectorAll('a[href*="users.show"]');
            detailButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.background = 'var(--primary-red)';
                    this.style.color = 'white';
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                btn.addEventListener('mouseleave', function() {
                    this.style.background = 'var(--accent-red-light)';
                    this.style.color = 'var(--primary-red)';
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            });

            // Delete button hover effects
            // const deleteButtons = document.querySelectorAll('button[data-bs-target^="#deleteModal"]');
            // deleteButtons.forEach(btn => {
            //     btn.addEventListener('mouseenter', function() {
            //         this.style.background =
            //             'linear-gradient(135deg, var(--primary-red-dark), var(--primary-red))';
            //         this.style.transform = 'translateY(-2px)';
            //         this.style.boxShadow = 'var(--shadow-md)';
            //     });

            //     btn.addEventListener('mouseleave', function() {
            //         this.style.background = 'var(--gradient-primary)';
            //         this.style.transform = 'translateY(0)';
            //         this.style.boxShadow = 'var(--shadow-sm)';
            //     });
            // });

            // Modal cancel button hover effect
            // const modalCancelButtons = document.querySelectorAll('button[data-bs-dismiss="modal"]');
            // modalCancelButtons.forEach(btn => {
            //     if (!btn.classList.contains('btn-close')) {
            //         btn.addEventListener('mouseenter', function() {
            //             this.style.background = 'var(--gradient-primary)';
            //             this.style.color = 'white';
            //             this.style.borderColor = 'transparent';
            //         });

            //         btn.addEventListener('mouseleave', function() {
            //             this.style.background = 'transparent';
            //             this.style.color = 'var(--primary-red)';
            //             this.style.borderColor = 'var(--primary-red)';
            //         });
            //     }
            // });

            // Stats cards hover effects
            const statCards = document.querySelectorAll('.modern-card.border-0.rounded-custom.shadow-sm');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            });

            // Pagination hover effects
            const pageLinks = document.querySelectorAll('.page-link');
            pageLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    if (!this.parentElement.classList.contains('active') && !this.parentElement
                        .classList.contains('disabled')) {
                        this.style.background = 'var(--accent-red-light)';
                        this.style.color = 'var(--primary-red)';
                        this.style.borderColor = 'var(--primary-red)';
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = 'var(--shadow-sm)';
                    }
                });

                link.addEventListener('mouseleave', function() {
                    if (!this.parentElement.classList.contains('active') && !this.parentElement
                        .classList.contains('disabled')) {
                        this.style.background = '';
                        this.style.color = 'var(--text-dark)';
                        this.style.borderColor = 'var(--accent-pink)';
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'none';
                    }
                });
            });
        });
    </script>
@endsection
