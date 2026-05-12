@extends('templates.app')

@section('content')
    <div class="container py-4">

        <a href="{{ route('admin.activities.overview') }}" class="btn btn-secondary mb-3">
            ← Kembali
        </a>

        <h3 class="fw-bold">{{ $activity->title }}</h3>
        <p class="text-muted">{{ $activity->location }} — {{ $activity->date }}</p>

        <hr>

        <h5 class="fw-bold mt-4 mb-3">Registrations</h5>

        @forelse ($activity->registrations as $reg)
            <div class="card shadow-sm mb-3">
                <div class="card-body d-flex justify-content-between">

                    <div>
                        <h6 class="fw-bold">{{ $reg->user->name }}</h6>
                        <p class="small mb-1">Status:
                            <span class="fw-bold text-primary">{{ $reg->status }}</span>
                        </p>
                    </div>

                    <div class="text-end small">
                        <p class="mb-1">
                            Attendance:
                            @if ($reg->attendance)
                                @php
                                    $status = $reg->attendance->status;
                                    $statusText = match ($status) {
                                        'hadir' => '✔ Hadir',
                                        'terlambat' => '⚠ Terlambat',
                                        'tidak_hadir' => '✖ Tidak Hadir',
                                        default => '-',
                                    };
                                    $statusClass = match ($status) {
                                        'hadir' => 'text-success fw-bold',
                                        'terlambat' => 'text-warning fw-bold',
                                        'tidak_hadir' => 'text-danger fw-bold',
                                        default => 'text-muted',
                                    };
                                @endphp
                                <span class="{{ $statusClass }}">{{ $statusText }}</span>
                            @else
                                <span class="text-danger">-</span>
                            @endif
                        </p>


                        <p class="mb-1">
                            Feedback:
                            @if ($reg->feedback)
                                <span class="text-success fw-bold">✔ Ada</span>
                            @else
                                <span class="text-danger">-</span>
                            @endif
                        </p>
                    </div>

                </div>

                @if ($reg->feedback)
                    <div class="card-footer small">
                        <strong>Rating:</strong> {{ $reg->feedback->rating }}<br>
                        <strong>Comment:</strong> {{ $reg->feedback->comment }}
                    </div>
                @endif

            </div>
        @empty
            <p class="text-muted fst-italic">Belum ada yang mendaftar...</p>
        @endforelse

    </div>
@endsection
