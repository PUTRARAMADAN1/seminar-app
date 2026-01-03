@extends('layouts.user')

@section('title', 'Event Saya')

@section('content')
    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-calendar-event me-1"></i> Event yang Saya Ikuti
            </h4>

            {{-- TOMBOL KEMBALI --}}
            <a href="/user/dashboard" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm border-0">
            <div class="card-body table-responsive">

                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Event</th>
                            <th width="150">Tanggal</th>
                            <th width="170">Status Kehadiran</th>
                            <th width="220" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($registrations as $r)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">
                                    {{ $r->event->nama_event }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($r->event->tanggal_event)->format('d M Y') }}
                                </td>
                                <td>
                                    @if($r->status === 'hadir')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Hadir
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-clock"></i> Terdaftar
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($r->status === 'hadir')
                                        <a href="{{ route('user.sertifikat', $r->id) }}" class="btn btn-sm btn-warning text-white">
                                            <i class="bi bi-award"></i> Unduh Sertifikat
                                        </a>
                                    @else
                                        <span class="text-muted fst-italic">
                                            Sertifikat belum tersedia
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                    Belum ada event yang diikuti
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

    </div>
@endsection