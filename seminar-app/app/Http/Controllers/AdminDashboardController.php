<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalEvent = Event::count();
        $totalPeserta = Registration::count();

        return view('admin.dashboard', compact('totalEvent', 'totalPeserta'));
    }
}
