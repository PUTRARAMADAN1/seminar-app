<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="d-flex">
        <!-- SIDEBAR -->
        <div class="bg-dark text-white p-3 vh-100" style="width:250px">
            <h4 class="mb-4">Admin Panel</h4>

            <ul class="nav nav-pills flex-column gap-2">
                <li class="nav-item">
                    <a href="/admin/dashboard" class="nav-link text-white">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="/admin/events" class="nav-link text-white">Kelola Event</a>
                </li>
                <li class="nav-item">
                    <a href="/admin/peserta" class="nav-link text-white">Peserta Event</a>
                </li>
            </ul>

            <form action="/logout" method="POST" class="mt-4">
                @csrf
                <button class="btn btn-outline-light w-100">Logout</button>
            </form>
        </div>

        <!-- CONTENT -->
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>

</body>

</html>