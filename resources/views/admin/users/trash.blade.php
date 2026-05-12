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
            </div>
            <h2 class="fw-bold gradient-text mb-2">
                <i class="fas fa-trash-restore me-2"></i>User Terhapus
            </h2>
            <p class="text-muted">Kelola user yang telah dipindahkan ke tempat sampah</p>
        </div>
        <div class="badge rounded-pill px-3 py-2 shadow-sm"
             style="background: linear-gradient(135deg, #6c757d, #5a6268); color: white; font-weight: 600;">
            <i class="fas fa-users me-1"></i>
            Total: {{ $users->total() }} user
        </div>
    </div>

    {{-- Warning Alert --}}
    <div class="modern-card border-0 mb-4"
         style="
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border-left: 4px solid #ffc107;
            border-radius: 10px;
            padding: 1.5rem;
         ">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle text-warning me-3" style="font-size: 2rem;"></i>
            <div>
                <h5 class="text-warning fw-bold mb-2">User dalam Tempat Sampah</h5>
                <p class="text-dark mb-0">
                    User yang dihapus akan disimpan di sini selama 30 hari sebelum dihapus permanen secara otomatis.
                    Anda dapat mengembalikan (restore) atau menghapus permanen user dari sistem.
                </p>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-5">
        <div class="col-md-3 mb-4">
            <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                 style="border-left: 4px solid #6c757d;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Terhapus</h6>
                            <h3 class="fw-bold mb-0">{{ $users->total() }}</h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: #e9ecef;">
                            <i class="fas fa-trash" style="color: #6c757d;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                 style="border-left: 4px solid var(--primary-red);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Hari Ini</h6>
                            <h3 class="fw-bold mb-0">
                                @php
                                    $todayCount = $users->filter(function($user) {
                                        return $user->deleted_at->isToday();
                                    })->count();
                                @endphp
                                {{ $todayCount }}
                            </h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: var(--accent-red-light);">
                            <i class="fas fa-calendar-day gradient-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                 style="border-left: 4px solid #28a745;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Bisa Dikembalikan</h6>
                            <h3 class="fw-bold mb-0">{{ $users->count() }}</h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: #e8f5e9;">
                            <i class="fas fa-undo" style="color: #28a745;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                 style="border-left: 4px solid #dc3545;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Akan Otomatis Hapus</h6>
                            <h5 class="fw-bold mb-0 text-danger">30 hari</h5>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: #f8d7da;">
                            <i class="fas fa-hourglass-end" style="color: #dc3545;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Container --}}
    @if($users->isEmpty())
        <div class="text-center py-5">
            <div class="modern-card border-0 d-inline-block text-center p-5"
                 style="max-width: 500px; background: var(--secondary-gray);">
                <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 80px; height: 80px; background: var(--accent-red-light);">
                    <i class="fas fa-trash-alt fa-2x gradient-text"></i>
                </div>
                <h4 class="text-muted mb-3">Tong Sampah Kosong</h4>
                <p class="text-muted mb-4">Tidak ada user yang dihapus</p>
                <a href="{{ route('admin.users.index') }}"
                   class="btn shadow-custom rounded-custom"
                   style="background: var(--gradient-primary); color: white; padding: 0.75rem 1.5rem;">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Manajemen User
                </a>
            </div>
        </div>
    @else
        <div class="modern-card border-0 rounded-custom shadow-lg">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #6c757d, #5a6268);">
                            <th class="text-white fw-semibold py-3" style="border-top-left-radius: 10px;">
                                User
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Email
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 150px;">
                                Dihapus Pada
                            </th>
                            <th class="text-white fw-semibold py-3 text-center" style="border-top-right-radius: 10px; width: 250px;">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="modern-card border-0"
                            style="
                                border-bottom: 1px solid var(--accent-pink);
                                transition: all 0.3s ease;
                                background: {{ $user->deleted_at->diffInDays(now()) < 1 ? '#fff5f5' : 'white' }};
                            ">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; background: #f8d7da;">
                                        <span class="fw-bold" style="color: #dc3545; font-size: 1.1rem;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="color: var(--text-dark);">
                                            {{ $user->name }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-id-card me-1"></i>
                                            ID: {{ $user->id }}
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
                                <div class="d-flex flex-column">
                                    <div class="badge rounded-pill px-3 py-2 mb-1"
                                         style="background: #f8d7da; color: #dc3545; font-size: 0.8rem;">
                                        <i class="fas fa-calendar-times me-1"></i>
                                        {{ $user->deleted_at->format('d M Y') }}
                                    </div>
                                    <small class="text-muted text-center">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $user->deleted_at->format('H:i') }}
                                    </small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-3">
                                    <form action="{{ route('admin.users.restore', $user->id) }}"
                                          method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn rounded-custom shadow-sm"
                                                style="
                                                    background: linear-gradient(135deg, #28a745, #20c997);
                                                    color: white;
                                                    border: none;
                                                    padding: 0.5rem 1rem;
                                                    transition: all 0.3s ease;
                                                ">
                                            <i class="fas fa-undo me-1"></i> Restore
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.forceDelete', $user->id) }}"
                                          method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn rounded-custom shadow-sm"
                                                style="
                                                    background: var(--gradient-primary);
                                                    color: white;
                                                    border: none;
                                                    padding: 0.5rem 1rem;
                                                    transition: all 0.3s ease;
                                                "
                                                onclick="return confirmDeletePermanent()">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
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
                                            border: 1px solid #dee2e6;
                                            color: #6c757d;
                                            padding: 0.5rem 0.75rem;
                                          ">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link rounded-custom"
                                       href="{{ $users->previousPageUrl() }}"
                                       style="
                                        border: 1px solid #6c757d;
                                        color: #6c757d;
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
                                                background: linear-gradient(135deg, #6c757d, #5a6268);
                                                border-color: #6c757d;
                                                color: white;
                                                padding: 0.5rem 0.75rem;
                                              ">
                                            {{ $page }}
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link rounded-custom"
                                           href="{{ $url }}"
                                           style="
                                            border: 1px solid #6c757d;
                                            color: #6c757d;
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
                                    <a class="page-link rounded-custom"
                                       href="{{ $users->nextPageUrl() }}"
                                       style="
                                        border: 1px solid #6c757d;
                                        color: #6c757d;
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
                                            border: 1px solid #dee2e6;
                                            color: #6c757d;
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
    @endif
</div>

<style>
    /* Table row hover effect */
    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: #fff5f5 !important;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    /* Button hover effects */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md) !important;
    }

    .btn[style*="background: linear-gradient(135deg, #28a745, #20c997)"]:hover {
        background: linear-gradient(135deg, #20c997, #28a745) !important;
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

    /* Warning alert */
    .modern-card.border-0.mb-4 {
        transition: transform 0.3s ease;
    }

    .modern-card.border-0.mb-4:hover {
        transform: translateY(-2px);
    }

    /* Stats card styling */
    .modern-card.border-0.rounded-custom.shadow-sm {
        transition: transform 0.3s ease;
    }

    .modern-card.border-0.rounded-custom.shadow-sm:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md) !important;
    }

    /* Pagination styling */
    .page-link {
        margin: 0 2px;
        transition: all 0.3s ease;
    }

    .page-link:hover {
        background: #f8d7da !important;
        color: #dc3545 !important;
        border-color: #dc3545 !important;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm) !important;
    }

    .page-item.active .page-link {
        box-shadow: var(--shadow-sm);
    }

    /* New user highlight */
    tr[style*="background: #fff5f5"] {
        position: relative;
    }

    tr[style*="background: #fff5f5"]::before {
        content: '🆕 Baru';
        position: absolute;
        top: 8px;
        left: -10px;
        background: var(--gradient-primary);
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 600;
        transform: rotate(-15deg);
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

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        .d-flex.justify-content-center.gap-3 {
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

        tr[style*="background: #fff5f5"]::before {
            left: -5px;
            top: 5px;
            font-size: 0.6rem;
            padding: 1px 6px;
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

        // Restore button hover effects
        const restoreButtons = document.querySelectorAll('form[action*="restore"] button');
        restoreButtons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #20c997, #28a745)';
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = 'var(--shadow-md)';
            });

            btn.addEventListener('mouseleave', function() {
                this.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'var(--shadow-sm)';
            });
        });

        // Delete permanent button hover effects
        const deleteButtons = document.querySelectorAll('form[action*="forceDelete"] button');
        deleteButtons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, var(--primary-red-dark), var(--primary-red))';
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = 'var(--shadow-md)';
            });

            btn.addEventListener('mouseleave', function() {
                this.style.background = 'var(--gradient-primary)';
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'var(--shadow-sm)';
            });
        });

        // Warning alert hover effect
        const warningAlert = document.querySelector('.modern-card.border-0.mb-4');
        if (warningAlert) {
            warningAlert.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });

            warningAlert.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        }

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
                if (!this.parentElement.classList.contains('active') && !this.parentElement.classList.contains('disabled')) {
                    this.style.background = '#f8d7da';
                    this.style.color = '#dc3545';
                    this.style.borderColor = '#dc3545';
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                }
            });

            link.addEventListener('mouseleave', function() {
                if (!this.parentElement.classList.contains('active') && !this.parentElement.classList.contains('disabled')) {
                    this.style.background = '';
                    this.style.color = '#6c757d';
                    this.style.borderColor = '#6c757d';
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                }
            });
        });

        // Add time ago tooltips
        const deletedDates = document.querySelectorAll('td:nth-child(3) .badge');
        deletedDates.forEach(badge => {
            const dateText = badge.textContent.trim();
            const dateMatch = dateText.match(/\d{1,2} \w{3} \d{4}/);
            if (dateMatch) {
                const date = new Date(dateMatch[0]);
                const daysAgo = Math.floor((new Date() - date) / (1000 * 60 * 60 * 24));
                let timeAgo = '';
                if (daysAgo === 0) timeAgo = 'Hari ini';
                else if (daysAgo === 1) timeAgo = 'Kemarin';
                else if (daysAgo < 7) timeAgo = `${daysAgo} hari yang lalu`;
                else if (daysAgo < 30) timeAgo = `${Math.floor(daysAgo / 7)} minggu yang lalu`;
                else timeAgo = `${Math.floor(daysAgo / 30)} bulan yang lalu`;

                badge.title = `Dihapus ${timeAgo}`;
            }
        });
    });

    function confirmDeletePermanent() {
        return confirm('⚠️ PERINGATAN! HAPUS PERMANEN\n\nApakah Anda yakin ingin menghapus PERMANEN user ini?\n\nTindakan ini TIDAK DAPAT DIURUNG kembali.\nSemua data user akan hilang selamanya dari sistem.');
    }
</script>
@endsection
