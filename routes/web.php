<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlaystationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReturnController;
use App\Models\Playstation;          // ← baris baru di atas

Route::get('/', function () {
    $playstations = Playstation::where('status', 'Available')->latest()->get(); // ← GANTI INI
    return view('landing', compact('playstations')); // ← DAN INI
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Playstation
    |--------------------------------------------------------------------------
    */

    Route::resource('playstations', PlaystationController::class);

    /*
    |--------------------------------------------------------------------------
    | Customer
    |--------------------------------------------------------------------------
    */

    Route::resource('customers', CustomerController::class);

    /*
    |--------------------------------------------------------------------------
    | Rental
    |--------------------------------------------------------------------------
    */

    Route::resource('rentals', RentalController::class);

    /*
    |--------------------------------------------------------------------------
    | Return
    |--------------------------------------------------------------------------
    */

    Route::resource('returns', ReturnController::class);
});
