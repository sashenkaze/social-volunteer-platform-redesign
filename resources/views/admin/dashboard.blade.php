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
                    <i class="fas fa-tachometer-alt fa-2x gradient-text"></i>
                </div>
            </div>
            <h2 class="fw-bold gradient-text mb-3">Admin Dashboard</h2>
            <p class="text-muted">Analisis data dan statistik platform relawan</p>
        </div>

        {{-- Charts Section --}}
        <div class="row mb-4">
            <div class="col-lg-6 mb-4">
                <div class="modern-card border-0 rounded-custom shadow-lg h-100">
                    <div class="card-header border-0 bg-white py-4"
                         style="border-bottom: 1px solid var(--accent-pink);">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-chart-bar ms-4 me-2 gradient-text"></i>
                            Data Kegiatan Selesai
                        </h5>
                        <p class="text-muted mb-0 small ms-4">Statistik kegiatan berdasarkan bulan</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="chartBar"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="modern-card border-0 rounded-custom shadow-lg h-100">
                    <div class="card-header border-0 bg-white py-4"
                         style="border-bottom: 1px solid var(--accent-pink);">
                        <h5 class="fw-bold mb-0">
                            <i class="ms-4 fas fa-chart-pie me-2 gradient-text"></i>
                            Kegiatan Aktif / Nonaktif
                        </h5>
                        <p class="ms-4 text-muted mb-0 small">Distribusi status kegiatan</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="chart-container" style="position: relative; height: 300px;">
                            <canvas id="chartPie"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="row">
            <div class="col-12">
                <div class="modern-card border-0 rounded-custom shadow-lg">
                    <div class="card-header border-0 bg-white py-4"
                         style="border-bottom: 1px solid var(--accent-pink);">
                        <h5 class="fw-bold mb-0">
                            <i class="ms-4 fas fa-bolt me-2 gradient-text"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <a href="{{ route('admin.activities.create') }}"
                                   class="btn btn-outline-danger w-100 py-3 fw-semibold rounded-custom d-flex flex-column align-items-center justify-content-center"
                                   style="height: 120px; border: 2px solid var(--primary-red); transition: all 0.3s ease;">
                                    <i class="fas fa-plus fa-2x mb-2" style="color: var(--primary-red);"></i>
                                    <span>Buat Kegiatan</span>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="{{ route('admin.registrations.index') }}"
                                   class="btn btn-outline-danger w-100 py-3 fw-semibold rounded-custom d-flex flex-column align-items-center justify-content-center"
                                   style="height: 120px; border: 2px solid var(--primary-red); transition: all 0.3s ease;">
                                    <i class="fas fa-clipboard-list fa-2x mb-2" style="color: var(--primary-red);"></i>
                                    <span>Kelola Pendaftaran</span>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="{{ route('admin.certificates.index') }}"
                                   class="btn btn-outline-danger w-100 py-3 fw-semibold rounded-custom d-flex flex-column align-items-center justify-content-center"
                                   style="height: 120px; border: 2px solid var(--primary-red); transition: all 0.3s ease;">
                                    <i class="fas fa-certificate fa-2x mb-2" style="color: var(--primary-red);"></i>
                                    <span>Kelola Sertifikat</span>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="{{ route('admin.users.index') }}"
                                   class="btn btn-outline-danger w-100 py-3 fw-semibold rounded-custom d-flex flex-column align-items-center justify-content-center"
                                   style="height: 120px; border: 2px solid var(--primary-red); transition: all 0.3s ease;">
                                    <i class="fas fa-users fa-2x mb-2" style="color: var(--primary-red);"></i>
                                    <span>Kelola Pengguna</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('style')
