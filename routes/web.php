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
use Illuminate\Support\Facades\Mail;




//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
//Route::get('/ref/{code}', function ($code) {
//    $ref = base64_decode($code);
//    session(['ref' => $ref]);
//    return redirect()->route('google.redirect');
//})->name('referral.redirect');
Route::get('/ref/{encoded}', [ReferralRedirectController::class, 'handle'])->name('referral.redirect');
Route::middleware('auth')->group(function () {

    Route::prefix('/admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('users', App\Http\Controllers\Admin\UserController::class)->names('admin.users');
        Route::resource('/packages', PackageController::class);
        Route::get('/referrals', [ReferalController::class, 'index'])
            ->name('referrals.index');
        Route::get('/payments', [\App\Http\Controllers\CommonController::class, 'payments'])
            ->name('common.payments');
        Route::view('/', 'pages.dashboard')->name('dashboard');
Route::view('/products', 'pages.products')->name('pages.products');
Route::view('/orders', 'pages.orders')->name('pages.orders');
Route::view('/customers', 'pages.customers')->name('pages.customers');
Route::view('/reports', 'pages.reports')->name('pages.reports');
Route::view('/settings', 'pages.settings')->name('pages.settings');

    })->middleware(['admin']);


    // Route::get('/profile', [ProfileController::class, 'index'])->name('profile.view');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/', function () {
        return view('dashboard');
    })->name('user-dashboard');

    Route::get('/packages/{id}/purchase', [PackageController::class, 'purchase'])->name('packages.purchase');
    Route::get('/package_purchase_success', [PackageController::class, 'success'])
        ->name('package-purchase-success');


    Route::get('/my-subscription', [PackageController::class, 'mySubscription'])
        ->name('my-subscription');

    Route::post('/cancel-subscription', [PackageController::class, 'cancelSubscription'])
        ->name('cancel-subscription');

    Route::get('/pricing', [PackageController::class, 'pricing'])
        ->name('pricing');

    Route::get('/my-referrals', [ReferalController::class, 'myReferrals'])
        ->name('my-referrals');
		
		
	Route::get('/investment', [InvestmentController::class, 'index'])->name('investment');

    Route::get('/myaccount/{id}', [ProfileController::class, 'myAccount'])->name('my-account');



});

//Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
//    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->names('admin.users');
//});

// routes/web.php
// Route::get('/test-mail', function () {
//     Mail::raw('This is a test email from Laravel to Mailpit.', function ($message) {
//         $message->to('office.shantana.mirdha@gmail.com')
//                 ->subject('Laravel Mail Test');
//     });
//     return 'Test email sent!';
// });

Route::get('/otp/verify', [OtpController::class, 'showVerifyForm'])->name('otp.verify.form');

Route::post('/otp/verify', [OtpController::class, 'verifyOtp'])
     ->name('otp.verify');


require __DIR__ . '/auth.php';
