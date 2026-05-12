{{-- register.blade.php Modal --}}
@props(['activity', 'registration' => null])

<div class="modal fade" id="regisModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-custom shadow-lg border-0 overflow-hidden">
            <form action="{{ route('activities.register', $activity->id) }}" method="POST">
                @csrf

                {{-- Modal Header --}}
                <div class="modal-header border-0 p-4"
                     style="background: var(--gradient-primary);">
                    <div class="w-100">
                        <h5 class="modal-title fw-bold mb-1 text-white">
                            @if ($registration && $registration->status === 'rejected')
                                <i class="fas fa-redo me-2"></i>Daftar Ulang sebagai Relawan
                            @else
                                <i class="fas fa-user-plus me-2"></i>Jadi Relawan
                            @endif
                        </h5>
                        <p class="mb-0 text-white opacity-90" style="font-size: 0.9rem;">
                            {{ $activity->title }}
                        </p>
                    </div>
                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>
                </div>

                {{-- Modal Body --}}
                <div class="modal-body p-4">
                    {{-- Warning Alert for Rejected --}}
                    @if ($registration && $registration->status === 'rejected')
                        <div class="alert modern-card mb-4 p-3 border-0"
                             style="
                                background: var(--accent-red-light);
                                border-left: 4px solid var(--primary-red);
                             ">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-triangle text-danger me-3 mt-1" style="font-size: 1.2rem;"></i>
                                <div>
                                    <strong class="d-block text-danger mb-1">Pendaftaran sebelumnya ditolak</strong>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Activity Info --}}
                    <div class="modern-card mb-4 p-3 border-0"
                         style="background: var(--secondary-gray); border: 1px solid var(--accent-pink);">
                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">
                                    <i class="fas fa-user me-1"></i>Penyelenggara
                                </small>
                                <strong class="text-dark">{{ $activity->user->name ?? 'Admin' }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">
                                    <i class="fas fa-calendar me-1"></i>Tanggal
                                </small>
                                <strong class="text-dark">
                                    {{ \Carbon\Carbon::parse($activity->date_start)->format('d M Y') }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    {{-- Reason Textarea --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark mb-2">
                            <i class="fas fa-question-circle me-2" style="color: var(--primary-red);"></i>
                            Mengapa Anda ingin bergabung dalam kegiatan ini?
                        </label>
                        @error('reason')
                            <small class="text-danger d-block mb-2">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </small>
                        @enderror
                        <div class="input-group flex-nowrap">
                            <textarea name="reason"
                                      class="form-control"
                                      required
                                      style="
                                        border: 1px solid var(--accent-pink);
                                        padding: 1rem;
                                        min-height: 120px;
                                        resize: vertical;
                                      "
                                      placeholder="Ceritakan alasan Anda bergabung...">{{ old('reason', $registration->reason ?? '') }}</textarea>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Jelaskan motivasi Anda dalam 2-3 kalimat
                        </small>
                    </div>

                    {{-- Contact Info --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fas fa-phone me-2" style="color: var(--primary-red);"></i>Nomor HP
                            </label>
                            @error('phone')
                                <small class="text-danger d-block mb-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </small>
                            @enderror
                            <div class="input-group">
                                <span class="input-group-text border-end-0"
                                      style="
                                        background: white;
                                        border: 1px solid var(--accent-pink);
                                        color: var(--primary-red);
                                        padding-left: 1rem;
                                      ">
                                    <i class="fas fa-mobile-alt"></i>
                                </span>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       required
                                       style="
                                        border: 1px solid var(--accent-pink);
                                        border-left: none;
                                        padding: 0.875rem;
                                       "
                                       value="{{ old('phone', $registration->phone ?? '') }}"
                                       placeholder="0812-3456-7890">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fas fa-envelope me-2" style="color: var(--primary-red);"></i>Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"
                                      style="
                                        background: var(--secondary-gray);
                                        border: 1px solid var(--accent-pink);
                                        color: var(--text-light);
                                        padding-left: 1rem;
                                      ">
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="email"
                                       class="form-control"
                                       value="{{ auth()->user()->email ?? '' }}"
                                       readonly
                                       style="
                                        border: 1px solid var(--accent-pink);
                                        border-left: none;
                                        padding: 0.875rem;
                                        background: var(--secondary-gray);
                                        color: var(--text-light);
                                       ">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="modal-footer border-0 p-4"
                     style="background: var(--secondary-gray); border-top: 1px solid var(--accent-pink);">
                    <button type="button"
                            class="btn btn-outline-secondary px-4 fw-semibold rounded-custom"
                            data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit"
                            class="btn px-4 fw-bold rounded-custom shadow-sm"
                            style="
                                background: var(--gradient-primary);
                                color: white;
                                border: none;
                                min-width: 160px;
                            ">
                        @if ($registration && $registration->status === 'rejected')
                            <i class="fas fa-paper-plane me-2"></i>Kirim Ulang
                        @else
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pendaftaran
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Modal textarea styling */
    .modal textarea {
        display: block !important;
        width: 100% !important;
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
        line-height: 1.5;
    }

    .modal textarea.form-control {
        display: block !important;
        width: 100% !important;
    }

    /* Remove flex-nowrap from textarea container */
    .input-group.flex-nowrap {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: stretch !important;
    }

    .input-group.flex-nowrap > .input-group-text {
        flex: 0 0 auto;
    }

    .input-group.flex-nowrap > .form-control {
        flex: 1 1 auto;
        min-width: 0;
        width: 100% !important;
    }

    /* Modal specific styles */
    .modal-content {
        border: none !important;
    }

    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }

    .modal-header {
        position: relative;
    }

    .btn-close-white {
        filter: brightness(0) invert(1);
    }

    /* Form validation styles */
    .form-control:focus {
        border-color: var(--primary-red-light) !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25) !important;
    }

    .is-invalid {
        border-color: var(--primary-red) !important;
    }

    /* Button hover effects */
    .btn-outline-secondary:hover {
        background-color: var(--primary-red) !important;
        border-color: var(--primary-red) !important;
        color: white !important;
    }

    .btn[style*="background: var(--gradient-primary)"]:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-resize textarea
        const textarea = document.querySelector('textarea[name="reason"]');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }

        // Add hover effects for buttons
        const submitBtn = document.querySelector('button[type="submit"]');
        const cancelBtn = document.querySelector('button[data-bs-dismiss="modal"]');

        if (submitBtn) {
            submitBtn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = 'var(--shadow-lg)';
            });
            submitBtn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'var(--shadow-sm)';
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'var(--primary-red)';
                this.style.borderColor = 'var(--primary-red)';
                this.style.color = 'white';
            });
            cancelBtn.addEventListener('mouseleave', function() {
                this.style.backgroundColor = 'transparent';
                this.style.borderColor = '#6c757d';
                this.style.color = '#6c757d';
            });
        }
    });
</script>
