@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Data Peserta Event</h3>
                <p class="text-muted mb-0">
                    Menampilkan seluruh peserta yang mendaftar seminar
                </p>
            </div>
        </div>

        {{-- FILTER EVENT --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <select name="event_id" class="form-select">
                            <option value="">-- Semua Event --</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->nama_event }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary">
                            Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLE PESERTA --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Peserta</th>
                                <th>Event</th>
                                <th>Status Kehadiran</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registrations as $r)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $r->user->name }}</td>
                                    <td>{{ $r->event->nama_event }}</td>

                                    {{-- STATUS --}}
                                    <td>
                                        @if($r->status === 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Terdaftar</span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            {{-- TOMBOL ABSEN --}}
                                            @if($r->status === 'terdaftar')
                                                <form action="/admin/peserta/{{ $r->id }}/absen" method="POST">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success">
                                                        Absen
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- CETAK SERTIFIKAT --}}
                                            @if($r->status === 'hadir')
                                                <a href="/admin/peserta/{{ $r->id }}/sertifikat" target="_blank"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Sertifikat
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Tidak ada data peserta
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- INFO KUOTA --}}
        <div class="card shadow-sm">
            <div class="card-header fw-bold">
                Info Kuota Event
            </div>
            <ul class="list-group list-group-flush">
                @foreach($events as $event)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $event->nama_event }}
                        <span class="badge bg-primary rounded-pill">
                            {{ $event->registrations->count() }} / {{ $event->kuota }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>
@endsection