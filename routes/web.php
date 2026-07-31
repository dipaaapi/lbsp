<?php

use App\Http\Controllers\Public\HolidayController;
use App\Http\Controllers\Admin\DesignSystemController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Bagon Landing Page para sa LBSP Portal
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/governance', function () {
    return view('governance');
})->name('governance');

Route::get('/citizens-charter', function () {
    return view('citizens-charter');
})->name('citizens-charter');

Route::post('/contact-submit', function () {
    return redirect()->back()->with('success', 'Matagumpay na naisumite ang iyong mensahe sa Barangay Hall!');
})->name('contact.submit');

// Legal Pages Routes
Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy');

Route::get('/contact-us', function () {
    return view('contact');
})->name('contact');

Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');

// Dashboard Routes

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->prefix('admin/users')->name('admin.users.')->group(function () {
    Route::get('/', [UserManagementController::class, 'index'])->name('index');
    Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->group(function () {
    // Profile Routes (Accessible ng lahat ng logged-in users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // EXCLUSIVE ACCESS: Dynamic Theme & Design System Engine (Chairman, Secretary, Admin / Developer lamang)
    Route::middleware(['auth', 'role:admin,chairman,secretary'])->prefix('admin/design-system')->name('admin.design-system.')->group(function () {
        Route::get('/', [DesignSystemController::class, 'index'])->name('index');
        Route::post('/toggle-default', [DesignSystemController::class, 'toggleDefault'])->name('toggle-default');
        Route::post('/activate/{theme}', [DesignSystemController::class, 'activate'])->name('activate');
        Route::post('/store', [DesignSystemController::class, 'store'])->name('store');
        Route::put('/update', [DesignSystemController::class, 'update'])->name('update');
        Route::delete('/delete/{theme}', [DesignSystemController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';
