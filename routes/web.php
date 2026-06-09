<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use Illuminate\Support\Facades\Route;

// ============ LANDING PAGE ROUTES ============
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ============ AUTH ROUTES ============
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');

// ============ PROTECTED ROUTES ============
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Game routes
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
    
    // Rental routes
    Route::get('/games/{game}/rent', [RentalController::class, 'rent'])->name('rentals.rent');
    Route::post('/games/{game}/rent', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/my-rentals', [RentalController::class, 'myRentals'])->name('rentals.my-rentals');
    
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{game}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{gameId}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{gameId}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Checkout Routes
    Route::get('/checkout/summary', [CheckoutController::class, 'summary'])->name('checkout.summary');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    
    // Payment routes
    Route::get('/payments/{rental}/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments/{rental}/store', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
});

// ============ ADMIN ROUTES ============
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('games', AdminGameController::class);
    Route::get('rentals/pending', [AdminRentalController::class, 'pending'])->name('rentals.pending');
    Route::get('rentals/payments', [AdminRentalController::class, 'payments'])->name('rentals.payments');
    Route::post('rentals/{rental}/approve', [AdminRentalController::class, 'approve'])->name('rentals.approve');
    Route::post('rentals/{rental}/reject', [AdminRentalController::class, 'reject'])->name('rentals.reject');
    Route::post('payments/{payment}/approve', [AdminRentalController::class, 'approvePayment'])->name('rentals.approve-payment');
    Route::post('payments/{payment}/reject', [AdminRentalController::class, 'rejectPayment'])->name('rentals.reject-payment');
    Route::get('rentals/history', [AdminRentalController::class, 'history'])->name('rentals.history');
});

require __DIR__.'/auth.php';