@extends('layouts.admin')

@section('title', 'Tambah Event')

@section('content')
    <h3>Tambah Event Seminar</h3>

    <form action="/admin/events" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Event</label>
            <input type="text" name="nama_event" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Event</label>
            <input type="date" name="tanggal_event" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kuota Peserta</label>
            <input type="number" name="kuota" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi (opsional)</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-primary">Simpan Event</button>
        <a href="/admin/events" class="btn btn-secondary">Kembali</a>
    </form>
@endsection