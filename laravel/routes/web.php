<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Middleware\SupabaseAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(SupabaseAuthenticated::class)->group(function () {
    Route::get('/', function () {
        return view('ticket');
    })->name('registrations.create');

    Route::post('/registrations', [RegistrationController::class, 'store'])
        ->name('registrations.store');
});
