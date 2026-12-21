
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\SalesSummaryController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Admin Routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('events', AdminEventController::class)
            ->except(['show']);
         Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
            ->name('bookings.show');
        Route::get('/refunds', [RefundController::class, 'index'])
            ->name('refunds.index');

        Route::get('/refunds/{id}', [RefundController::class, 'show'])
            ->name('refunds.show');

        Route::post('/refunds/{bookingId}', [RefundController::class, 'store'])
            ->name('refunds.store');
            
        Route::get('/refunds/bookings/{id}', [RefundController::class, 'booking'])
        ->name('refunds.booking');
        Route::get('/sales-summary', [SalesSummaryController::class, 'index'])
        ->name('sales.summary');

    });

// User Routes
Route::middleware(['auth', 'user'])->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // User Bookings
    Route::get('/events/{event}/book', [BookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/my-bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');

    // Payment Routes
    Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])
        ->name('payment.create-order');

    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment'])
        ->name('payment.verify');
        

});

// Common Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';