<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplikasi Sosial</title>
    <link rel="shortcut icon"
        href="https://devjobsindo.org/wp-content/uploads/2023/06/indorelawan_logo-merah_png-1-1536x1442.png"
        type="image/x-icon">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <style>
        :root {
            --primary-red: #ff5757;
            --primary-red-dark: #e63946;
            --primary-red-light: #ff6b7a;
            --primary-white: #ffffff;
            --secondary-gray: #f8f9fa;
            --accent-red-light: #ffe5e9;
            --accent-pink: #ffd3d8;
            --text-dark: #2d3436;
            --text-light: #636e72;
            --gradient-primary: linear-gradient(135deg, #ff5757 0%, #ff6b7a 100%);
            --gradient-bg: linear-gradient(135deg, #ffffff 0%, #fff5f6 50%, #ffe5e9 100%);
            --shadow-sm: 0 2px 8px rgba(255, 87, 87, 0.1);
            --shadow-md: 0 4px 16px rgba(255, 87, 87, 0.15);
            --shadow-lg: 0 8px 32px rgba(255, 87, 87, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--gradient-bg);
            font-family: 'Roboto', sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ========== NAVBAR STYLING ========== */
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--accent-pink);
            box-shadow: var(--shadow-sm);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-md);
        }

        .navbar-brand {
            position: relative;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            padding-left: 20px;
            transition: all 0.3s ease;
        }

        .navbar-brand:before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 28px;
            background: var(--gradient-primary);
            border-radius: 3px;
            box-shadow: 0 2px 8px rgba(255, 87, 87, 0.3);
        }

        .navbar-brand:hover {
            transform: translateX(5px);
        }

        .navbar-toggler {
            border: none;
            color: var(--primary-red);
            font-size: 1.5rem;
            padding: 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .nav-link {
            position: relative;
            color: var(--text-dark) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.6rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-red) !important;
            background: var(--accent-red-light);
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: var(--primary-red) !important;
            background: var(--accent-red-light);
            font-weight: 600;
        }

        .nav-link i {
            font-size: 0.9rem;
            margin-right: 0.5rem;
        }

        /* ========== DROPDOWN STYLING ========== */
        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            border-top: 3px solid var(--primary-red);
            padding: 0.5rem;
            margin-top: 0.5rem;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            color: var(--text-dark);
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--accent-red-light);
            color: var(--primary-red);
            transform: translateX(5px);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
        }

        /* ========== BUTTON STYLING ========== */
        .btn-logout {
            background: var(--gradient-primary);
            border: none;
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            color: white !important;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, #ff6b7a 0%, #ff5757 100%);
        }

        .btn-auth {
            background: var(--gradient-primary);
            border: none;
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            color: white !important;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .btn-auth:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        /* ========== MAIN CONTAINER ========== */
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            padding: 2rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
            min-height: calc(100vh - 250px);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 87, 87, 0.1);
        }

        /* ========== FOOTER STYLING ========== */
        footer {
            background: var(--gradient-primary);
            color: white !important;
            margin-top: auto;
            box-shadow: 0 -4px 20px rgba(255, 87, 87, 0.2);
        }

        footer a {
            color: white !important;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        footer a:after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease;
        }

        footer a:hover:after {
            width: 100%;
        }

        footer a:hover {
            color: var(--accent-pink) !important;
        }

        /* ========== SCROLLBAR STYLING ========== */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--secondary-gray);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 10px;
            border: 2px solid var(--secondary-gray);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ff6b7a 0%, #ff5757 100%);
        }

        /* ========== UTILITY CLASSES ========== */
        .gradient-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .shadow-custom {
            box-shadow: var(--shadow-md);
        }

        .rounded-custom {
            border-radius: 12px;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 1rem;
            }

            .nav-link {
                margin: 0.25rem 0;
            }

            .btn-logout,
            .btn-auth {
                width: 100%;
                justify-content: center;
                margin-top: 0.5rem;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand"
               href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : url('/') }}">
                <i class="fas fa-hands-helping me-2"></i>SVP - Social Volunteer Platform
            </a>

            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                {{-- Cek role user --}}
                @if (Auth::check() && Auth::user()->role === 'admin')
                    {{-- Navbar khusus Admin --}}
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.activities.index') }}">
                                <i class="fas fa-calendar-alt"></i>Kegiatan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.registrations.index') }}">
                                <i class="fas fa-clipboard-list"></i>Pendaftaran
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init
                               class="nav-link dropdown-toggle"
                               href="#"
                               id="navbarDropdownMenuLink"
                               role="button"
                               aria-expanded="false">
                                <i class="fas fa-list"></i>View/List
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                        <i class="fas fa-users"></i>User
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.activities.overview') }}">
                                        <i class="fas fa-chart-bar"></i>Overview Kegiatan
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.certificates.index') }}">
                                        <i class="fas fa-certificate"></i>Sertifikat
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @else
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/">
                                <i class="fas fa-home"></i>Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home.activities.all') }}">
                                <i class="fas fa-calendar"></i>Kegiatan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('history.index') }}">
                                <i class="fas fa-history"></i>History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user"></i>Profil
                            </a>
                        </li>
                    </ul>
                @endif

                {{-- Auth section kanan --}}
                <ul class="navbar-nav ms-auto">
                    @if (Auth::check())
                        <li class="nav-item">
                            <a href="{{ route('logout') }}"
                               class="btn-logout"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="GET" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init
                               class="btn-auth dropdown-toggle"
                               href="#"
                               id="navbarDropdownMenuLink"
                               role="button"
                               aria-expanded="false">
                                <i class="fas fa-user me-2"></i>Masuk/Daftar
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('login') }}">
                                        <i class="fas fa-sign-in-alt"></i>Masuk
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('signup') }}">
                                        <i class="fas fa-user-plus"></i>Daftar
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                </ul>

            </div>
        </div>
    </nav>

    <main class="flex-fill">
        <div class="container py-4">
            @yield('content')
        </div>
    </main>

    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">
                © {{ date('Y') }} Mini SVP - Social Volunteer Platform | By
                <a href="https://github.com/SashenkAze">Sashenka Osaze</a>
            </p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- MDBootstrap JS --}}
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
    </script>
    {{-- CDN chartJS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Active nav link highlight
        const currentLocation = window.location.href;
        const menuItems = document.querySelectorAll('.nav-link');
        menuItems.forEach(item => {
            if(item.href === currentLocation) {
                item.classList.add('active');
            }
        });

        // Auto close mobile navbar when clicking a link
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const navbarCollapse = document.getElementById('navbarNavAltMarkup');
                if (navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                    bsCollapse.hide();
                }
            });
        });
    </script>

    @stack('script')

</body>

</html>
