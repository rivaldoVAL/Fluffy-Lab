<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TransactionController;
use App\Models\Customer;
use App\Models\Pet;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// root → redirect ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// dashboard + TAMPIL DATA
use App\Http\Controllers\DashboardController;
use App\Models\Transaction;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// route yang BUTUH LOGIN
Route::middleware('auth')->group(function () {

    // profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD CUSTOMER
    Route::resource('customers', CustomerController::class);

    // CRUD PET
    Route::resource('pets', PetController::class);

    // CRUD BOOKING
    Route::resource('bookings', BookingController::class);

    Route::patch('/transactions/{transaction}/pay', 
    [\App\Http\Controllers\TransactionController::class, 'markAsPaid']
    )->name('transactions.pay');

    Route::patch(
    '/bookings/{booking}/pay',
    [TransactionController::class, 'pay']
    )->name('bookings.pay');

    // CRUD TRANSACTION
    Route::resource('transactions', TransactionController::class)->only(['index','edit','update']);
    });


    Route::post('/transactions/{booking}/pay', [TransactionController::class, 'pay'])
    ->name('transactions.pay');

require __DIR__ . '/auth.php';
