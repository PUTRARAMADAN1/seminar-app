<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\User\EventController as UserEventController;
use App\Http\Controllers\RegistrationController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect('/user/dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        // CRUD EVENT
        Route::get('/events', [AdminEventController::class, 'index']);
        Route::get('/events/create', [AdminEventController::class, 'create']);
        Route::post('/events', [AdminEventController::class, 'store']);
        Route::get('/events/{event}/edit', [AdminEventController::class, 'edit']);
        Route::put('/events/{event}', [AdminEventController::class, 'update']);
        Route::delete('/events/{event}', [AdminEventController::class, 'destroy']);

        // PESERTA EVENT
        Route::get('/peserta', [ParticipantController::class, 'index']);
        Route::post('/peserta/{id}/absen', [ParticipantController::class, 'absen']);
        Route::get('/peserta/{id}/sertifikat', [ParticipantController::class, 'sertifikat']);

        Route::get('/peserta/{id}/kartu', function ($id) {
            $data = \App\Models\Registration::with(['user', 'event'])->findOrFail($id);
            return view('admin.participants.kartu', compact('data'));
        });
    });

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    });

    // lihat event
    Route::get('/events', [UserEventController::class, 'index']);

    // daftar event
    Route::post('/events/{event}/daftar', [RegistrationController::class, 'register']);

    // event yang diikuti user
    Route::get('/user/event-saya', [UserEventController::class, 'eventSaya'])
        ->name('user.event.saya');

    // ✅ ROUTE SERTIFIKAT (INI YANG KURANG)
    Route::get('/user/sertifikat/{id}', [
        UserEventController::class,
        'sertifikat'
    ])->name('user.sertifikat');
});