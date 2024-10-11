<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\IbotikaController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');

    Route::get('/plant', [CustomerController::class, 'plant'])->name('customer.plant');
    Route::get('/plant/purchase/{treeId}', [CustomerController::class, 'buyPlant'])->name('customer.buyPlant');

    Route::get('/profile', [CustomerController::class, 'profile'])->name('customer.profile');

    Route::get('/settings', [CustomerController::class, 'settings'])->name('customer.settings');
    Route::post('/settings/update-profile', [CustomerController::class, 'updateProfile'])->name('customer.updateProfile');

    Route::get('/message', [CustomerController::class, 'message'])->name('customer.message');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::get('/ibotika', [IbotikaController::class, 'index'])->name('ibotika.index');

Route::get('/signup', [CustomerController::class, 'showSignupForm'])->name('customer.showSignupForm');
Route::post('/signup', [CustomerController::class, 'signup'])->name('customer.signup');
Route::get('/', [CustomerController::class, 'phone'])->name('customer.phone');

Route::prefix('login')->group(function () {
    Route::get('/phone', [CustomerController::class, 'phone'])->name('login.phone');
    Route::get('/email', [CustomerController::class, 'email'])->name('login.email');
});

require __DIR__.'/auth.php';
