{{-- feedback.blade.php Modal --}}
@props(['registration'])

<div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-custom shadow-lg border-0 overflow-hidden">
            <form action="{{ route('feedback.store') }}" method="POST">
                @csrf
                <input type="hidden" name="registration_id" value="{{ $registration->id }}">

                {{-- Modal Header --}}
                <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #007bff, #17a2b8);">
                    <div class="w-100">
                        <h5 class="modal-title fw-bold mb-1 text-white">
                            <i class="fas fa-comment-dots me-2"></i>Beri Feedback
                        </h5>
                        <p class="mb-0 text-white opacity-90" style="font-size: 0.9rem;">
                            Bagikan pengalaman Anda mengikuti kegiatan ini
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                {{-- Modal Body --}}
                <div class="modal-body p-4">
                    {{-- Activity Info --}}
                    <div class="modern-card mb-4 p-3 border-0"
                        style="
                            background: #e3f2fd;
                            border: 1px solid #bee5eb;
                         ">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-star text-primary me-3" style="font-size: 1.5rem;"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Kegiatan yang diikuti</small>
                                <strong class="text-dark">{{ $registration->activity->title }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Comment --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark mb-2">
                            <i class="fas fa-comment me-2 text-primary"></i>
                            Komentar dan Ulasan
                        </label>
                        @error('comment')
                            <small class="text-danger d-block mb-2">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </small>
                        @enderror
                        <div class="input-group flex-nowrap">
                            <textarea name="comment" class="form-control" rows="4" required
                                style="
                                        border: 1px solid #bee5eb;
                                        padding: 1rem;
                                        min-height: 150px;
                                        resize: vertical;
                                      "
                                placeholder="Bagikan pengalaman, saran, atau kritik Anda...">{{ old('comment') }}</textarea>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Ceritakan pengalaman Anda selama mengikuti kegiatan
                        </small>
                    </div>

                    {{-- Rating --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark mb-2">
                            <i class="fas fa-star me-2 text-primary"></i>
                            Berikan Rating
                        </label>
                        @error('rating')
                            <small class="text-danger d-block mb-2">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </small>
                        @enderror
                        <div class="input-group">
                            <select name="rating" class="form-select" required
                                style="
                                        border: 1px solid #bee5eb;
                                        padding: 0.875rem;
                                        cursor: pointer;
                                    ">
                                <option value="" selected disabled>— Pilih Rating —</option>
                                <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>⭐ Sangat Kurang
                                </option>
                                <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>⭐⭐ Kurang</option>
                                <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ Cukup</option>
                                <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ Baik</option>
                                <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ Sangat Baik
                                </option>
                            </select>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Pilih 1-5 bintang berdasarkan kepuasan Anda
                        </small>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="modal-footer border-0 p-4" style="background: #f8f9fa; border-top: 1px solid #bee5eb;">
                    <button type="button" class="btn btn-outline-secondary px-4 fw-semibold rounded-custom"
                        data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn px-4 fw-bold rounded-custom shadow-sm"
                        style="
                                background: linear-gradient(135deg, #007bff, #17a2b8);
                                color: white;
                                border: none;
                                min-width: 160px;
                            ">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Modal feedback specific styles */
    #feedbackModal .modal-content {
        max-width: 600px;
        margin: 0 auto;
    }

    #feedbackModal textarea.form-control {
        display: block !important;
        width: 100% !important;
        line-height: 1.6;
        font-family: inherit;
    }

    #feedbackModal .input-group.flex-nowrap {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: stretch !important;
    }

    #feedbackModal .input-group.flex-nowrap>.input-group-text {
        flex: 0 0 auto;
    }

    #feedbackModal .input-group.flex-nowrap>.form-control {
        flex: 1 1 auto;
        min-width: 0;
        width: 100% !important;
    }

    #feedbackModal select.form-select option {
        padding: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    #feedbackModal select.form-select option::before {
        content: attr(data-icon);
        font-size: 1.1rem;
    }

    /* Star rating styling */
    .star-rating {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating label {
        font-size: 1.8rem;
        color: #ddd;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .star-rating label:hover,
    .star-rating label:hover~label {
        color: #ffc107;
    }

    .star-rating input[type="radio"]:checked~label {
        color: #ffc107;
    }

    /* Button hover effects for feedback modal */
    #feedbackModal .btn[style*="background: linear-gradient(135deg, #007bff, #17a2b8)"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3) !important;
    }

    #feedbackModal .btn-outline-secondary:hover {
        background-color: #007bff !important;
        border-color: #007bff !important;
        color: white !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-resize textarea for comment
        const commentTextarea = document.querySelector('#feedbackModal textarea[name="comment"]');
        if (commentTextarea) {
            commentTextarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Trigger initial resize
            commentTextarea.dispatchEvent(new Event('input'));
        }

        // Add hover effects for feedback modal buttons
        const feedbackSubmitBtn = document.querySelector('#feedbackModal button[type="submit"]');
        const feedbackCancelBtn = document.querySelector('#feedbackModal button[data-bs-dismiss="modal"]');

        if (feedbackSubmitBtn) {
            feedbackSubmitBtn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 8px 20px rgba(0, 123, 255, 0.3)';
            });
            feedbackSubmitBtn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'var(--shadow-sm)';
            });
        }

        if (feedbackCancelBtn) {
            feedbackCancelBtn.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#007bff';
                this.style.borderColor = '#007bff';
                this.style.color = 'white';
            });
            feedbackCancelBtn.addEventListener('mouseleave', function() {
                this.style.backgroundColor = 'transparent';
                this.style.borderColor = '#6c757d';
                this.style.color = '#6c757d';
            });
        }

        // Star rating system (alternative visual)
        const ratingSelect = document.querySelector('#feedbackModal select[name="rating"]');
        if (ratingSelect) {
            ratingSelect.addEventListener('change', function() {
                const selectedValue = this.value;
                const option = this.options[this.selectedIndex];

                // Add visual feedback
                this.style.background =
                    `linear-gradient(90deg, #ffc107 ${selectedValue * 20}%, #fff ${selectedValue * 20}%)`;
                this.style.backgroundSize = '100% 100%';
                this.style.backgroundRepeat = 'no-repeat';

                const stars = '⭐'.repeat(selectedValue);
                this.options[this.selectedIndex].text = `${stars} ${option.text.replace(/^⭐+ /, '')}`;
            });

            if (ratingSelect.value) {
                ratingSelect.dispatchEvent(new Event('change'));
            }
        }
    });
</script>
