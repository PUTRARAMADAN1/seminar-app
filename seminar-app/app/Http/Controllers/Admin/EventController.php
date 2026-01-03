<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string',
            'tanggal_event' => 'required|date',
            'kuota' => 'required|integer',
        ]);

        Event::create([
            'nama_event'   => $request->nama_event,
            'tanggal_event'=> $request->tanggal_event,
            'kuota'        => $request->kuota,
            'created_by'   => auth()->id(), // ✅ INI KUNCINYA
        ]);

        return redirect('/admin/events')
            ->with('success', 'Event berhasil ditambahkan');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'nama_event' => 'required|string',
            'tanggal_event' => 'required|date',
            'kuota' => 'required|integer',
        ]);

        $event->update([
            'nama_event'   => $request->nama_event,
            'tanggal_event'=> $request->tanggal_event,
            'kuota'        => $request->kuota,
        ]);

        return redirect('/admin/events')
            ->with('success', 'Event berhasil diupdate');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return back()->with('success', 'Event berhasil dihapus');
    }
}
