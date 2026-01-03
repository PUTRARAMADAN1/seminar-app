<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function register(Event $event)
    {
        $userId = Auth::id();

        // 1️⃣ Cek sudah pernah daftar atau belum
        $alreadyRegistered = Registration::where('user_id', $userId)
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'Kamu sudah terdaftar di event ini');
        }

        // 2️⃣ Cek kuota
        $totalPeserta = Registration::where('event_id', $event->id)->count();

        if ($totalPeserta >= $event->kuota) {
            return back()->with('error', 'Kuota event sudah penuh');
        }

        // 3️⃣ Simpan pendaftaran
        Registration::create([
            'user_id' => $userId,
            'event_id' => $event->id,
            'status' => 'terdaftar'
        ]);

        return back()->with('success', 'Berhasil mendaftar event');
    }
}
