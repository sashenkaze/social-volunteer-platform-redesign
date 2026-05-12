@extends('templates.app')

@section('content')
    <div class="container py-5">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold gradient-text mb-2">
                    <i class="fas fa-trash-restore me-2"></i>Data Kegiatan Terhapus
                </h2>
                <p class="text-muted">Kelola data kegiatan yang telah dihapus</p>
            </div>
            <div>
                <a href="{{ route('admin.activities.index') }}"
                   class="btn shadow-custom rounded-custom"
                   style="
                        border: 2px solid var(--primary-red);
                        color: var(--primary-red);
                        background: transparent;
                        transition: all 0.3s ease;
                   ">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>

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

        {{-- Empty State --}}
        @if ($activities->isEmpty())
            <div class="text-center py-5">
                <div class="modern-card border-0 d-inline-block text-center p-5"
                     style="max-width: 500px; background: var(--secondary-gray);">
                    <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                         style="width: 80px; height: 80px; background: var(--accent-red-light);">
                        <i class="fas fa-trash-alt fa-2x gradient-text"></i>
                    </div>
                    <h4 class="text-muted mb-3">Tong Sampah Kosong</h4>
                    <p class="text-muted mb-4">Tidak ada data kegiatan yang dihapus</p>
                    <a href="{{ route('admin.activities.index') }}"
                       class="btn shadow-custom rounded-custom"
                       style="background: var(--gradient-primary); color: white; padding: 0.75rem 1.5rem;">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Kegiatan
                    </a>
                </div>
            </div>
        @else
            {{-- Table Container --}}
            <div class="modern-card border-0 rounded-custom shadow-lg">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #6c757d, #5a6268);">
                                <th class="text-white fw-semibold py-3" style="border-top-left-radius: 10px; width: 50px;">
                                    #
                                </th>
                                <th class="text-white fw-semibold py-3">
                                    Judul Kegiatan
                                </th>
                                <th class="text-white fw-semibold py-3" style="width: 120px;">
                                    Tanggal
                                </th>
                                <th class="text-white fw-semibold py-3" style="width: 150px;">
                                    Lokasi
                                </th>
                                <th class="text-white fw-semibold py-3 text-center" style="border-top-right-radius: 10px; width: 250px;">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $key => $activity)
                                <tr class="modern-card border-0"
                                    style="border-bottom: 1px solid var(--accent-pink); transition: all 0.3s ease;">
                                    <td class="fw-bold text-center" style="color: var(--primary-red);">
                                        {{ $key + 1 }}
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 300px; color: var(--text-dark);">
                                            <i class="fas fa-file-alt me-2" style="color: var(--primary-red);"></i>
                                            {{ $activity->title }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-times me-1"></i>
                                            Dihapus: {{ $activity->deleted_at->format('d M Y H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="badge rounded-pill px-3 py-2"
                                             style="background: var(--accent-red-light); color: var(--primary-red); font-size: 0.8rem;">
                                            {{ \Carbon\Carbon::parse($activity->date_start ?? $activity->date)->format('d M Y') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 150px; color: var(--text-dark);">
                                            <i class="fas fa-map-marker-alt me-1" style="color: var(--primary-red);"></i>
                                            {{ $activity->location }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-3">
                                            <form action="{{ route('admin.activities.restore', $activity->id) }}"
                                                  method="POST" class="d-inline m-0">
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
                                                    <i class="fas fa-undo me-1"></i> Kembalikan
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.activities.delete_permanent', $activity->id) }}"
                                                  method="POST" class="d-inline m-0">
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
            </div>

            {{-- Stats Card --}}
            <div class="row mt-4">
                <div class="col-md-4 mb-3">
                    <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                         style="border-left: 4px solid #6c757d;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Total Data Terhapus</h6>
                                    <h3 class="fw-bold mb-0">{{ $activities->count() }}</h3>
                                </div>
                                <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px; background: #e9ecef;">
                                    <i class="fas fa-trash" style="color: #6c757d;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                         style="border-left: 4px solid #28a745;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Bisa Dikembalikan</h6>
                                    <h3 class="fw-bold mb-0">{{ $activities->count() }}</h3>
                                </div>
                                <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px; background: #e8f5e9;">
                                    <i class="fas fa-undo" style="color: #28a745;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                         style="border-left: 4px solid var(--primary-red);">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Hati-hati!</h6>
                                    <h5 class="fw-bold mb-0 text-danger">Hapus Permanen</h5>
                                </div>
                                <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px; background: var(--accent-red-light);">
                                    <i class="fas fa-exclamation-triangle gradient-text"></i>
                                </div>
                            </div>
                            <small class="text-muted mt-3 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Data yang dihapus permanen tidak bisa dikembalikan
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        @endif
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

        /* Back button hover effect */
        .btn[style*="border: 2px solid var(--primary-red)"]:hover {
            background: var(--gradient-primary) !important;
            color: white !important;
            border-color: transparent !important;
        }

        /* Restore button hover effect */
        .btn[style*="background: linear-gradient(135deg, #28a745, #20c997)"]:hover {
            background: linear-gradient(135deg, #20c997, #28a745) !important;
        }

        /* Delete button hover effect */
        .btn[style*="background: var(--gradient-primary)"]:hover {
            background: linear-gradient(135deg, var(--primary-red-dark), var(--primary-red)) !important;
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

            .d-flex.justify-content-center.gap-3 {
                flex-direction: column;
                gap: 0.5rem !important;
            }

            .btn {
                width: 100% !important;
            }

            .row.mt-4 {
                margin-top: 1rem !important;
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

            // Add hover effects to all buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                if (!btn.hasAttribute('data-bs-dismiss')) {
                    btn.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = 'var(--shadow-md)';
                    });

                    btn.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'var(--shadow-sm)';
                    });
                }
            });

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
        });

        function confirmDeletePermanent() {
            return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus PERMANEN kegiatan ini?\n\nTindakan ini TIDAK DAPAT DIURUNG kembali.\nSemua data terkait kegiatan ini akan hilang selamanya.');
        }
    </script>
@endsection
