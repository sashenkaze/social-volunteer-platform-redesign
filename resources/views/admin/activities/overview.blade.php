@extends('templates.app')

@section('content')
    <div class="container py-5">

        <h2 class="fw-bold mb-4">Overview Aktivitas</h2>

        <div class="row g-4">
            @foreach ($activities as $activity)
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm position-relative">

                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $activity->thumbnail) }}" class="card-img-top"
                                style="height:180px; object-fit:cover;">
                        </div>

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title text-truncate"
                                style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow:hidden;">
                                {{ $activity->title }}
                            </h5>

                            <p class="card-text text-muted mb-1" style="font-size:0.9rem;">
                                <i class="fa fa-map-marker-alt me-1"></i>
                                {{ Str::limit($activity->location, 30) }}
                            </p>

                            <p class="card-text mb-1" style="font-size:0.85rem;">
                                <i class="fa fa-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($activity->date_start)->format('d M Y') }} -
                                {{ \Carbon\Carbon::parse($activity->date_end)->format('d M Y') }}
                            </p>

                            <p class="text-muted small mb-3">
                                <i class="fa fa-users me-1"></i>
                                {{ $activity->registrations_count }} pendaftar
                            </p>

                            <a href="{{ route('admin.activities.show', $activity->id) }}"
                                class="btn btn-primary mt-auto stretched-link">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
