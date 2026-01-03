<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;

class SertifikatController extends Controller
{
    public function download($id)
    {
        $registration = Registration::with(['user', 'event'])->findOrFail($id);

        if ($registration->status !== 'hadir') {
            abort(403, 'Peserta belum hadir');
        }

        $pdf = Pdf::loadView('user.sertifikat.pdf', compact('registration'))
                  ->setPaper('A4', 'landscape');

        return $pdf->download('sertifikat-'.$registration->user->name.'.pdf');
    }
}
