<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Frontend\CarController;
use Illuminate\Support\Facades\Route;
use App\Models\Car; 

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $cars = Car::all(); 
    // Pastikan folder di resources/views bernama 'Frontend' (F Kapital)
    return view('Frontend.homepage', compact('cars'));
})->name('homepage');

Route::get('/car', function () {
    $cars = Car::all();
    return view('Frontend.car', compact('cars'));
})->name('car'); 

// Detail Mobil menggunakan Slug
Route::get('/car/{car:slug}', [CarController::class, 'show'])->name('car.show');

Route::get('/services', function () {
    return view('Frontend.services');
})->name('services');

Route::get('/contact', function () {
    return view('Frontend.contact');
})->name('contact');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect('/admin'); 
        }
        return redirect()->route('homepage'); 
    })->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Booking
    Route::get('/booking/{car:slug}', [BookingController::class, 'index'])->name('booking.form');
    Route::post('/booking/{car:id}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [BookingController::class, 'myBooking'])->name('my_booking');
});

require __DIR__.'/auth.php';