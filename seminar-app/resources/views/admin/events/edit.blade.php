@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
    <h3>Edit Event Seminar</h3>

    <form action="/admin/events/{{ $event->id }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Event</label>
            <input type="text" name="nama_event" class="form-control" value="{{ $event->nama_event }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Event</label>
            <input type="date" name="tanggal_event" class="form-control" value="{{ $event->tanggal_event }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kuota Peserta</label>
            <input type="number" name="kuota" class="form-control" value="{{ $event->kuota }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $event->deskripsi }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="/admin/events" class="btn btn-secondary">Batal</a>
    </form>
@endsection