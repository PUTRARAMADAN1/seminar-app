@extends('layouts.admin')

@section('title', 'Kelola Event')

@section('content')
    <h3>Kelola Event</h3>
    <p>Daftar semua event seminar</p>

    <a href="/admin/events/create" class="btn btn-primary mb-3">
        + Tambah Event
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Event</th>
                <th>Tanggal</th>
                <th>Kuota</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($events as $event)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $event->nama_event }}</td>
                    <td>{{ $event->tanggal_event }}</td>
                    <td>{{ $event->kuota }}</td>
                    <td>
                        <a href="/admin/events/{{ $event->id }}/edit" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="/admin/events/{{ $event->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus event ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada event</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection