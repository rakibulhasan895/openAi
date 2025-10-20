<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferalController;
use App\Http\Controllers\InvestmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\ReferralRedirectController;
use App\Http\Controllers\SimulationController;
use Illuminate\Support\Facades\Mail;

Route::get('/', [SimulationController::class, 'index'])->name('dashboard');
Route::post('/similation/ask', [SimulationController::class, 'ask'])->name('simulations.ask');

Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

Route::get('/ref/{encoded}', [ReferralRedirectController::class, 'handle'])->name('referral.redirect');
Route::middleware('auth')->group(function () {

    Route::prefix('/')->group(function () {

        // Route::get('/dashboard', [SimulationController::class, 'index'])->name('dashboard');
        // Route::post('/similation/ask', [SimulationController::class, 'ask'])->name('simulations.ask');

        Route::resource('users', App\Http\Controllers\Admin\UserController::class)->names('admin.users');
        Route::resource('/packages', PackageController::class);
        Route::get('/referrals', [ReferalController::class, 'index'])
            ->name('referrals.index');
    });


    // Route::get('/profile', [ProfileController::class, 'index'])->name('profile.view');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


require __DIR__ . '/auth.php';
