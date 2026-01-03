<!DOCTYPE html>
<html>

<head>
    <title>Sertifikat</title>
    <style>
        body {
            font-family: Georgia, serif;
            text-align: center;
            padding: 80px;
        }

        .box {
            border: 5px solid #000;
            padding: 50px;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="box">
        <h1>SERTIFIKAT</h1>
        <p>Diberikan kepada</p>

        <h2>{{ $registration->user->name }}</h2>

        <p>Atas partisipasinya dalam seminar</p>

        <h3>"{{ $registration->event->nama_event }}"</h3>

        <p>{{ \Carbon\Carbon::parse($registration->event->tanggal_event)->translatedFormat('d F Y') }}</p>

        <br><br>
        <p>Panitia Seminar</p>
    </div>

</body>

</html>