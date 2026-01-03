<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sertifikat Seminar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .certificate {
            border: 8px solid #0d6efd;
            padding: 50px;
            background: white;
        }

        .certificate h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .certificate h3 {
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="certificate text-center shadow">

            <h1>SERTIFIKAT</h1>
            <p class="mt-3">Diberikan kepada</p>

            <h3 class="fw-bold">{{ $registration->user->name }}</h3>

            <p class="mt-3">
                Atas partisipasinya sebagai peserta dalam seminar:
            </p>

            <h4 class="fw-bold text-primary">
                "{{ $registration->event->nama_event }}"
            </h4>

            <p class="mt-3">
                Yang diselenggarakan pada tanggal
                <strong>{{ \Carbon\Carbon::parse($registration->event->tanggal_event)->translatedFormat('d F Y') }}</strong>
            </p>

            <div class="row mt-5">
                <div class="col text-start">
                    <p>Panitia</p>
                    <br><br>
                    <strong>Sistem Seminar</strong>
                </div>
                <div class="col text-end">
                    <p>{{ now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <button onclick="window.print()" class="btn btn-primary mt-4">
                Cetak Sertifikat
            </button>

        </div>
    </div>

</body>

</html>