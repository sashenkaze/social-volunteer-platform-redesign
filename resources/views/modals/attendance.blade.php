{{-- attendance.blade.php Modal --}}
@props(['registration'])

<div class="modal fade" id="attendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('attendance.store') }}" method="POST" class="modal-content rounded-custom shadow-lg border-0 overflow-hidden">
            @csrf
            <input type="hidden" name="registration_id" value="{{ $registration->id }}">

            {{-- Modal Header --}}
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #28a745, #20c997);">
                <div class="w-100">
                    <h5 class="modal-title fw-bold mb-1 text-white">
                        <i class="fas fa-clipboard-check me-2"></i>Isi Kehadiran
                    </h5>
                    <p class="mb-0 text-white opacity-90" style="font-size: 0.9rem;">
                        Konfirmasi kehadiran Anda dalam kegiatan
                    </p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body p-4">
                {{-- Activity Info --}}
                <div class="modern-card mb-4 p-3 border-0"
                    style="
                        background: #e8f5e9;
                        border: 1px solid #c3e6cb;
                     ">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-check text-success me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <small class="text-muted d-block mb-1">Kegiatan</small>
                            <strong class="text-dark">{{ $registration->activity->title }}</strong>
                        </div>
                    </div>
                </div>

                {{-- Attendance Status --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark mb-2">
                        <i class="fas fa-user-check me-2 text-success"></i>
                        Status Kehadiran
                    </label>
                    <div class="input-group">
                        <select name="status" class="form-select" required
                            style="
                                    border: 1px solid #c3e6cb;
                                    padding: 0.875rem;
                                    cursor: pointer;
                                ">
                            <option value="hadir" selected>✔ Hadir</option>
                            <option value="terlambat">⏰ Terlambat</option>
                            <option value="tidak_hadir">❌ Tidak Hadir</option>
                        </select>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark mb-2">
                        <i class="fas fa-sticky-note me-2 text-success"></i>
                        Catatan Tambahan (opsional)
                    </label>
                    <div class="input-group flex-nowrap">
                        <textarea name="notes" class="form-control" rows="3"
                            style="
                                    border: 1px solid #c3e6cb;
                                    padding: 1rem;
                                    min-height: 100px;
                                    resize: vertical;
                                  "
                            placeholder="Tambahkan catatan jika perlu..."></textarea>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer border-0 p-4"
                style="background: #f8f9fa; border-top: 1px solid #c3e6cb;">
                <button type="button" class="btn btn-outline-secondary px-4 fw-semibold rounded-custom" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="submit" class="btn px-4 fw-bold rounded-custom shadow-sm"
                    style="
                            background: linear-gradient(135deg, #28a745, #20c997);
                            color: white;
                            border: none;
                            min-width: 160px;
                        ">
                    <i class="fas fa-save me-2"></i>Simpan Kehadiran
                </button>
            </div>
        </form>
    </div>
</div>
