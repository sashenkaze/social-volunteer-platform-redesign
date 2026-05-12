@extends('templates.app')

@section('content')
    <div class="container py-4">

        <h3 class="fw-bold mb-4">Data Pendaftaran Relawan</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                        <th>Tanggal Isi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($attendance as $a)
                        <tr>
                            <td>{{ $a->registration->user->name }}</td>
                            <td>{{ $a->registration->activity->title }}</td>
                            <td>{{ $a->status }}</td>
                            <td>{{ $a->filled_at }}</td>
                            <td>{{ $a->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection
