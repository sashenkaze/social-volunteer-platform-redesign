@extends('templates.app')

@section('content')
    {{-- Alert Success Login --}}
    @if (Session::get('success'))
        <div class="alert alert-dismissible fade show rounded-3 mb-4"
             style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                    border-left: 4px solid #28a745;
                    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);">
                            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
                <div class="grow">
                    <strong class="text-success">{{ Session::get('success') }}</strong>
                    <span class="text-dark">Selamat Datang, {{ Auth::user()->name }}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    {{-- Alert Logout --}}
    @if (session('logout'))
        <div class="alert alert-dismissible fade show rounded-3 mb-4"
             style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
                    border-left: 4px solid #ffc107;
                    box-shadow: 0 4px 12px rgba(255, 193, 7, 0.15);">
                            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle text-warning me-3" style="font-size: 1.5rem;"></i>
                <div class="grow">
                    <strong class="text-warning">{{ session('logout') }}</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    {{-- Alert Update Profile --}}
    @if (Session::get('succes'))
        <div class="alert alert-dismissible fade show rounded-3 mb-4"
             style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                    border-left: 4px solid #28a745;
                    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);">
                            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
                <div class="grow">
                    <strong class="text-success">{{ Session::get('succes') }}</strong>
                    <span class="text-dark">Profil berhasil diperbarui {{ Auth::user()->name }}!</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    {{-- Hero Section --}}
    <section class="position-relative rounded-3 overflow-hidden shadow-3" style="height: 70vh; margin-bottom: -80px;">
        <img src="https://img.freepik.com/free-photo/sunny-day-trees-sky-hands-heart-selective-focus_73944-25862.jpg"
            alt="Hero background" class="w-100 h-100 position-absolute top-0 start-0"
            style="object-fit: cover; filter: brightness(0.7);">

        {{-- Gradient Overlay --}}
        <div class="position-absolute top-0 start-0 w-100 h-100"
             style="background: linear-gradient(135deg, rgba(255, 87, 87, 0.7) 0%, rgba(230, 57, 70, 0.8) 100%);">
        </div>

        {{-- Content --}}
        <div class="d-flex align-items-center justify-content-center h-100 position-relative text-center text-white px-3">
            <div style="animation: fadeInUp 1s ease;">
                <h1 class="fw-bold mb-3" style="font-size: 3.5rem; text-shadow: 2px 4px 8px rgba(0,0,0,0.3);">
                    Ambil peran jadi relawan
                </h1>
                <p class="lead mb-4" style="font-size: 1.4rem; text-shadow: 1px 2px 4px rgba(0,0,0,0.3);">
                    Ubah niat baik jadi aksi baik hari ini
                </p>
                <a href="{{ route('home.activities.all') }}"
                   class="btn btn-lg rounded-3 px-5 py-3 shadow-4"
                   style="background: white;
                          color: #ff5757;
                          font-weight: 600;
                          transition: all 0.3s ease;
                          border: 3px solid white;"
                   onmouseover="this.style.background='#ff5757'; this.style.color='white';"
                   onmouseout="this.style.background='white'; this.style.color='#ff5757';">
                    <i class="fas fa-search me-2"></i>Cari Aktivitas
                </a>
            </div>
        </div>
    </section>

    {{-- Statistik Section --}}
    <section class="container text-center py-5" style="position: relative; z-index: 3;">
        <div class="card shadow-4 rounded-3 border-0"
             style="background: linear-gradient(135deg, #ffffff 0%, #fff5f6 100%);">
            <div class="card-body py-5 px-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="stat-item">
                            <i class="fas fa-users mb-3"
                               style="font-size: 3rem;
                                      background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                      -webkit-background-clip: text;
                                      background-clip: text;
                                      -webkit-text-fill-color: transparent;"></i>
                            <h3 class="fw-bold mb-2"
                                style="font-size: 2.5rem;
                                       background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                       -webkit-background-clip: text;
                                       background-clip: text;
                                       -webkit-text-fill-color: transparent;">
                                295.508
                            </h3>
                            <p class="mb-0 text-muted fw-semibold">Relawan</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-item">
                            <i class="fas fa-building mb-3"
                               style="font-size: 3rem;
                                      background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                      -webkit-background-clip: text;
                                      background-clip: text;
                                      -webkit-text-fill-color: transparent;"></i>
                            <h3 class="fw-bold mb-2"
                                style="font-size: 2.5rem;
                                       background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                       -webkit-background-clip: text;
                                       background-clip: text;
                                       -webkit-text-fill-color: transparent;">
                                6.381
                            </h3>
                            <p class="mb-0 text-muted fw-semibold">Organisasi</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-item">
                            <i class="fas fa-calendar-check mb-3"
                               style="font-size: 3rem;
                                      background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                      -webkit-background-clip: text;
                                      background-clip: text;
                                      -webkit-text-fill-color: transparent;"></i>
                            <h3 class="fw-bold mb-2"
                                style="font-size: 2.5rem;
                                       background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                       -webkit-background-clip: text;
                                       background-clip: text;
                                       -webkit-text-fill-color: transparent;">
                                12.434
                            </h3>
                            <p class="mb-0 text-muted fw-semibold">Aktivitas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Layanan Section --}}
    <section class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-3 rounded-3 border-0 overflow-hidden"
                     style="background: linear-gradient(135deg, #ff5757 0%, #ff6b7a 100%);">
                    <div class="card-body text-white p-4">
                        <i class="fas fa-trophy mb-3" style="font-size: 2.5rem;"></i>
                        <h5 class="fw-bold mb-3">Website #1 untuk mencari relawan</h5>
                        <p class="mb-4" style="line-height: 1.7;">
                            Lebih banyak relawan, lebih besar dampaknya. Ada beragam pilihan aktivitas yang dapat diikuti
                            untuk membuat perubahan besar.
                        </p>
                        <a href="{{ route('home.activities.all') }}"
                           class="btn btn-light rounded-3 fw-semibold px-4 shadow-2"
                           style="transition: all 0.3s ease;"
                           onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.2)';"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.1)';">
                            <i class="fas fa-search me-2"></i>Cari Aktivitas
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-3 h-100 rounded-3 border-0"
                     style="background: linear-gradient(135deg, #ffffff 0%, #fff5f6 100%);
                            border: 2px solid #ffe5e9;">
                    <div class="card-body p-4">
                        <i class="fas fa-hands-helping mb-3"
                           style="font-size: 2.5rem;
                                  background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                  -webkit-background-clip: text;
                                  background-clip: text;
                                  -webkit-text-fill-color: transparent;"></i>
                        <h5 class="fw-bold mb-3" style="color: #ff5757;">Jadi Relawan</h5>
                        <p class="mb-4 text-muted" style="line-height: 1.7;">
                            Baru memulai untuk jadi relawan? Pelajari selengkapnya dan mulai cari aktivitas kerelawanan
                            pertama kamu!
                        </p>
                        <a href="{{ route('home.activities.all') }}"
                           class="btn rounded-3 fw-semibold px-4 shadow-2"
                           style="background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                  color: white;
                                  border: none;
                                  transition: all 0.3s ease;"
                           onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 16px rgba(255,87,87,0.3)';"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 8px rgba(255,87,87,0.15)';">
                            <i class="fas fa-arrow-right me-2"></i>Cari Aktivitas
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-3 h-100 rounded-3 border-0"
                     style="background: linear-gradient(135deg, #ffffff 0%, #fff5f6 100%);
                            border: 2px solid #ffe5e9;">
                    <div class="card-body p-4">
                        <i class="fas fa-handshake mb-3"
                           style="font-size: 2.5rem;
                                  background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                  -webkit-background-clip: text;
                                  background-clip: text;
                                  -webkit-text-fill-color: transparent;"></i>
                        <h5 class="fw-bold mb-3" style="color: #ff5757;">Kerjasama CSR</h5>
                        <p class="mb-4 text-muted" style="line-height: 1.7;">
                            Tingkatkan dampak program CSR perusahaan bersama kami dengan melibatkan komunitas lokal dan
                            relawan!
                        </p>
                        <a href=""
                           class="btn rounded-3 fw-semibold px-4 shadow-2"
                           style="background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                  color: white;
                                  border: none;
                                  transition: all 0.3s ease;"
                           onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 16px rgba(255,87,87,0.3)';"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 8px rgba(255,87,87,0.15)';">
                            <i class="fas fa-info-circle me-2"></i>Pelajari Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kegiatan Terbaru --}}
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold"
                style="font-size: 2.5rem;
                       background: linear-gradient(135deg, #ff5757, #ff6b7a);
                       -webkit-background-clip: text;
                       background-clip: text;
                       -webkit-text-fill-color: transparent;">
                Kegiatan Terbaru
            </h2>
            <p class="text-muted">Temukan berbagai kegiatan sosial yang bisa kamu ikuti</p>
        </div>

        <div class="row g-4">
            @forelse($activities as $activity)
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-3 rounded-3 border-0 overflow-hidden d-flex flex-column"
                         style="transition: all 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 12px 24px rgba(255,87,87,0.2)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(255,87,87,0.15)';">

                        <div class="position-relative overflow-hidden" style="flex-shrink: 0;">
                            <img src="{{ asset('storage/' . $activity->thumbnail) }}"
                                 class="card-img-top"
                                 style="height: 200px;
                                        width: 100%;
                                        object-fit: cover;
                                        transition: transform 0.3s ease;"
                                 alt="{{ $activity->title }}"
                                 onmouseover="this.style.transform='scale(1.1)';"
                                 onmouseout="this.style.transform='scale(1)';">

                            <div class="position-absolute m-2" style="top: 0; right: 0;">
                                <span class="badge rounded-3 px-3 py-2"
                                      style="background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                             font-size: 0.85rem;
                                             box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                    <i class="fas fa-calendar-alt me-1"></i>Terbaru
                                </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column p-4" style="flex-grow: 1;">
                            <h5 class="card-title fw-bold mb-3" style="color: #2d3436; line-height: 1.4;">
                                {{ $activity->title }}
                            </h5>
                            <p class="card-text text-muted mb-3" style="line-height: 1.6; flex-grow: 1;">
                                {{ Str::limit($activity->description, 80) }}
                            </p>
                            <div class="mb-3">
                                <small class="text-muted d-flex align-items-start">
                                    <i class="far fa-clock me-2 mt-1" style="color: #ff5757; flex-shrink: 0;"></i>
                                    <span>
                                        {{ \Carbon\Carbon::parse($activity->date_start)->format('d M Y H:i') }} -
                                        {{ \Carbon\Carbon::parse($activity->date_end)->format('d M Y H:i') }}
                                    </span>
                                </small>
                            </div>
                            <a href="{{ route('home.activities.all') }}"
                               class="btn rounded-3 fw-semibold shadow-2 mt-auto"
                               style="background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                      color: white;
                                      border: none;
                                      transition: all 0.3s ease;">
                                <i class="fas fa-eye me-2"></i>Lihat Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card shadow-2 rounded-3 border-0"
                         style="background: linear-gradient(135deg, #fff5f6 0%, #ffe5e9 100%);">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-calendar-times mb-3"
                               style="font-size: 4rem;
                                      background: linear-gradient(135deg, #ff5757, #ff6b7a);
                                      -webkit-background-clip: text;
                                      background-clip: text;
                                      -webkit-text-fill-color: transparent;"></i>
                            <p class="text-muted fs-5 mb-0">Belum ada kegiatan tersedia.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('home.activities.all') }}"
               class="btn btn-lg rounded-3 px-5 py-3 shadow-3"
               style="border: 2px solid #ff5757;
                      color: #ff5757;
                      background: white;
                      font-weight: 600;
                      transition: all 0.3s ease;"
               onmouseover="this.style.background='#ff5757'; this.style.color='white';"
               onmouseout="this.style.background='white'; this.style.color='#ff5757';">
                <i class="fas fa-th me-2"></i>Lihat Semua Kegiatan
            </a>
        </div>
    </section>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-item {
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection
