<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourPackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\TourPackageController as AdminTourPackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\AirportTransferController as AdminAirportTransferController;
use App\Http\Controllers\Admin\TouristController as AdminTouristController;

// ==========================================
// 1. AUTHENTICATION (UNIFIED LOGIN & SIGN UP)
// ==========================================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 2. HALAMAN PENGUNJUNG & PROFIL TOURIST
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Tourist (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('tourist.profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('tourist.profile.update');
});

// Paket Tour
Route::get('/packages', [TourPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [TourPackageController::class, 'show'])->name('packages.detail');
Route::get('/packages/{slug}/book', [BookingController::class, 'create'])->middleware('auth')->name('booking.create');
Route::post('/packages/{slug}/book', [BookingController::class, 'store'])->middleware('auth')->name('booking.store');

// Destinasi Wisata
Route::get('/destinations', [HomeController::class, 'destinations'])->name('destinations.public');
Route::get('/destinations/{id}', [HomeController::class, 'destinationDetail'])->name('destinations.detail');
Route::post('/destinations/{id}/book', [BookingController::class, 'storeDestination'])->middleware('auth')->name('destinations.book');

// Airport Transfer
Route::get('/airport-transfer', [HomeController::class, 'airportTransfer'])->name('airport.transfer');
Route::post('/airport-transfer/custom', [BookingController::class, 'storeCustomTransfer'])->middleware('auth')->name('transfer.custom');
Route::post('/airport-transfer/{id}/book', [BookingController::class, 'storeTransfer'])->middleware('auth')->name('transfer.book');

// Galeri & Review Publik
Route::get('/galleries', [HomeController::class, 'galleries'])->name('galleries.public');
Route::get('/reviews', [HomeController::class, 'reviews'])->name('reviews.public');
Route::post('/reviews', [HomeController::class, 'storeReview'])->middleware('auth')->name('client.review.store');

// ==========================================
// 3. HALAMAN ADMIN (BACKEND)
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('admin.authenticate');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::resource('destinations', DestinationController::class);
        Route::resource('tour-packages', AdminTourPackageController::class);
        Route::resource('airport-transfers', AdminAirportTransferController::class)->except(['show']);
        Route::resource('galleries', AdminGalleryController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.status');
        Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.bookings.destroy');

        // Riwayat & Daftar Akun Tourist yang Sign Up
        Route::get('/tourists', [AdminTouristController::class, 'index'])->name('admin.tourists.index');
        Route::delete('/tourists/{user}', [AdminTouristController::class, 'destroy'])->name('admin.tourists.destroy');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
    });
});