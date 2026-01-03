<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'User Panel')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #084298);
        }

        .sidebar .brand {
            font-weight: 700;
            color: #fff;
            font-size: 1.1rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, .85);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, .15);
            color: #fff;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        /* MOBILE */
        @media (max-width: 991px) {
            .content {
                margin-left: 0;
                padding: 20px;
            }
        }

        footer {
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-dark bg-primary shadow-sm d-lg-none">
        <div class="container-fluid">
            <button class="btn btn-outline-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
                <i class="bi bi-list"></i>
            </button>

            <span class="navbar-brand fw-semibold">
                Sistem Seminar
            </span>
        </div>
    </nav>

    {{-- SIDEBAR DESKTOP --}}
    <aside class="sidebar position-fixed d-none d-lg-block p-3">
        @include('layouts.partials.sidebar')
    </aside>

    {{-- SIDEBAR MOBILE --}}
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarMobile">
        <div class="offcanvas-body p-3 bg-primary">
            @include('layouts.partials.sidebar')
        </div>
    </div>

    {{-- CONTENT --}}
    <main class="content">
        @yield('content')

        <footer class="text-center mt-5">
            © {{ date('Y') }} Sistem Pendaftaran Event • User Panel
        </footer>
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>