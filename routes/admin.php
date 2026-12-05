<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Halaman Admin
|--------------------------------------------------------------------------
| Semua route di sini otomatis:
|  - diawali URL  /admin/...
|  - diberi nama  admin.xxx
|  - hanya bisa diakses user yang sudah login DAN berole "admin"
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Film: index, create, store, edit, update, destroy
        Route::resource('films', FilmController::class)->except('show');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });