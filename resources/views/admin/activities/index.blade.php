@extends('templates.app')

@section('content')
    <div class="container py-5">

        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold gradient-text mb-2">
                    <i class="fas fa-calendar-alt me-2"></i>Manajemen Kegiatan
                </h2>
                <p class="text-muted">Kelola semua kegiatan relawan di platform</p>
            </div>
            <div class="d-flex gap-3">
                <a href="{{ route('admin.activities.export') }}"
                   class="btn shadow-custom rounded-custom"
                   style="background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                    <i class="fas fa-file-excel me-2"></i> Export (.xlsx)
                </a>
                <a href="{{ route('admin.activities.create') }}"
                   class="btn shadow-custom rounded-custom"
                   style="background: var(--gradient-primary); color: white;">
                    <i class="fas fa-plus me-2"></i> Tambah Kegiatan
                </a>
                <a href="{{ route('admin.activities.trash') }}"
                   class="btn shadow-custom rounded-custom"
                   style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white;">
                    <i class="fas fa-trash-restore me-2"></i> Data Trash
                </a>
            </div>
        </div>

        {{-- Alert Messages --}}
        @if (Session::get('success'))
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
                        <strong class="text-success">{{ Session::get('success') }}</strong>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if (Session::get('failed'))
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
                        <strong class="text-danger">{{ Session::get('failed') }}</strong>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        {{-- Table Container --}}
        <div class="modern-card border-0 rounded-custom shadow-lg">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr style="background: var(--gradient-primary);">
                            <th class="text-white fw-semibold py-3" style="border-top-left-radius: 10px; width: 50px;">
                                #
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 150px;">
                                Thumbnail
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Judul
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 120px;">
                                Tanggal
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 150px;">
                                Lokasi
                            </th>
                            <th class="text-white fw-semibold py-3" style="width: 100px;">
                                Status
                            </th>
                            <th class="text-white fw-semibold py-3 text-center" style="border-top-right-radius: 10px; width: 180px;">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $key => $item)
                            <tr class="modern-card border-0" style="border-bottom: 1px solid var(--accent-pink); transition: all 0.3s ease;">
                                <td class="fw-bold text-center" style="color: var(--primary-red);">
                                    {{ $key + 1 }}
                                </td>
                                <td>
                                    <div class="rounded-custom overflow-hidden shadow-sm" style="width: 120px; height: 80px;">
                                        <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="Thumbnail"
                                             class="w-100 h-100 object-fit-cover"
                                             style="transition: transform 0.3s ease;"
                                             onmouseover="this.style.transform='scale(1.1)'"
                                             onmouseout="this.style.transform='scale(1)'">
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-truncate" style="max-width: 200px; color: var(--text-dark);">
                                        {{ $item->title }}
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="badge rounded-pill px-3 py-2 mb-1"
                                             style="background: var(--accent-red-light); color: var(--primary-red); font-size: 0.8rem;">
                                            {{ \Carbon\Carbon::parse($item->date_start)->format('d M Y') }}
                                        </div>
                                        <div class="text-muted small">s/d</div>
                                        <div class="badge rounded-pill px-3 py-2 mt-1"
                                             style="background: var(--accent-red-light); color: var(--primary-red); font-size: 0.8rem;">
                                            {{ \Carbon\Carbon::parse($item->date_end)->format('d M Y') }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 150px; color: var(--text-dark);">
                                        <i class="fas fa-map-marker-alt me-1" style="color: var(--primary-red);"></i>
                                        {{ $item->location }}
                                    </div>
                                </td>
                                <td>
                                    @if ($item->actived)
                                        <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                              style="background: linear-gradient(135deg, #28a745, #20c997); color: white; font-weight: 600;">
                                            <i class="fas fa-check-circle me-1"></i>Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                              style="background: linear-gradient(135deg, #6c757d, #5a6268); color: white; font-weight: 600;">
                                            <i class="fas fa-times-circle me-1"></i>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-2 align-items-center">
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm rounded-custom shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#detailModal{{ $item->id }}"
                                                    style="background: var(--accent-red-light); color: var(--primary-red); border: 1px solid var(--primary-red);">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </button>
                                            <a href="{{ route('admin.activities.edit', $item->id) }}"
                                               class="btn btn-sm rounded-custom shadow-sm"
                                               style="background: var(--gradient-primary); color: white;">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                        </div>
                                        <div class="d-flex gap-2">
                                            @if ($item->actived == 1)
                                                <form action="{{ route('admin.activities.patch', $item['id']) }}" method="POST"
                                                      class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm rounded-custom shadow-sm"
                                                            style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; border: none;">
                                                        <i class="fas fa-ban me-1"></i>Non-Aktifkan
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.activities.destroy', $item->id) }}" method="POST"
                                                  class="d-inline m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm rounded-custom shadow-sm"
                                                        style="background: var(--gradient-primary); color: white; border: none;"
                                                        onclick="return confirm('Yakin mau hapus data ini?')">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Detail --}}
                            <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1"
                                 aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                                    <div class="modal-content rounded-custom border-0 shadow-lg">
                                        <div class="modal-header border-0 p-4"
                                             style="background: var(--gradient-primary); border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                            <h5 class="modal-title text-white fw-bold" id="detailModalLabel{{ $item->id }}">
                                                <i class="fas fa-info-circle me-2"></i>{{ $item->title }}
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="text-center mb-4">
                                                <div class="rounded-custom shadow-sm">
                                                    <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="Thumbnail"
                                                         class="rounded w-75">
                                                </div>
                                            </div>

                                            <div class="row g-3 mb-4">
                                                <div class="col-md-6">
                                                    <div class="modern-card border-0 p-3"
                                                         style="background: var(--accent-red-light); border-radius: 10px;">
                                                        <h6 class="fw-semibold mb-2" style="color: var(--primary-red);">
                                                            <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                                                        </h6>
                                                        <p class="mb-0">{{ $item->location }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="modern-card border-0 p-3"
                                                         style="background: var(--accent-red-light); border-radius: 10px;">
                                                        <h6 class="fw-semibold mb-2" style="color: var(--primary-red);">
                                                            <i class="fas fa-clock me-2"></i>Jam
                                                        </h6>
                                                        <p class="mb-0">
                                                            {{ \Carbon\Carbon::parse($item->time_start)->format('H:i') }} -
                                                            {{ \Carbon\Carbon::parse($item->time_end)->format('H:i') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 mb-4">
                                                <div class="col-md-6">
                                                    <div class="modern-card border-0 p-3"
                                                         style="background: var(--accent-red-light); border-radius: 10px;">
                                                        <h6 class="fw-semibold mb-2" style="color: var(--primary-red);">
                                                            <i class="fas fa-calendar-alt me-2"></i>Tanggal Mulai
                                                        </h6>
                                                        <p class="mb-0">{{ \Carbon\Carbon::parse($item->date_start)->format('d M Y') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="modern-card border-0 p-3"
                                                         style="background: var(--accent-red-light); border-radius: 10px;">
                                                        <h6 class="fw-semibold mb-2" style="color: var(--primary-red);">
                                                            <i class="fas fa-calendar-alt me-2"></i>Tanggal Selesai
                                                        </h6>
                                                        <p class="mb-0">{{ \Carbon\Carbon::parse($item->date_end)->format('d M Y') }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <div class="modern-card border-0 p-3"
                                                     style="background: var(--accent-red-light); border-radius: 10px;">
                                                    <h6 class="fw-semibold mb-2" style="color: var(--primary-red);">
                                                        <i class="fas fa-tag me-2"></i>Status
                                                    </h6>
                                                    @if ($item->actived)
                                                        <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                                              style="background: linear-gradient(135deg, #28a745, #20c997); color: white; font-weight: 600;">
                                                            <i class="fas fa-check-circle me-1"></i>Aktif
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                                              style="background: linear-gradient(135deg, #6c757d, #5a6268); color: white; font-weight: 600;">
                                                            <i class="fas fa-times-circle me-1"></i>Nonaktif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="modern-card border-0 p-4"
                                                 style="background: var(--secondary-gray); border-radius: 10px;">
                                                <h6 class="fw-semibold mb-3 gradient-text">
                                                    <i class="fas fa-align-left me-2"></i>Deskripsi Kegiatan
                                                </h6>
                                                <div class="activity-description"
                                                     style="line-height: 1.6; color: var(--text-dark); white-space: pre-line;">
                                                    {{ $item->description }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 p-4"
                                             style="background: var(--secondary-gray); border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
                                            <button type="button" class="btn rounded-custom shadow-sm"
                                                    style="background: var(--gradient-primary); color: white; padding: 0.5rem 1.5rem;"
                                                    data-bs-dismiss="modal">
                                                <i class="fas fa-times me-2"></i>Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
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

        /* Modal styling */
        .modal-content {
            border: none !important;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        /* Badge styling */
        .badge {
            transition: all 0.3s ease;
        }

        .badge:hover {
            transform: scale(1.05);
        }

        /* Image hover effect */
        .object-fit-cover {
            object-fit: cover;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 1rem;
            }

            .table-responsive {
                border-radius: 10px;
                overflow: hidden;
            }

            .modal-dialog {
                margin: 1rem;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.75rem !important;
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

            // Add confirm dialog for delete with better styling
            const deleteForms = document.querySelectorAll('form[method="POST"] button[type="submit"]');
            deleteForms.forEach(button => {
                if (button.textContent.includes('Hapus')) {
                    button.addEventListener('click', function(e) {
                        if (!confirm('Yakin mau hapus data ini?')) {
                            e.preventDefault();
                        }
                    });
                }
            });

            // Button hover effects
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    if (!this.classList.contains('btn-close')) {
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = 'var(--shadow-md)';
                    }
                });

                btn.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('btn-close')) {
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'var(--shadow-sm)';
                    }
                });
            });
        });
    </script>
@endsection
