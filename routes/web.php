<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;

// ----------------------------------------------------------------------
// GUEST ROUTES (Hanya untuk pengguna BELUM login)
// ----------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


// ----------------------------------------------------------------------
// AUTHENTICATED ROUTES
// ----------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    
    // Root & Dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    })->name('home'); 
    
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Task & Category Management (Resource Routes)
    // Ini otomatis membuat 7 rute CRUD untuk tasks
    Route::resource('tasks', TaskController::class);
    
    // Ini otomatis membuat 7 rute CRUD untuk categories
    Route::resource('categories', CategoryController::class);
});