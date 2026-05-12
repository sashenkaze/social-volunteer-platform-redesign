{{-- activities.blade.php --}}
@extends('templates.app')

@section('content')
<style>
    /* ====== CARD STYLES ====== */
    .activity-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        transition: 0.3s ease;
        box-shadow: var(--shadow-md);
        cursor: pointer;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .activity-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-red-light);
    }

    .activity-img {
        height: 200px;
        width: 100%;
        object-fit: cover;
        transition: 0.3s ease;
        background: var(--accent-red-light);
    }

    .activity-img:hover {
        transform: scale(1.05);
    }

    .date-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--gradient-primary);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        box-shadow: var(--shadow-sm);
        z-index: 2;
    }

    /* Card content - ensures consistent height */
    .card-content {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .btn-detail {
        background: var(--gradient-primary);
        color: #fff;
        border-radius: 10px;
        padding: 0.75rem;
        border: none;
        transition: all 0.3s ease;
        font-weight: 600;
        margin-top: auto; /* Pushes button to bottom */
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-detail:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        color: #fff;
        background: linear-gradient(135deg, var(--primary-red-light), var(--primary-red));
    }

    /* Line clamp helpers */
    .clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 3em;
        line-height: 1.5em;
    }

    .clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 4.5em;
        line-height: 1.5em;
        margin-bottom: 1rem;
    }

    .clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 1.5em;
        line-height: 1.5em;
    }

    /* Card info section */
    .card-info {
        margin-bottom: 1.5rem;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        color: var(--text-light);
    }

    .info-item i {
        color: var(--primary-red);
        margin-top: 0.125rem;
        min-width: 16px;
        margin-right: 0.75rem;
    }

    .info-text {
        font-size: 0.875rem;
        line-height: 1.4;
    }

    /* Title styling */
    .card-title {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
        line-height: 1.4;
    }

    /* Image container with overlay */
    .img-container {
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid var(--accent-pink);
    }

    .img-container::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        opacity: 0.7;
    }
</style>

<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5 mb-3 gradient-text">
            Daftar Aktivitas Relawan
        </h2>
        <p class="text-muted fs-5" style="max-width: 700px; margin: 0 auto;">
            Temukan berbagai kegiatan relawan yang sesuai dengan minat dan waktu Anda
        </p>
    </div>

    {{-- Activity Loop --}}
    <div class="row g-4">
        @foreach ($activities as $activity)
            <div class="col-lg-3 col-md-4 col-sm-6 d-flex">
                <div class="activity-card w-100">

                    {{-- Image --}}
                    <div class="img-container">
                        <img src="{{ asset('storage/' . $activity->thumbnail) }}"
                             class="activity-img"
                             alt="{{ $activity->title }}"
                             onerror="this.src='https://via.placeholder.com/300x200/f8f9fa/6c757d?text=No+Image'">
                        <div class="date-badge">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ \Carbon\Carbon::parse($activity->date_start)->format('d M') }}
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="card-content">

                        {{-- Title --}}
                        <h5 class="card-title clamp-2">
                            {{ $activity->title }}
                        </h5>

                        {{-- Description --}}
                        <p class="clamp-3 text-muted mb-0">
                            {{ Str::limit(strip_tags($activity->description), 120, '...') }}
                        </p>

                        {{-- Info --}}
                        <div class="card-info mt-2">
                            {{-- Date --}}
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <div class="info-text clamp-1">
                                    {{ \Carbon\Carbon::parse($activity->date_start)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($activity->date_end)->format('d M Y') }}
                                </div>
                            </div>

                            {{-- Location --}}
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="info-text clamp-1">
                                    {{ $activity->location }}
                                </div>
                            </div>
                        </div>

                        {{-- Button --}}
                        <a href="{{ route('activities.detail', $activity->id) }}"
                           class="btn btn-detail fw-bold stretched-link">
                            <i class="fas fa-eye"></i>
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Empty state --}}
    @if ($activities->isEmpty())
        <div class="text-center py-5">
            <div class="modern-card border-0 d-inline-block text-center p-5"
                 style="max-width: 500px; background: var(--secondary-gray);">
                <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 80px; height: 80px; background: var(--accent-red-light);">
                    <i class="fas fa-calendar-times fa-2x gradient-text"></i>
                </div>
                <h4 class="text-muted mb-3">Belum ada kegiatan tersedia</h4>
                <p class="text-muted mb-4">Ayo jadi yang pertama membuat kegiatan relawan!</p>
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.activities.create') }}"
                       class="btn shadow-custom rounded-custom"
                       style="background: var(--gradient-primary); color: white; padding: 0.75rem 1.5rem;">
                        <i class="fas fa-plus me-2"></i>Buat Kegiatan Baru
                    </a>
                @endif
            </div>
        </div>
    @endif

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set equal heights for all cards
        function setEqualCardHeights() {
            const cards = document.querySelectorAll('.activity-card');
            if (cards.length === 0) return;

            // Reset heights first
            cards.forEach(card => {
                card.style.height = 'auto';
            });

            // Find the tallest card
            let maxHeight = 0;
            cards.forEach(card => {
                const height = card.offsetHeight;
                if (height > maxHeight) {
                    maxHeight = height;
                }
            });

            // Set all cards to the tallest height
            cards.forEach(card => {
                card.style.height = maxHeight + 'px';
            });
        }

        // Call on load and resize
        setEqualCardHeights();
        window.addEventListener('resize', setEqualCardHeights);

        // Add hover effects for cards
        const cards = document.querySelectorAll('.activity-card');
        cards.forEach(card => {
            const btn = card.querySelector('.btn-detail');

            card.addEventListener('mouseenter', function() {
                if (btn) {
                    btn.style.transform = 'translateY(-3px)';
                }
            });

            card.addEventListener('mouseleave', function() {
                if (btn) {
                    btn.style.transform = 'translateY(0)';
                }
            });
        });
    });
</script>

@endsection
