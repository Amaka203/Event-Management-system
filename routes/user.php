<?php

//USER ROUTES

use App\Http\Controllers\User\EventController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'can:access-user-dashboard'])
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'userDashboard'])->name('dashboard');
    });
Route::post('events/{slug}', [EventController::class, 'pay'])->name('events.pay');