<style>
    /* Dashboard specific styling */
    .modern-card {
        transition: transform 0.3s ease;
    }

    .modern-card:hover {
        transform: translateY(-5px);
    }

    .icon-wrapper {
        transition: all 0.3s ease;
    }

    .icon-wrapper:hover {
        transform: scale(1.1);
        box-shadow: var(--shadow-md);
    }

    /* Quick action buttons hover effect */
    .btn-outline-danger:hover {
        background: var(--gradient-primary) !important;
        color: white !important;
        border-color: transparent !important;
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .btn-outline-danger:hover i {
        color: white !important;
    }

    /* Chart styling */
    .chart-container {
        position: relative;
    }

    /* Stats card numbers */
    .fw-bold.mb-0 {
        font-size: 2rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Loading animation */
    .loading-skeleton {
        background: linear-gradient(90deg, var(--accent-red-light) 25%, var(--secondary-gray) 50%, var(--accent-red-light) 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .fw-bold.mb-0 {
            font-size: 1.5rem;
        }

        .btn-outline-danger span {
            font-size: 0.875rem;
        }

        .chart-container {
            height: 250px !important;
        }
    }
</style>
@endpush

@push('script')
<script>
    let labelBar = [];
    let dataBar = [];
    let labelPie = [];
    let dataPie = [];

    $(function() {
        // Show loading skeletons
        showLoadingSkeletons();

        // Fetch chart data
        $.ajax({
            url: "{{ route('admin.attendance.chart') }}",
            method: "GET",
            success: function(res) {
                labelBar = res.labels;
                dataBar = res.data;
                chartBar();
            },
            error: function() {
                showChartError('chartBar', 'Gagal memuat data kegiatan selesai');
            }
        });

        $.ajax({
            url: "{{ route('admin.activity.chart') }}",
            method: "GET",
            success: function(res) {
                labelPie = res.labels;
                dataPie = res.data;
                chartPie();
            },
            error: function() {
                showChartError('chartPie', 'Gagal memuat data status kegiatan');
            }
        });

        // Fetch stats data (you'll need to create these endpoints)
        fetchDashboardStats();
    });

    function chartBar() {
        const ctx = document.getElementById('chartBar').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelBar,
                datasets: [{
                    label: 'Kegiatan Selesai',
                    data: dataBar,
                    backgroundColor: [
                        'rgba(255, 87, 87, 0.7)',
                        'rgba(255, 107, 122, 0.7)',
                        'rgba(255, 149, 120, 0.7)',
                        'rgba(255, 179, 122, 0.7)',
                        'rgba(255, 209, 122, 0.7)',
                        'rgba(255, 229, 122, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 87, 87, 1)',
                        'rgba(255, 107, 122, 1)',
                        'rgba(255, 149, 120, 1)',
                        'rgba(255, 179, 122, 1)',
                        'rgba(255, 209, 122, 1)',
                        'rgba(255, 229, 122, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                family: "'Roboto', sans-serif",
                                size: 12
                            },
                            color: 'var(--text-dark)',
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: 'var(--text-dark)',
                        bodyColor: 'var(--primary-red)',
                        borderColor: 'var(--accent-pink)',
                        borderWidth: 1,
                        cornerRadius: 6,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y} kegiatan`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: 'var(--text-light)',
                            font: {
                                family: "'Roboto', sans-serif",
                                size: 11
                            },
                            padding: 10
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: 'var(--text-dark)',
                            font: {
                                family: "'Roboto', sans-serif",
                                size: 11
                            },
                            maxRotation: 45
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    function chartPie() {
        const ctx = document.getElementById('chartPie').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labelPie,
                datasets: [{
                    data: dataPie,
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',    // Green for Active
                        'rgba(255, 87, 87, 0.8)',    // Red for Inactive
                        'rgba(108, 117, 125, 0.8)'   // Gray for Other
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 87, 87, 1)',
                        'rgba(108, 117, 125, 1)'
                    ],
                    borderWidth: 2,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'right',
                        labels: {
                            font: {
                                family: "'Roboto', sans-serif",
                                size: 12
                            },
                            color: 'var(--text-dark)',
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: 'var(--text-dark)',
                        bodyColor: 'var(--text-dark)',
                        borderColor: 'var(--accent-pink)',
                        borderWidth: 1,
                        cornerRadius: 6,
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateScale: true,
                    animateRotate: true,
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                cutout: '60%'
            }
        });
    }

    function showLoadingSkeletons() {
        // Add skeleton loading to stats cards
        for (let i = 1; i <= 4; i++) {
            $(`#totalActivities, #activeActivities, #totalVolunteers, #avgRating`).addClass('loading-skeleton');
            $(`#totalActivities, #activeActivities, #totalVolunteers, #avgRating`).css({
                'width': '60px',
                'height': '2rem',
                'border-radius': '4px'
            });
        }
    }

    function showChartError(chartId, message) {
        const canvas = document.getElementById(chartId);
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = 'var(--text-light)';
        ctx.font = '16px Roboto';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(message, canvas.width / 2, canvas.height / 2);
    }

    function fetchDashboardStats() {
        // You'll need to create these endpoints in your controller
        // For now, we'll simulate with dummy data
        setTimeout(() => {
            $('#totalActivities').removeClass('loading-skeleton').text('24');
            $('#activityGrowth').text('+12%');
            $('#activeActivities').removeClass('loading-skeleton').text('8');
            $('#activeParticipants').text('156');
            $('#totalVolunteers').removeClass('loading-skeleton').text('342');
            $('#newVolunteers').text('28');
            $('#avgRating').removeClass('loading-skeleton').text('4.7');
            $('#totalFeedback').text('89');
        }, 1500);
    }
</script>
@endpush
