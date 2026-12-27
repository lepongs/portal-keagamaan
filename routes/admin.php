<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ReligiousEventController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('news', AdminNewsController::class)->except(['show']);
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
        Route::resource('events', ReligiousEventController::class)->except(['show']);

        // Manajemen Pengguna: khusus Admin. Editor mendapat HTTP 403.
        Route::middleware('role:admin')->group(function (): void {
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
