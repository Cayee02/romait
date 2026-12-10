<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImportBatchController;
use App\Http\Controllers\ReportController;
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
    Route::get('/categorias-activos', [HomeController::class, 'assetCategories'])->name('asset-categories.index');
    Route::get('/activos', [HomeController::class, 'assets'])->name('assets.index');
    Route::get('/activos/{asset}', [AssetController::class, 'show'])->name('assets.show');
    Route::get('/asignaciones', [HomeController::class, 'assignments'])->name('assignments.index');
    Route::get('/asignaciones/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::get('/asignaciones/{assignment}/comprobante', [AssignmentController::class, 'receipt'])->name('assignments.receipt');
    Route::get('/informes', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/informes/imprimir', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/importacion', [ImportBatchController::class, 'index'])->name('imports.index');
    Route::get('/importacion/nueva', [ImportBatchController::class, 'create'])->name('imports.create');
    Route::get('/importacion/{import}', [ImportBatchController::class, 'show'])->name('imports.show');
    Route::get('/usuarios', [HomeController::class, 'users'])->name('users.index');
    Route::get('/auditoria', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
