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
                <i class="fas fa-history fa-2x gradient-text"></i>
            </div>
        </div>
        <h2 class="fw-bold gradient-text mb-3">Riwayat Kegiatan Saya</h2>
        <p class="text-muted">Lihat semua kegiatan yang pernah Anda ikuti</p>
    </div>

    {{-- Table Container --}}
    <div class="modern-card border-0 rounded-custom shadow-lg">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="historyTable" style="width:100%">
                    <thead>
                        <tr style="background: var(--gradient-primary); color: white;">
                            <th class="text-white fw-semibold py-3" style="border-top-left-radius: 10px; border-bottom: none;">
                                #
                            </th>
                            <th class="fw-semibold py-3" style="border-bottom: none;">
                                Kegiatan
                            </th>
                            <th class="fw-semibold py-3" style="border-bottom: none;">
                                Lokasi
                            </th>
                            <th class="fw-semibold py-3" style="border-bottom: none;">
                                Tanggal
                            </th>
                            <th class="fw-semibold py-3" style="border-bottom: none;">
                                Status Kehadiran
                            </th>
                            <th class="fw-semibold py-3" style="border-bottom: none;">
                                Feedback
                            </th>
                            <th class="fw-semibold py-3" style="border-top-right-radius: 10px; border-bottom: none;">
                                Sertifikat
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    {{-- Empty State (optional) --}}
    <div id="emptyState" class="text-center py-5" style="display: none;">
        <div class="modern-card border-0 d-inline-block text-center p-5"
             style="max-width: 500px; background: var(--secondary-gray);">
            <div class="icon-wrapper rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                 style="width: 80px; height: 80px; background: var(--accent-red-light);">
                <i class="fas fa-calendar-times fa-2x gradient-text"></i>
            </div>
            <h4 class="text-muted mb-3">Belum ada riwayat kegiatan</h4>
            <p class="text-muted mb-4">Mulai bergabung dengan kegiatan relawan untuk melihat riwayat di sini!</p>
            <a href="{{ route('home.activities.all') }}"
               class="btn shadow-custom rounded-custom"
               style="background: var(--gradient-primary); color: white; padding: 0.75rem 1.5rem;">
                <i class="fas fa-search me-2"></i>Cari Kegiatan
            </a>
        </div>
    </div>

</div>
@endsection

