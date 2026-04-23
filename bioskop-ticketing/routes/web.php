<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CinemaController as AdminCinemaController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\StudioController as AdminStudioController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/film', [MovieController::class, 'index'])->name('movies.index');
Route::get('/film/{movie}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');

Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payments.callback');

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('orders.history');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/booking/{schedule}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking/{schedule}', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/checkout/{booking}', [BookingController::class, 'checkout'])->name('bookings.checkout');
    Route::post('/checkout/{booking}/promo', [BookingController::class, 'applyPromo'])->name('bookings.apply-promo');
    Route::post('/checkout/{booking}/pay', [PaymentController::class, 'pay'])->name('payments.pay');
    Route::post('/payments/{booking}/finish', [PaymentController::class, 'finish'])->name('payments.finish');
    Route::get('/tickets/{booking}', [BookingController::class, 'ticket'])->name('bookings.ticket');
    Route::get('/tickets/{booking}/pdf', [BookingController::class, 'downloadPdf'])->name('bookings.ticket.pdf');
    Route::get('/pesanan', [BookingController::class, 'history'])->name('orders.history');
});

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->as('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('movies', AdminMovieController::class);
        Route::resource('cinemas', AdminCinemaController::class);
        Route::resource('studios', AdminStudioController::class);
        Route::resource('schedules', AdminScheduleController::class);
        Route::resource('promos', AdminPromoController::class);
        Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
