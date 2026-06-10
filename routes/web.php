<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('login', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get("/vehicles", function(){
    return Inertia::render('manajemenKendaraan');
})->middleware(['auth', 'verified'])->name('vehicles');

Route::get("/pemesanan", function(){
    return Inertia::render('Pemesanan');
})->middleware(['auth', 'verified'])->name('pemesanan');

Route::get("/approval", function(){
    return Inertia::render('Approval');
})->middleware(['auth', 'verified'])->name('approval');

Route::get("/laporan", function(){
    return Inertia::render('Laporan');
})->middleware(['auth', 'verified'])->name('laporan');

Route::get("/sistem", function(){
    return Inertia::render('Sistem');
})->middleware(['auth', 'verified'])->name('sistem');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
