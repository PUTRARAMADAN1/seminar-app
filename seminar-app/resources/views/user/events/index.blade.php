@extends('layouts.user')

@section('title', 'Daftar Event')

@section('content')
    <div class="container mt-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">Daftar Event Tersedia</h4>
                <small class="text-muted">Pilih event yang ingin Anda ikuti</small>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ url('/user/dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- CARD TABLE --}}
        <div class="card shadow-sm border-0">
            <div class="card-body table-responsive">

                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Kuota</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($events as $event)

                            @php
                                $sudahDaftar = $event->registrations
                                    ->where('user_id', auth()->id())
                                    ->count() > 0;

                                $jumlahPeserta = $event->registrations->count();
                                $kuotaPenuh = $jumlahPeserta >= $event->kuota;
                            @endphp

                            <tr>
                                <td class="fw-semibold">
                                    {{ $event->nama_event }}
                                </td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d-m-Y') }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info">
                                        {{ $jumlahPeserta }} / {{ $event->kuota }}
                                    </span>
                                </td>

                                <td class="text-center">

                                    @if ($sudahDaftar)
                                        <span class="badge bg-success px-3">
                                            Terdaftar
                                        </span>

                                    @elseif ($kuotaPenuh)
                                        <span class="badge bg-secondary px-3">
                                            Kuota Penuh
                                        </span>

                                    @else
                                        <form action="/events/{{ $event->id }}/daftar" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-primary btn-sm">
                                                <i class="bi bi-check-circle"></i> Daftar
                                            </button>
                                        </form>
                                    @endif

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada event tersedia
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

    </div>
@endsection