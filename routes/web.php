<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourPackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\TourPackageController as AdminTourPackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\AirportTransferController as AdminAirportTransferController;

// ==========================================
// 1. HALAMAN PENGUNJUNG (FRONTEND)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Paket Tour
Route::get('/packages', [TourPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [TourPackageController::class, 'show'])->name('packages.detail');
Route::get('/packages/{slug}/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/packages/{slug}/book', [BookingController::class, 'store'])->name('booking.store');

// Destinasi Wisata
Route::get('/destinations', [HomeController::class, 'destinations'])->name('destinations.public');
Route::get('/destinations/{id}', [HomeController::class, 'destinationDetail'])->name('destinations.detail');
Route::post('/destinations/{id}/book', [BookingController::class, 'storeDestination'])->name('destinations.book');

// Airport Transfer
Route::get('/airport-transfer', [HomeController::class, 'airportTransfer'])->name('airport.transfer');
Route::post('/airport-transfer/{id}/book', [BookingController::class, 'storeTransfer'])->name('transfer.book');

// Galeri & Ulasan / Review Publik
Route::get('/galleries', [HomeController::class, 'galleries'])->name('galleries.public');
Route::get('/reviews', [HomeController::class, 'reviews'])->name('reviews.public');
Route::post('/reviews', [HomeController::class, 'storeReview'])->name('client.review.store');

// ==========================================
// 2. HALAMAN ADMIN (BACKEND)
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('admin.authenticate');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('destinations', DestinationController::class);
    Route::resource('tour-packages', AdminTourPackageController::class);
    Route::resource('airport-transfers', AdminAirportTransferController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.status');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.bookings.destroy');

    Route::get('/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
});