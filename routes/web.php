<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/colaboradores', [HomeController::class, 'collaborators'])->name('collaborators.index');
    Route::get('/sectores', [HomeController::class, 'sectors'])->name('sectors.index');
    Route::get('/usuarios', [HomeController::class, 'users'])->name('users.index');
});
