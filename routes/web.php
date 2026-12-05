<?php

use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\PublicTicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Helpdesk IT
|--------------------------------------------------------------------------
*/

// 1. Beranda Publik
Route::get('/', [PublicTicketController::class, 'index'])->name('public.home');

// 2. Halaman Lacak Status Tiket (Dedicated Page)
Route::get('/lacak-tiket', [PublicTicketController::class, 'track'])->name('public.track');
Route::post('/lacak-tiket', [PublicTicketController::class, 'track']);
Route::post('/lacak-tiket/{ticketNumber}/koreksi', [PublicTicketController::class, 'updateTicket'])->name('public.track.update');

// 3. Halaman Aktivitas & Antrean Petugas IT (Dedicated Page)
Route::get('/aktivitas-petugas', [PublicTicketController::class, 'activity'])->name('public.activity');

// 4. Halaman Direktori Tim IT (Dedicated Page)
Route::get('/tim-it', [PublicTicketController::class, 'team'])->name('public.team');

// 5. Formulir Pengaduan Publik (Tanpa Login)
Route::get('/form-pengaduan', [PublicTicketController::class, 'create'])->name('public.form');
Route::get('/lapor', [PublicTicketController::class, 'create']);
Route::post('/form-pengaduan', [PublicTicketController::class, 'store'])->name('public.form.submit');
Route::post('/lapor', [PublicTicketController::class, 'store']);

// Redirect email verification prompt to admin dashboard
Route::any('/admin/email-verification/{any?}', function () {
    return redirect('/admin');
})->where('any', '.*');

// Socialite login
Route::get('/auth/{provider}', [SocialiteController::class, 'redirectToProvider']);
Route::get('/auth/{provider}/callback', [SocialiteController::class, 'handleProvideCallback']);