@push('style')
<style>
    /* DataTables Custom Styling - Keep default functionality */
    #historyTable_wrapper {
        padding: 0;
    }

    /* Keep default search box styling but add theme colors */
    #historyTable_wrapper .dataTables_filter input {
        border: 1px solid var(--accent-pink) !important;
        border-radius: 8px !important;
        padding: 0.5rem 1rem !important;
        color: var(--text-dark) !important;
        background: white !important;
        transition: all 0.3s ease;
    }

    #historyTable_wrapper .dataTables_filter input:focus {
        border-color: var(--primary-red-light) !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 87, 87, 0.25) !important;
        outline: none !important;
    }

    #historyTable_wrapper .dataTables_length select {
        border: 1px solid var(--accent-pink) !important;
        border-radius: 8px !important;
        padding: 0.375rem 2.25rem 0.375rem 0.75rem !important;
        background: white !important;
        color: var(--text-dark) !important;
    }

    /* Pagination styling */
    #historyTable_wrapper .paginate_button {
        border: 1px solid var(--accent-pink) !important;
        border-radius: 6px !important;
        padding: 0.375rem 0.75rem !important;
        margin: 0 0.25rem !important;
        color: var(--text-dark) !important;
        background: white !important;
        transition: all 0.3s ease !important;
    }

    #historyTable_wrapper .paginate_button:hover {
        background: var(--accent-red-light) !important;
        color: var(--primary-red) !important;
        border-color: var(--primary-red-light) !important;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm) !important;
    }

    #historyTable_wrapper .paginate_button.current {
        background: var(--gradient-primary) !important;
        color: white !important;
        border-color: var(--primary-red) !important;
        font-weight: 600;
    }

    /* Table Body Styling */
    #historyTable tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid var(--accent-pink);
    }

    #historyTable tbody tr:hover {
        background: var(--accent-red-light) !important;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    #historyTable tbody td {
        padding: 1rem !important;
        vertical-align: middle;
        color: var(--text-dark);
        font-weight: 500;
        border: none;
    }

    /* Sort arrows styling */
    #historyTable thead th.sorting,
    #historyTable thead th.sorting_asc,
    #historyTable thead th.sorting_desc {
        position: relative;
        cursor: pointer;
    }

    #historyTable thead th.sorting:after,
    #historyTable thead th.sorting_asc:after,
    #historyTable thead th.sorting_desc:after {
        content: "";
        position: absolute;
        right: 1em;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
    }

    #historyTable thead th.sorting:after {
        border-top: 5px solid rgba(255, 255, 255, 0.7);
        border-bottom: 5px solid transparent;
    }

    #historyTable thead th.sorting_asc:after {
        border-bottom: 5px solid white;
        border-top: none;
    }

    #historyTable thead th.sorting_desc:after {
        border-top: 5px solid white;
        border-bottom: none;
    }

    /* Badge Styling */
    .badge {
        padding: 0.5rem 1rem !important;
        border-radius: 20px !important;
        font-weight: 600 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 2px solid transparent;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
        border-color: rgba(40, 167, 69, 0.2) !important;
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
        color: #212529 !important;
        border-color: rgba(255, 193, 7, 0.2) !important;
    }

    .badge.bg-danger {
        background: linear-gradient(135deg, #dc3545, #e83e8c) !important;
        border-color: rgba(220, 53, 69, 0.2) !important;
    }

    .badge.bg-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268) !important;
        border-color: rgba(108, 117, 125, 0.2) !important;
    }

    .badge.bg-light {
        background: white !important;
        color: var(--text-light) !important;
        border: 1px solid var(--accent-pink) !important;
    }

    .badge.bg-info {
        background: linear-gradient(135deg, #17a2b8, #20c997) !important;
        border-color: rgba(23, 162, 184, 0.2) !important;
    }

    /* Button Styling */
    .btn-outline-primary {
        border: 2px solid var(--primary-red) !important;
        color: var(--primary-red) !important;
        border-radius: 8px !important;
        padding: 0.375rem 1rem !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }

    .btn-outline-primary:hover {
        background: var(--gradient-primary) !important;
        color: white !important;
        border-color: transparent !important;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm) !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        #historyTable_wrapper .dataTables_length,
        #historyTable_wrapper .dataTables_filter {
            margin-bottom: 1rem !important;
        }
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        const table = $('#historyTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('history.datatables') }}",
                dataSrc: function(json) {
                    // Show empty state if no data
                    if (json.data.length === 0) {
                        $('#emptyState').show();
                    } else {
                        $('#emptyState').hide();
                    }
                    return json.data;
                },
                error: function(xhr, error, thrown) {
                    console.error('DataTables error:', error);
                    $('#emptyState').show();
                }
            },
            language: {
                processing: '<div class="spinner-border text-danger" role="status"><span class="visually-hidden">Loading...</span></div>',
                lengthMenu: "Tampilkan _MENU_ entri",
                zeroRecords: "Tidak ada data yang ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                infoFiltered: "(disaring dari _MAX_ total entri)",
                search: "Cari:",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
            order: [[0, 'asc']],
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    className: 'text-center',
                    width: '5%',
                    orderable: true,
                    searchable: false
                },
                {
                    data: 'title',
                    name: 'title',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'location',
                    name: 'location',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'date',
                    name: 'date',
                    className: 'text-center',
                    width: '10%',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'status_badge',
                    name: 'status_badge',
                    className: 'text-center',
                    width: '15%',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'feedback',
                    name: 'feedback',
                    className: 'text-center',
                    width: '15%',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'certificate',
                    name: 'certificate',
                    className: 'text-center',
                    width: '10%',
                    orderable: false,
                    searchable: false
                }
            ],
            initComplete: function(settings, json) {
                // Check if empty on init
                if (json.data.length === 0) {
                    $('#emptyState').show();
                }
            },
            drawCallback: function(settings) {
                // Add hover effects to table rows
                $('#historyTable tbody tr').hover(
                    function() {
                        $(this).css({
                            'transform': 'translateY(-2px)',
                            'box-shadow': 'var(--shadow-sm)',
                            'background': 'var(--accent-red-light)',
                            'cursor': 'pointer'
                        });
                    },
                    function() {
                        $(this).css({
                            'transform': 'translateY(0)',
                            'box-shadow': 'none',
                            'background': '',
                            'cursor': 'default'
                        });
                    }
                );

                // Add click handler for rows (if you want clickable rows)
                $('#historyTable tbody').on('click', 'tr', function() {
                    const data = table.row(this).data();
                    if (data && data.activity_id) {
                        window.location.href = "{{ url('/activities') }}/" + data.activity_id;
                    }
                });
            }
        });
    });
</script>
@endpush
