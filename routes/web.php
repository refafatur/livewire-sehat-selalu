<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Pendaftaran;
use App\Models\Antrian;

Route::get('/', Pendaftaran::class);
Route::get('/print-ticket/{antrianId}', function ($antrianId) {
    $antrian = Antrian::with('loket')->findOrFail($antrianId);
    return view('livewire.print-ticket', ['antrian' => $antrian]);
})->name('print.ticket');

use App\Livewire\PetugasLoket;
use App\Livewire\DisplayAntrian;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\LoginController;

// Public display
Route::get('/display', DisplayAntrian::class)->name('display');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Socialite Google auth (redirect & callback)
Route::get('/auth/google', [SocialAuthController::class, 'redirectToProvider'])->name('google.login');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleProviderCallback'])->name('google.callback');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/petugas-loket', PetugasLoket::class)->name('petugas.loket');
});
