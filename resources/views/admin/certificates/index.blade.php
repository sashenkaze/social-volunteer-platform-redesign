@extends('templates.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-award me-2"></i>Daftar Sertifikat
            </h1>
            <div class="text-muted">
                Total: {{ $registrations->total() }} sertifikat
            </div>
        </div>

        <div class="row">
            @forelse($registrations as $registration)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0 fw-bold">{{ $registration->activity->title ?? 'N/A' }}</h6>
                            <small>
                                {{ \Carbon\Carbon::parse($registration->activity->date_start)->format('d M Y') }}
                            </small>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="text-primary">{{ $registration->user->name ?? 'User Tidak Ditemukan' }}</h6>
                                <small class="text-muted">{{ $registration->user->email ?? 'Email tidak ada' }}</small>
                            </div>

                            @if ($registration->attendance)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Status Absensi:</span>
                                        @php
                                            $statusColor =
                                                [
                                                    'hadir' => 'success',
                                                    'terlambat' => 'warning',
                                                    'tidak_hadir' => 'danger',
                                                ][$registration->attendance->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ ucfirst($registration->attendance->status) }}
                                        </span>
                                    </div>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($registration->attendance->created_at)->format('d M Y H:i') }}
                                    </small>
                                </div>
                            @endif

                            @if ($registration->feedback)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Rating:</span>
                                        <div>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="bi bi-star{{ $i <= $registration->feedback->rating ? '-fill' : '' }}
                                        text-{{ $i <= $registration->feedback->rating ? 'warning' : 'muted' }}"></i>
                                            @endfor
                                            <small class="ms-1">({{ $registration->feedback->rating }}/5)</small>
                                        </div>
                                    </div>
                                    @if ($registration->feedback->comment)
                                        <div class="bg-light p-2 rounded">
                                            <small class="text-muted">
                                                <i class="bi bi-chat-left me-1"></i>
                                                {{ Str::limit($registration->feedback->comment, 60) }}
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="border-top pt-2">
                                <small class="text-muted">
                                    <strong>Tanggal Pendaftaran:</strong>
                                    {{ \Carbon\Carbon::parse($registration->created_at)->format('d M Y') }}
                                </small>
                            </div>
                        </div>

                        <div class="card-footer bg-transparent">
                            <div class="d-grid">
                                @if ($registration->attendance && in_array($registration->attendance->status, ['hadir', 'terlambat']))
                                    <a href="{{ route('admin.certificates.generate', $registration->id) }}"
                                        class="btn btn-danger btn-sm" target="_blank">
                                        <i class="bi bi-download me-1"></i> Download Sertifikat PDF
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        <i class="bi bi-x-circle me-1"></i> Tidak Berhak Sertifikat
                                    </button>
                                    <small class="text-center text-muted mt-1">
                                        Status: {{ ucfirst($registration->attendance->status ?? 'tidak hadir') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-award display-1 text-muted"></i>
                            <h4 class="mt-3">Belum ada sertifikat</h4>
                            <p class="text-muted">Tidak ada user yang telah menyelesaikan kegiatan.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($registrations->hasPages())
            <div class="mt-4">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }
    </style>
@endpush
