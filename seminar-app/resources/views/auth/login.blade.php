<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Seminar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #1eadd1ff;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h4 class="text-center mb-1">Login Sistem Seminar</h4>
                        <p class="text-center text-muted mb-4">
                            Silakan login untuk melanjutkan
                        </p>

                        {{-- Alert sukses --}}
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- Alert error --}}
                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="/login">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button class="btn btn-primary w-100 mt-2">
                                Login
                            </button>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            Belum punya akun?
                            <a href="/register">Daftar di sini</a>
                        </p>

                    </div>
                </div>

                <p class="text-center text-muted mt-3">
                    © {{ date('Y') }} Sistem Seminar Kampus
                </p>

            </div>
        </div>
    </div>

</body>

</html>