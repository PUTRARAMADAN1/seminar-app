<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = \App\Models\Event::with('registrations')->get();
        return view('user.events.index', compact('events'));
    }

    // 🔥 INI WAJIB ADA
    public function eventSaya()
    {
        $registrations = Registration::with('event')
            ->where('user_id', Auth::id())
            ->get();

        return view('user.events.saya', compact('registrations'));
    }

    public function sertifikat($id)
    {
        $registration = Registration::with(['user', 'event'])
            ->where('id', $id)
            ->where('user_id', auth()->id()) // 🔐 keamanan
            ->firstOrFail();

        if ($registration->status !== 'hadir') {
            abort(403, 'Sertifikat belum tersedia');
        }

        return view('user.sertifikat', compact('registration'));
    }

}
