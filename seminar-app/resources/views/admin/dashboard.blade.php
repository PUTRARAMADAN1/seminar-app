@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <h3>Dashboard Admin</h3>
    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Event</h5>
                    <h2>{{ $totalEvent }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Peserta</h5>
                    <h2>{{ $totalPeserta }}</h2>
                </div>
            </div>
        </div>
    </div>
@endsection