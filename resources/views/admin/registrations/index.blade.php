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
                <i class="fas fa-clipboard-list fa-2x gradient-text"></i>
            </div>
        </div>
        <h2 class="fw-bold gradient-text mb-3">Data Pendaftaran Relawan</h2>
        <p class="text-muted">Kelola pendaftaran relawan untuk berbagai kegiatan</p>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-5">
        <div class="col-md-3 mb-4">
            <div class="modern-card border-0 rounded-custom shadow-sm h-100"
                 style="border-left: 4px solid #ffc107;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Pendaftaran</h6>
                            <h3 class="fw-bold mb-0">{{ $registrations->count() }}</h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: #fff3cd;">
                            <i class="fas fa-users" style="color: #ffc107;"></i>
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
                            <h6 class="text-muted mb-2">Menunggu Persetujuan</h6>
                            <h3 class="fw-bold mb-0">{{ $registrations->where('status', 'pending')->count() }}</h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: var(--accent-red-light);">
                            <i class="fas fa-clock gradient-text"></i>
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
                            <h6 class="text-muted mb-2">Disetujui</h6>
                            <h3 class="fw-bold mb-0">{{ $registrations->where('status', 'approved')->count() }}</h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: #e8f5e9;">
                            <i class="fas fa-check" style="color: #28a745;"></i>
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
                            <h6 class="text-muted mb-2">Ditolak</h6>
                            <h3 class="fw-bold mb-0">{{ $registrations->where('status', 'rejected')->count() }}</h3>
                        </div>
                        <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px; background: #f8d7da;">
                            <i class="fas fa-times" style="color: #dc3545;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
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

    {{-- Table Container --}}
    @if($registrations->isEmpty())
        <div class="text-center py-5">
            <div class="modern-card border-0 d-inline-block text-center p-5"
                 style="max-width: 500px; background: var(--secondary-gray);">
                <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 80px; height: 80px; background: var(--accent-red-light);">
                    <i class="fas fa-users-slash fa-2x gradient-text"></i>
                </div>
                <h4 class="text-muted mb-3">Belum Ada Pendaftaran</h4>
                <p class="text-muted mb-4">Tidak ada relawan yang mendaftar ke kegiatan saat ini</p>
            </div>
        </div>
    @else
        <div class="modern-card border-0 rounded-custom shadow-lg">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr style="background: var(--gradient-primary);">
                            <th class="text-white fw-semibold py-3" style="border-top-left-radius: 10px; width: 50px;">
                                #
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Relawan
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Aktivitas
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Alasan Bergabung
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Kontak
                            </th>
                            <th class="text-white fw-semibold py-3">
                                Status
                            </th>
                            <th class="text-white fw-semibold py-3 text-center" style="border-top-right-radius: 10px; width: 200px;">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $reg)
                        <tr class="modern-card border-0"
                            style="border-bottom: 1px solid var(--accent-pink); transition: all 0.3s ease;">
                            <td class="fw-bold text-center" style="color: var(--primary-red);">
                                {{ $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; background: var(--accent-red-light);">
                                        <i class="fas fa-user gradient-text"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="color: var(--text-dark);">
                                            {{ $reg->user->name }}
                                        </div>
                                        <small class="text-muted">
                                            Bergabung: {{ $reg->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px; color: var(--text-dark);">
                                    <i class="fas fa-calendar-alt me-1" style="color: var(--primary-red);"></i>
                                    {{ $reg->activity->title }}
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $reg->activity->date_start->format('d M Y') }}
                                </small>
                            </td>
                            <td>
                                <div class="reason-popover"
                                     data-bs-toggle="popover"
                                     data-bs-placement="top"
                                     data-bs-content="{{ $reg->reason ?? 'Tidak ada alasan yang diberikan' }}"
                                     data-bs-trigger="hover">
                                    <div class="text-truncate" style="max-width: 150px; color: var(--text-dark);">
                                        {{ $reg->reason ? Str::limit($reg->reason, 50) : '-' }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <div>
                                        <i class="fas fa-phone me-2" style="color: var(--primary-red);"></i>
                                        <small class="text-muted">{{ $reg->phone ?? 'Tidak ada' }}</small>
                                    </div>
                                    <div>
                                        <i class="fas fa-envelope me-2" style="color: var(--primary-red);"></i>
                                        <small class="text-muted">{{ $reg->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($reg->status === 'pending')
                                    <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                          style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: #212529; font-weight: 600;">
                                        <i class="fas fa-clock me-1"></i>Pending
                                    </span>
                                @elseif($reg->status === 'approved')
                                    <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                          style="background: linear-gradient(135deg, #28a745, #20c997); color: white; font-weight: 600;">
                                        <i class="fas fa-check me-1"></i>Approved
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 shadow-sm"
                                          style="background: linear-gradient(135deg, #dc3545, #e83e8c); color: white; font-weight: 600;">
                                        <i class="fas fa-times me-1"></i>Rejected
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($reg->status === 'pending')
                                    <div class="d-flex flex-column gap-2">
                                        <form action="{{ route('admin.registrations.approve', $reg->id) }}"
                                              method="POST" class="m-0">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-sm rounded-custom shadow-sm w-100"
                                                    style="
                                                        background: linear-gradient(135deg, #28a745, #20c997);
                                                        color: white;
                                                        border: none;
                                                        transition: all 0.3s ease;
                                                    ">
                                                <i class="fas fa-check me-1"></i>Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.registrations.reject', $reg->id) }}"
                                              method="POST" class="m-0">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-sm rounded-custom shadow-sm w-100"
                                                    style="
                                                        background: var(--gradient-primary);
                                                        color: white;
                                                        border: none;
                                                        transition: all 0.3s ease;
                                                    "
                                                    onclick="return confirmReject()">
                                                <i class="fas fa-times me-1"></i>Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-center">
                                        <small class="text-muted fst-italic">
                                            @if($reg->status === 'approved')
                                                <i class="fas fa-check-circle text-success me-1"></i>
                                                Disetujui pada {{ $reg->updated_at->format('d M Y') }}
                                            @else
                                                <i class="fas fa-times-circle text-danger me-1"></i>
                                                Ditolak pada {{ $reg->updated_at->format('d M Y') }}
                                            @endif
                                        </small>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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

    .btn[style*="background: linear-gradient(135deg, #28a745, #20c997)"]:hover {
        background: linear-gradient(135deg, #20c997, #28a745) !important;
    }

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
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            display: none;
        }

        .table tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid var(--accent-pink);
            border-radius: 10px;
            padding: 1rem;
        }

        .table tbody td {
            display: block;
            text-align: left;
            border: none;
            padding: 0.5rem 0;
            position: relative;
        }

        .table tbody td::before {
            content: attr(data-label);
            position: absolute;
            left: 0;
            top: 0;
            font-weight: 600;
            color: var(--primary-red);
            font-size: 0.875rem;
        }

        .table tbody td:not(:first-child) {
            padding-left: 120px;
        }

        /* Hide specific columns on mobile */
        .table tbody td:nth-child(3),
        .table tbody td:nth-child(4) {
            display: none;
        }

        .row.mb-5 {
            margin-bottom: 1rem !important;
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
                customClass: 'registration-popover'
            });
        });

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

        // Add data-label attributes for mobile view
        if (window.innerWidth <= 768) {
            const labels = ['#', 'Relawan', 'Aktivitas', 'Alasan', 'Kontak', 'Status', 'Aksi'];
            const cells = document.querySelectorAll('tbody td');

            cells.forEach((cell, index) => {
                const labelIndex = index % 7;
                cell.setAttribute('data-label', labels[labelIndex] + ':');
            });
        }
    });

    function confirmReject() {
        return confirm('Apakah Anda yakin ingin menolak pendaftaran ini?\n\nRelawan akan menerima notifikasi penolakan.');
    }
</script>
@endsection
