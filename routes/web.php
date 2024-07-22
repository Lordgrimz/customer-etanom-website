<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\IbotikaController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::group(['prefix' => "pages"], function () {
    Route::get('/hello', [PageController::class,'Hello']);
    Route::get('/about', [PageController::class,'about']);
    Route::get('/contact', [PageController::class,'contact']);
    Route::get('/home', [PageController::class,'home']);
    // Route::get('/dashboard', [PageController::class,'dashboard']);

});

Route::get('/ibotika', [IbotikaController::class,'index']);

Route::get('/signup', [CustomerController::class, 'signup']);
Route::get('/', [CustomerController::class, 'dashboard']);
Route::get('/dashboard', [CustomerController::class, 'dashboard']);
Route::get('/plant', [CustomerController::class, 'plant']);
Route::get('/profile', [CustomerController::class, 'profile']);
Route::get('/settings', [CustomerController::class, 'settings']);
Route::get('/message', [CustomerController::class, 'message']);

Route::prefix('login')->group(function () {
    Route::get('/phone', [CustomerController::class, 'phone']);
    Route::get('/email', [CustomerController::class, 'email']);
});
require __DIR__.'/auth.php';


