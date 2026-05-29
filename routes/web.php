<?php

/*
|--------------------------------------------------------------------------
| TravelMate Web Routes
|--------------------------------------------------------------------------
|
| Public routes are accessible to all visitors. Authenticated routes
| require login via the 'auth' middleware. Auth routes are loaded
| from routes/auth.php (Laravel Breeze).
|
*/

use App\Http\Controllers\AIPlannerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HolidayPackageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SavedTripController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

// ── Public Routes ──────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');



// Weather API — public JSON endpoint for the weather widget
Route::get('/api/weather/{destination}', [WeatherController::class, 'show'])->name('weather.show');
Route::get('/api/weather/search/{query}', [WeatherController::class, 'search'])->name('weather.search');

// ── Authenticated Routes ───────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Destinations (legacy — still functional)
    Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/{destination}', [DestinationController::class, 'show'])->name('destinations.show');

    // Holiday Packages
    Route::get('/packages', [HolidayPackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/{id}', [HolidayPackageController::class, 'show'])->name('packages.show');

    // AI Trip Planner
    Route::get('/ai-trip-planner', [AIPlannerController::class, 'index'])->name('ai-planner.index');
    Route::post('/ai-trip-generate', [AIPlannerController::class, 'generate'])->name('ai-planner.generate');
    Route::get('/ai-trip-result/{id}', [AIPlannerController::class, 'result'])->name('ai-planner.result');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Trip Planner
    Route::resource('trips', TripController::class)->except(['edit', 'update']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Saved Trips / Bookmarks
    Route::post('/saved-trips', [SavedTripController::class, 'store'])->name('saved-trips.store');
    Route::delete('/saved-trips/{savedTrip}', [SavedTripController::class, 'destroy'])->name('saved-trips.destroy');
});


// ── Admin Routes (RBAC Protected) ──────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/panel', function () {
        return view('layouts.app'); // Placeholder for an actual admin view
    })->name('panel');
});

// Breeze auth routes (login, register, password reset, etc.)
require __DIR__.'/auth.php';
