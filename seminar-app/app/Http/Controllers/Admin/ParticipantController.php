<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::all();

        $query = Registration::with(['user', 'event']);

        if ($request->event_id) {
            $query->where('event_id', $request->event_id);
        }

        $registrations = $query->get();

        return view('admin.participants.index', compact(
            'events',
            'registrations'
        ));
    }

    public function absen($id)
    {
        $registration = Registration::findOrFail($id);

        // ubah status ke HADIR
        $registration->update([
            'status' => 'hadir'
        ]);

        return back()->with('success', 'Peserta berhasil diabsen');
    }

    public function sertifikat($id)
    {
        $registration = Registration::with(['user', 'event'])->findOrFail($id);

        if ($registration->status !== 'hadir') {
            abort(403, 'Peserta belum hadir');
        }

        return view('admin.participants.sertifikat', compact('registration'));
    }
}
