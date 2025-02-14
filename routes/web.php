<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('customer.dashboard');

    Route::get('/plant', [PlantController::class, 'plant'])->name('customer.plant');
    Route::get('/plant/purchase/{treeId}', [PlantController::class, 'buyPlant'])->name('customer.buyPlant');
    Route::get('/plant/purchase/{treeId}/hooray', [PlantController::class, 'proceedPlanting'])->name('customer.proceed-planting');

    Route::get('/profile', [ProfileController::class, 'profile'])->name('customer.profile');

    Route::get('/settings', [SettingsController::class, 'settings'])->name('customer.settings');
    Route::post('/settings/update-profile', [SettingsController::class, 'updateProfile'])->name('customer.updateProfile');
    Route::post('/customer/update-profile-picture', [SettingsController::class, 'updateProfilePicture'])->name('customer.updateProfilePicture');


    Route::get('/message', [MessageController::class, 'message'])->name('customer.message');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);


Route::get('/signup', [CustomerController::class, 'showSignupForm'])->name('customer.showSignupForm');
Route::post('/signup', [CustomerController::class, 'signup'])->name('customer.signup');
Route::get('/', [CustomerController::class, 'phone'])->name('customer.phone');

Route::prefix('login')->group(function () {
    Route::get('/phone', [CustomerController::class, 'phone'])->name('login.phone');
    Route::get('/email', [CustomerController::class, 'email'])->name('login.email');
});

require __DIR__.'/auth.php';
