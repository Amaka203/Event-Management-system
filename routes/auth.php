<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('redirect.if.authenticated')->group(function () {
    // Route for registeration view
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');

    // To create a user
    Route::post('register', [RegisteredUserController::class, 'store'])->name('user.create');

    // Route to show OTP verification form
    Route::get('verify-otp/{token}', [RegisteredUserController::class, 'showVerificationForm'])->name('verify.otp');

    // Route to submit otp
    Route::post('/verify-otp/{token}', [RegisteredUserController::class, 'verifyOtp'])->name('user.verify-otp');

    // to resend otp  
    Route::post('/resend-otp/{token}', [RegisteredUserController::class, 'resendOtp'])->name('user.resend-otp');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);



    // forget password routes
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forgot-password', 'ShowEmailForm')->name('password.reset');
        Route::post('/forgot-password', 'submitEmail')->name('email.submit');

        // route to show otp form
        Route::get('confirm-code/{token}', 'ShowConfirmationCode')->name('confirm.code');
        Route::post('verify-password-otp/{token}', 'verifyPasswordOtp')->name('user.verify-password-otp');

        // route to show reset password form
        Route::get('reset-password/{token}', 'ShowResetPasswordForm')->name('password.reset.form');
    });
});



Route::middleware('auth')->group(function () {

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
