<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EventCategoriesController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin-dashboard'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'adminDashboard'])->name('dashboard');

        Route::get('/event-categories/archieved', [EventCategoriesController::class, 'archieved'])->name('event-categories.archieved');
        Route::resource('event-categories', EventCategoriesController::class);

        Route::patch('/event-categories/{id}/restore', [EventCategoriesController::class, 'restore'])->name('event-categories.restore');
        Route::put('/event-categories/{id}/force-delete', [EventCategoriesController::class, 'forceDelete'])->name('event-categories.force-delete');

        // event routes
        Route::get('events/archived', [EventController::class, 'archived'])->name('events.archived');
        Route::resource('events', EventController::class);
        Route::patch('events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
        Route::put('events/{id}/force-delete', [EventController::class, 'forceDelete'])->name('events.force-delete');

        // Bookings (admin)
        Route::prefix('bookings')->name('bookings.')->controller(AdminBookingController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{booking}', 'show')->name('show');
        });


        // User routes
        Route::prefix('admin-users')->name('users.')->controller(UserController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{user}', 'show')->name('show');
            Route::delete('/{user}', 'destroy')->name('destroy');


            Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
                Route::get('/', 'index')->name('index');
            });
        });

        // Profile management routes
        Route::prefix('profile')->name('profile.')->controller(ProfileController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/', 'updateProfile')->name('update');
            Route::patch('/password', 'updatePassword')->name('password');
        });
    });
