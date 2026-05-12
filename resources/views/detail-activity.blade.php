{{-- detail-activity.blade.php --}}
@extends('templates.app')

@section('content')
    @include('modals.register', ['activity' => $activity, 'registration' => $registration])

    @if ($registration && $registration->status === 'approved')
        @include('modals.attendance', ['registration' => $registration])
        @include('modals.feedback', ['registration' => $registration])
    @endif

<style>
    .icon-box {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg,#ffe6e6,#ffcccc);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc3545;
        margin-right: 15px;
        flex-shrink: 0; /* BIAR GAK PERNAH KEGENCET */
    }

    .info-row {
        display: flex;
        align-items: flex-start;
        margin-bottom: 18px;
    }
</style>

    <div class="container py-5">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb" style="background: transparent; padding: 0;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home.activities.all') }}" class="fw-semibold text-decoration-none"
                       style="color:#dc3545"
                       onmouseover="this.style.color='#ff6b6b'"
                       onmouseout="this.style.color='#dc3545'">
                       <i class="fas fa-arrow-left me-2"></i>Semua Kegiatan
                    </a>
                </li>
                <li class="breadcrumb-item active text-muted">Detail Kegiatan</li>
            </ol>
        </nav>

        <div class="row g-4">

            {{-- Main Content --}}
            <div class="col-lg-8">

                {{-- Banner --}}
                <div class="modern-card mb-4 border-0 overflow-hidden"
                     style="border-radius:16px; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
                    <img src="{{ asset('storage/' . $activity->thumbnail) }}"
                         class="w-100"
                         style="height:400px; object-fit:cover;"
                         alt="{{ $activity->title }}">
                </div>

                {{-- Description --}}
                <div class="modern-card border-0"
                     style="
                        background:white;
                        border-radius:16px;
                        padding:30px;
                        box-shadow:0 8px 25px rgba(0,0,0,0.1);
                        border-top:4px solid #dc3545;
                     ">
                    <h4 class="fw-bold mb-4"
                        style="
                            background:linear-gradient(45deg,#dc3545,#ff6b6b);
                            -webkit-background-clip:text;
                            color:transparent;
                        ">
                        <i class="fas fa-info-circle me-2"></i>Deskripsi Kegiatan
                    </h4>

                    <div class="activity-description"
                         style="line-height:1.8; font-size:1.05rem; white-space:pre-line; color:#333;">
                        {{ $activity->description }}
                    </div>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:100px">

                    {{-- Info Card --}}
                    <div class="modern-card mb-4 border-0"
                         style="
                             background:white;
                             border-radius:16px;
                             padding:25px;
                             box-shadow:0 8px 25px rgba(0,0,0,0.1);
                             border-top:4px solid #dc3545;
                         ">
                        <h5 class="fw-bold mb-4">{{ $activity->title }}</h5>

                        {{-- DATE --}}
                        <div class="info-row">
                            <div class="icon-box">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <small class="text-muted">Periode Kegiatan</small>
                                <div class="fw-semibold" style="color:#333">
                                    {{ \Carbon\Carbon::parse($activity->date_start)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($activity->date_end)->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        {{-- TIME --}}
                        <div class="info-row">
                            <div class="icon-box">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <small class="text-muted">Jam Kegiatan</small>
                                <div class="fw-semibold" style="color:#333">
                                    {{ \Carbon\Carbon::parse($activity->time_start)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($activity->time_end)->format('H:i') }}
                                </div>
                            </div>
                        </div>

                        {{-- LOCATION --}}
                        <div class="info-row">
                            <div class="icon-box">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <small class="text-muted">Lokasi</small>
                                <div class="fw-semibold" style="color:#333">
                                    {{ $activity->location }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    @php
                        $hasAttendance = $registration?->attendance;
                        $hasFeedback = $registration?->feedback;
                    @endphp

                    <div class="d-grid gap-3">
                        {{-- (rest of your button logic stays the same, no need to touch) --}}
                        @if (!$registration)
                            <button data-bs-toggle="modal" data-bs-target="#regisModal"
                                class="btn btn-lg fw-bold py-3"
                                style="
                                    background:linear-gradient(135deg,#dc3545,#ff6b6b);
                                    color:white;
                                    border:none; border-radius:12px;
                                    box-shadow:0 4px 15px rgba(220,53,69,.3);
                                    transition:.3s;">
                                <i class="fas fa-user-plus me-2"></i>Jadi Relawan
                            </button>

                        @elseif ($registration->status === 'pending')
                            <button disabled
                                class="btn btn-lg fw-bold py-3"
                                style="
                                    background:linear-gradient(135deg,#6c757d,#5a6268);
                                    color:white; border-radius:12px;">
                                <i class="fas fa-clock me-2"></i>Menunggu Persetujuan...
                            </button>

                        @elseif ($registration->status === 'rejected')
                            <button data-bs-toggle="modal" data-bs-target="#regisModal"
                                class="btn btn-lg fw-bold py-3"
                                style="
                                    background:linear-gradient(135deg,#dc3545,#ff6b6b);
                                    color:white;
                                    border-radius:12px;">
                                <i class="fas fa-redo me-2"></i>Daftar Lagi
                            </button>

                            <div class="alert modern-card p-3"
                                 style="
                                     background:linear-gradient(135deg,#f8d7da,#f5c6cb);
                                     border-left:4px solid #dc3545; border-radius:10px;">
                                <small class="text-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    Ditolak {{ $registration->admin_notes ?? '' }}
                                </small>
                            </div>

                        @elseif ($registration->status === 'approved')

                            @if (!$hasAttendance)
                                <button data-bs-toggle="modal" data-bs-target="#attendanceModal"
                                    class="btn btn-lg fw-bold py-3"
                                    style="
                                        background:linear-gradient(135deg,#28a745,#20c997);
                                        color:white; border-radius:12px;">
                                    <i class="fas fa-clipboard-check me-2"></i>Isi Absensi
                                </button>

                            @elseif ($hasAttendance && !$hasFeedback)
                                <button data-bs-toggle="modal" data-bs-target="#feedbackModal"
                                    class="btn btn-lg fw-bold py-3"
                                    style="
                                        background:linear-gradient(135deg,#007bff,#17a2b8);
                                        color:white; border-radius:12px;">
                                    <i class="fas fa-comment-dots me-2"></i>Isi Feedback
                                </button>

                            @else
                                <button disabled
                                    class="btn btn-lg fw-bold py-3"
                                    style="
                                        background:linear-gradient(135deg,#6c757d,#5a6268);
                                        color:white; border-radius:12px;">
                                    <i class="fas fa-check-circle me-2"></i>Kegiatan Selesai
                                </button>

                                @if ($registration->attendance && in_array($registration->attendance->status, ['hadir', 'terlambat']))
                                    <a href="{{ route('certificate.generate', $activity->id) }}"
                                       target="_blank"
                                       class="btn btn-lg fw-bold py-3"
                                       style="
                                           background:white;
                                           border:2px solid #dc3545;
                                           color:#dc3545;
                                           border-radius:12px;
                                           transition:.3s;">
                                        <i class="fas fa-download me-2"></i>Unduh Sertifikat (PDF)
                                    </a>
                                @else
                                    <div class="alert modern-card p-3"
                                         style="
                                             background:linear-gradient(135deg,#fff3cd,#ffeaa7);
                                             border-left:4px solid #ffc107;
                                             border-radius:10px;">
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Tidak hadir → tidak dapat sertifikat.
                                        </small>
                                    </div>
                                @endif
                            @endif
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@if(session('attendance_done'))
<script>
document.addEventListener('DOMContentLoaded',()=>{
    new bootstrap.Modal(document.getElementById('feedbackModal')).show();
});
</script>
@endif
@endpush
