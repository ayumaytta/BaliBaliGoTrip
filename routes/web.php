<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourPackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;


Route::get('/', [HomeController::class, 'index'])
    ->name('home');


Route::get('/packages', [TourPackageController::class, 'index'])
    ->name('packages.index');


Route::get('/packages/{slug}', [TourPackageController::class, 'show'])
    ->name('packages.detail');

Route::get('/packages/{slug}/book', [BookingController::class, 'create'])
    ->name('booking.create');

Route::post('/packages/{slug}/book', [BookingController::class, 'store'])
    ->name('booking.store');

Route::prefix('admin')->group(function () {

    // Login Admin
    Route::get('/login', [AuthController::class, 'login'])
        ->name('admin.login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('admin.authenticate');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Destination
    Route::resource('destinations', DestinationController::class);

});