@extends('layouts.user')

@section('title', 'Dashboard Peserta')

@section('content')

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Peserta</h4>
        <p class="text-muted">
            Selamat datang, {{ auth()->user()->name }}
        </p>
    </div>

    {{-- MENU --}}
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body py-4">
                    <i class="bi bi-calendar-plus fs-1 text-primary"></i>
                    <h5 class="fw-bold mt-3">Daftar Seminar</h5>
                    <p class="text-muted">
                        Lihat dan daftar event seminar
                    </p>
                    <a href="/events" class="btn btn-primary btn-sm">
                        Lihat Event
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body py-4">
                    <i class="bi bi-journal-check fs-1 text-success"></i>
                    <h5 class="fw-bold mt-3">Event Saya</h5>
                    <p class="text-muted">
                        Event yang telah diikuti
                    </p>
                    <a href="{{ route('user.event.saya') }}" class="btn btn-success btn-sm">
                        Lihat Event
                    </a>
                </div>
            </div>
        </div>

    </div>

@endsection