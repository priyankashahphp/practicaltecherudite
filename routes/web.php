<?php

use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\Auth\CustomerRegisterController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/register/customer', [CustomerRegisterController::class, 'RegistrationForm'])->name('register.customer');
Route::post('/register/customer', [CustomerRegisterController::class, 'register'])->name('register.customer.store');

Route::get('/register/admin', [AdminRegisterController::class, 'RegistrationForm'])->name('register.admin');
Route::post('/register/admin', [AdminRegisterController::class, 'register'])->name('register.admin.store');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
     return back()->with('message', 'Verification link sent!');
})->middleware(['auth','throttle:6,1'])->name('verification.send');



Route::get('/login/admin', [AdminRegisterController::class, 'loginForm'])->name('login.admin');
Route::post('/login/admin', [AdminRegisterController::class, 'login'])->name('login.admin.submit');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');
Route::get('/', function () {
    return view('welcome');
});
