<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;

// Route untuk landing page
Route::get('/', function () {
    return view('landing');
})->name('home');

// Route untuk form reservasi
Route::get('/test', [ReservationController::class, 'create'])->name('reservasi.create');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Route untuk dashboard admin
Route::get('/dashboard', [ReservationController::class, 'index'])->name('dashboard');
Route::post('/reservations/{id}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
Route::post('/reservations/{id}/reject', [ReservationController::class, 'reject'])->name('reservations.reject');
Route::put('/reservations/{id}', [ReservationController::class, 'update'])->name('reservations.update');
Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

// Halaman login admin
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', function (Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home'); // pastikan route('home') mengarah ke landing
})->name('admin.logout');

// Dashboard hanya bisa diakses kalau admin login
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});

// Route untuk menampilkan semua reservasi
Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/reservations/export/pdf', [ReservationController::class, 'exportPdf'])->name('reservations.export.pdf');
// API endpoints for verification/check-in flow
Route::get('/reservations/{id}/json', [ReservationController::class, 'showJson'])->name('reservations.show.json');
Route::post('/reservations/{id}/checkin', [ReservationController::class, 'checkin'])->name('reservations.checkin');
Route::post('/reservations/{id}/visit-reject', [ReservationController::class, 'visitReject'])->name('reservations.visit.reject');
Route::post('/reservations/{id}/checkout', [ReservationController::class, 'checkout'])->name('reservations.checkout');

// Thank you page after reservation submission
Route::get('/reservations/thank-you', [ReservationController::class, 'thankYou'])->name('reservations.thankyou');

Route::get('/cek-qr-driver', function () {
    dd(app('qr-code')->getWriter());
});
